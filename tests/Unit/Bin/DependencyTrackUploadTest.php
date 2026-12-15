<?php

declare(strict_types=1);

namespace App\Tests\Unit\Bin;

use App\Tests\Support\Await;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;
use Symfony\Component\Yaml\Yaml;

/**
 * US-327: bin/dependency-track-upload against a stub of the Dependency-Track API (`php -S`), one test per scenario of the
 * story. Nothing leaves the machine; the first real upload is checked by Thibaut once the repository secrets exist.
 */
final class DependencyTrackUploadTest extends TestCase
{
    private const string KEY = 'odt_secret-key-never-printed';

    private ?Process $server = null;

    private string $work;

    protected function setUp(): void
    {
        $this->work = sys_get_temp_dir() . '/dt-upload-' . bin2hex(random_bytes(4));
        mkdir($this->work);
        file_put_contents($this->work . '/sbom.cdx.json', json_encode(['bomFormat' => 'CycloneDX', 'specVersion' => '1.7', 'components' => []]));
    }

    protected function tearDown(): void
    {
        $this->server?->stop();
        array_map(unlink(...), glob($this->work . '/*') ?: []);
        rmdir($this->work);
    }

    public function testThePushOnMainSendsTheSbomToTheMainVersionOfTheProject(): void
    {
        $port = $this->startStub();

        $result = $this->upload($this->work . '/sbom.cdx.json', ['DEPENDENCY_TRACK_URL' => 'http://127.0.0.1:' . $port, 'DEPENDENCY_TRACK_API_KEY' => self::KEY]);

        self::assertSame(0, $result->getExitCode(), $result->getOutput() . $result->getErrorOutput());
        $requests = $this->requests();
        self::assertCount(1, $requests);
        self::assertSame(['PUT', '/api/v1/bom', self::KEY], [$requests[0]['method'], $requests[0]['path'], $requests[0]['key']]);
        self::assertSame(['sylius-b2b-demo', 'main', true], [$requests[0]['body']['projectName'], $requests[0]['body']['projectVersion'], $requests[0]['body']['autoCreate']]);
        $bom = $requests[0]['body']['bom'];
        self::assertIsString($bom);
        self::assertSame(file_get_contents($this->work . '/sbom.cdx.json'), base64_decode($bom, true));
        $summary = (string) file_get_contents($this->work . '/summary.md');
        self::assertStringContainsString('0123abc', $summary);
        self::assertStringContainsString('stub-token-42', $summary);
        self::assertStringNotContainsString(self::KEY, $result->getOutput() . $result->getErrorOutput() . $summary);
    }

    public function testThePullRequestNeverReachesTheUploadStep(): void
    {
        /** @var array{jobs: array{'image-scan': array{steps: list<array{name?: string, if?: string, run?: string}>}}} $ci */
        $ci = Yaml::parseFile(\dirname(__DIR__, 3) . '/.github/workflows/ci.yaml');
        $upload = array_values(array_filter($ci['jobs']['image-scan']['steps'], static fn (array $step): bool => 'SBOM upload (Dependency-Track)' === ($step['name'] ?? null)));

        self::assertCount(1, $upload, 'The image-scan job must have the "SBOM upload (Dependency-Track)" step');
        self::assertSame("github.event_name == 'push' && github.ref == 'refs/heads/main'", $upload[0]['if'] ?? null);
        self::assertSame('bin/dependency-track-upload reports/sbom.cdx.json', trim($upload[0]['run'] ?? ''));
    }

    public function testWithoutUrlOrKeyTheUploadIsSkippedAndSucceeds(): void
    {
        foreach ([['DEPENDENCY_TRACK_API_KEY' => self::KEY], ['DEPENDENCY_TRACK_URL' => 'http://127.0.0.1:9']] as $env) {
            $result = $this->upload($this->work . '/sbom.cdx.json', $env);

            self::assertSame(0, $result->getExitCode(), $result->getErrorOutput());
            self::assertStringContainsString('upload skipped', $result->getOutput());
        }
    }

    public function testARefusalFailsWithTheHttpCodeAndWithoutTheKey(): void
    {
        $port = $this->startStub(['DT_STUB_STATUS' => '403']);

        $result = $this->upload($this->work . '/sbom.cdx.json', ['DEPENDENCY_TRACK_URL' => 'http://127.0.0.1:' . $port, 'DEPENDENCY_TRACK_API_KEY' => self::KEY]);

        self::assertSame(1, $result->getExitCode());
        self::assertStringContainsString('HTTP 403', $result->getErrorOutput());
        self::assertStringNotContainsString(self::KEY, $result->getOutput() . $result->getErrorOutput());
    }

    public function testAMissingOrNonCycloneDxSbomFailsBeforeAnyRequest(): void
    {
        $port = $this->startStub();
        file_put_contents($this->work . '/other.json', '{"spdxVersion":"SPDX-2.3"}');
        $env = ['DEPENDENCY_TRACK_URL' => 'http://127.0.0.1:' . $port, 'DEPENDENCY_TRACK_API_KEY' => self::KEY];

        foreach ([$this->work . '/missing.json', $this->work . '/other.json'] as $sbom) {
            self::assertSame(2, $this->upload($sbom, $env)->getExitCode(), $sbom);
        }
        self::assertSame([], $this->requests());
    }

    /** @param array<string, string> $env */
    private function upload(string $sbom, array $env): Process
    {
        $process = new Process([\PHP_BINARY, \dirname(__DIR__, 3) . '/bin/dependency-track-upload', $sbom], null, $env + [
            'PATH' => (string) getenv('PATH'),
            'GITHUB_SHA' => '0123abcdef',
            'GITHUB_STEP_SUMMARY' => $this->work . '/summary.md',
        ]);
        $process->setTimeout(30);
        $process->run();

        return $process;
    }

    /** @param array<string, string> $env */
    private function startStub(array $env = []): int
    {
        $probe = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($probe);
        $name = (string) stream_socket_get_name($probe, false);
        $port = (int) substr($name, (int) strrpos($name, ':') + 1);
        fclose($probe);

        $router = \dirname(__DIR__, 2) . '/Fixtures/bin/dependency-track-router.php';
        $this->server = new Process([\PHP_BINARY, '-S', '127.0.0.1:' . $port, $router], null, $env + ['DT_STUB_LOG' => $this->work . '/requests.log', 'PATH' => (string) getenv('PATH')]);
        $this->server->start();
        Await::listening('127.0.0.1', $port, 5);

        return $port;
    }

    /** @return list<array{method: string, path: string, key: ?string, body: array<string, mixed>}> */
    private function requests(): array
    {
        $log = $this->work . '/requests.log';
        if (!is_file($log)) {
            return [];
        }

        $requests = [];
        foreach (file($log, \FILE_IGNORE_NEW_LINES | \FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            /** @var array{method: string, path: string, key: ?string, body: array<string, mixed>} $request */
            $request = json_decode($line, true, flags: \JSON_THROW_ON_ERROR);
            $requests[] = $request;
        }

        return $requests;
    }
}
