<?php

declare(strict_types=1);

namespace App\Tests\Unit\Bin;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/**
 * bin/sbom-fetch against a fake `gh` (GH_BIN): the local copy in var/sbom is replaced by the SBOM and the Trivy report of
 * the last green CI run on main, and left untouched when that run or its artifact cannot be read.
 */
final class SbomFetchTest extends TestCase
{
    private const string RUN = '[{"databaseId":50082754438,"headSha":"70da8d1f82191362a36343a665373632f4a53fcd","createdAt":"2026-12-17T14:58:00Z"}]';

    private string $work;

    protected function setUp(): void
    {
        $this->work = sys_get_temp_dir() . '/sbom-fetch-' . bin2hex(random_bytes(4));
        mkdir($this->work . '/sbom', 0o777, true);
        file_put_contents($this->work . '/sbom/sbom.cdx.json', 'old sbom');
        file_put_contents($this->work . '/sbom/image-scan.txt', 'old scan');
        file_put_contents($this->work . '/gh', <<<'SH'
            #!/bin/sh
            echo "$*" >> "$FAKE_LOG"
            if [ "$1 $2" = "run list" ]; then printf '%s' "$FAKE_RUNS"; exit "${FAKE_LIST_EXIT:-0}"; fi
            if [ "$1 $2" = "run download" ]; then
                while [ $# -gt 0 ]; do if [ "$1" = "-D" ]; then dir="$2"; fi; shift; done
                mkdir -p "$dir"
                for file in $FAKE_FILES; do echo "new $file" > "$dir/$file"; done
                exit "${FAKE_DOWNLOAD_EXIT:-0}"
            fi
            exit 3
            SH);
        chmod($this->work . '/gh', 0o755);
    }

    protected function tearDown(): void
    {
        (new Process(['rm', '-r', $this->work]))->run();
    }

    public function testTheLocalCopyIsReplacedByTheArtifactOfTheLastGreenRunOnMain(): void
    {
        $result = $this->fetch(['FAKE_RUNS' => self::RUN, 'FAKE_FILES' => 'sbom.cdx.json image-scan.txt']);

        self::assertSame(0, $result->getExitCode(), $result->getOutput() . $result->getErrorOutput());
        self::assertSame("new sbom.cdx.json\n", file_get_contents($this->work . '/sbom/sbom.cdx.json'));
        self::assertSame("new image-scan.txt\n", file_get_contents($this->work . '/sbom/image-scan.txt'));
        self::assertStringContainsString('50082754438', $result->getOutput());
        self::assertStringContainsString('70da8d1', $result->getOutput());
        $calls = (string) file_get_contents($this->work . '/gh.log');
        self::assertStringContainsString('--branch main', $calls);
        self::assertStringContainsString('--status success', $calls);
        self::assertStringContainsString('run download 50082754438', $calls);
        self::assertStringContainsString('image-scan-and-sbom', $calls);
    }

    public function testWithoutAGreenRunOnMainTheLocalCopyIsKept(): void
    {
        $result = $this->fetch(['FAKE_RUNS' => '[]', 'FAKE_FILES' => '']);

        self::assertSame(1, $result->getExitCode());
        self::assertStringContainsString('No green CI run', $result->getErrorOutput());
        $this->assertLocalCopyKept();
    }

    public function testAnArtifactWithoutTheTrivyReportLeavesTheLocalCopyUntouched(): void
    {
        $result = $this->fetch(['FAKE_RUNS' => self::RUN, 'FAKE_FILES' => 'sbom.cdx.json']);

        self::assertSame(1, $result->getExitCode());
        self::assertStringContainsString('image-scan.txt', $result->getErrorOutput());
        $this->assertLocalCopyKept();
    }

    public function testAFailedDownloadLeavesTheLocalCopyUntouched(): void
    {
        $result = $this->fetch(['FAKE_RUNS' => self::RUN, 'FAKE_FILES' => 'sbom.cdx.json image-scan.txt', 'FAKE_DOWNLOAD_EXIT' => '1']);

        self::assertSame(1, $result->getExitCode());
        $this->assertLocalCopyKept();
    }

    public function testAnUnreadableRunListIsAnError(): void
    {
        $result = $this->fetch(['FAKE_RUNS' => 'not json', 'FAKE_FILES' => '']);

        self::assertSame(1, $result->getExitCode());
        $this->assertLocalCopyKept();
    }

    /** @param array<string, string> $env */
    private function fetch(array $env): Process
    {
        $process = new Process(
            [\PHP_BINARY, \dirname(__DIR__, 3) . '/bin/sbom-fetch', $this->work . '/sbom'],
            null,
            $env + ['GH_BIN' => $this->work . '/gh', 'FAKE_LOG' => $this->work . '/gh.log'],
        );
        $process->run();

        return $process;
    }

    private function assertLocalCopyKept(): void
    {
        self::assertSame('old sbom', file_get_contents($this->work . '/sbom/sbom.cdx.json'));
        self::assertSame('old scan', file_get_contents($this->work . '/sbom/image-scan.txt'));
    }
}
