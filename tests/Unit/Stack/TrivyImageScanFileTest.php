<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\ImageVulnerability;
use App\Demo\Stack\TrivyImageScanFile;
use PHPUnit\Framework\TestCase;

/**
 * A-63-2: the JSON written by `trivy image --format json` (SchemaVersion 2), measured on the pinned base image on 2026-12-10.
 */
final class TrivyImageScanFileTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        $this->path = sys_get_temp_dir() . '/trivy-' . bin2hex(random_bytes(4)) . '.json';
    }

    protected function tearDown(): void
    {
        if (is_file($this->path)) {
            unlink($this->path);
        }
    }

    public function testAnOsPackageWithAFixedVersionIsAMissingFix(): void
    {
        self::assertEquals([new ImageVulnerability('CVE-2026-139281', 'linux-libc-dev', '6.1.192-2', '6.1.194-1')], $this->scan([$this->osResult([$this->vulnerability('CVE-2026-139281', 'linux-libc-dev', '6.1.192-2', '6.1.194-1')])]));
    }

    public function testAVulnerabilityWithoutFixedVersionIsNotAMissingFix(): void
    {
        self::assertSame([], $this->scan([$this->osResult([$this->vulnerability('CVE-2026-1', 'libc6', '2.36-9', '')])]));
    }

    public function testALanguagePackageIsNotADebianFix(): void
    {
        self::assertSame([], $this->scan([['Target' => 'composer.lock', 'Class' => 'lang-pkgs', 'Vulnerabilities' => [$this->vulnerability('CVE-2026-2', 'symfony/http-kernel', '7.4.0', '7.4.1')]]]));
    }

    public function testAResultWithoutVulnerabilitiesIsEmpty(): void
    {
        self::assertSame([], $this->scan([['Target' => 'debian 12.15', 'Class' => 'os-pkgs']]));
    }

    public function testAMissingFileIsAnUnreadableScan(): void
    {
        self::assertNull(new TrivyImageScanFile($this->path)->missingFixes());
    }

    public function testAFileThatIsNotATrivyReportIsAnUnreadableScan(): void
    {
        file_put_contents($this->path, '{"error": "no space left on device"}');

        self::assertNull(new TrivyImageScanFile($this->path)->missingFixes());
    }

    /**
     * @param list<array<string, mixed>> $results
     *
     * @return list<ImageVulnerability>|null
     */
    private function scan(array $results): ?array
    {
        file_put_contents($this->path, json_encode(['SchemaVersion' => 2, 'ArtifactName' => 'sylius-b2b-demo:scan', 'Results' => $results], \JSON_THROW_ON_ERROR));

        return new TrivyImageScanFile($this->path)->missingFixes();
    }

    /**
     * @param list<array<string, string>> $vulnerabilities
     *
     * @return array<string, mixed>
     */
    private function osResult(array $vulnerabilities): array
    {
        return ['Target' => 'sylius-b2b-demo:scan (debian 12.15)', 'Class' => 'os-pkgs', 'Type' => 'debian', 'Vulnerabilities' => $vulnerabilities];
    }

    /** @return array<string, string> */
    private function vulnerability(string $id, string $package, string $installed, string $fixed): array
    {
        return ['VulnerabilityID' => $id, 'PkgName' => $package, 'InstalledVersion' => $installed, 'FixedVersion' => $fixed, 'Severity' => 'CRITICAL', 'Status' => 'fixed'];
    }
}
