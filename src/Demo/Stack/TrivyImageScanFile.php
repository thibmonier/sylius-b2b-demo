<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Reads the JSON report of `trivy image --pkg-types os --ignore-unfixed` run by the weekly watch on the image built
 * from main (A-63-2). Format measured on 2026-12-10 with Trivy 0.75.0: SchemaVersion 2, one "os-pkgs" result per image.
 */
final readonly class TrivyImageScanFile implements ImageSecurityFixesSource
{
    public function __construct(private string $path)
    {
    }

    public function missingFixes(): ?array
    {
        $report = is_file($this->path) ? json_decode((string) file_get_contents($this->path), true) : null;
        if (!\is_array($report) || !\array_key_exists('SchemaVersion', $report)) {
            return null;
        }

        $fixes = [];
        foreach ((array) ($report['Results'] ?? []) as $result) {
            if (!\is_array($result) || 'os-pkgs' !== ($result['Class'] ?? null)) {
                continue;
            }
            foreach ((array) ($result['Vulnerabilities'] ?? []) as $vulnerability) {
                $fix = $this->fix($vulnerability);
                if (null !== $fix) {
                    $fixes[] = $fix;
                }
            }
        }

        return $fixes;
    }

    private function fix(mixed $vulnerability): ?ImageVulnerability
    {
        if (!\is_array($vulnerability) || '' === self::text($vulnerability, 'FixedVersion')) {
            return null;
        }

        return new ImageVulnerability(
            self::text($vulnerability, 'VulnerabilityID'),
            self::text($vulnerability, 'PkgName'),
            self::text($vulnerability, 'InstalledVersion'),
            self::text($vulnerability, 'FixedVersion'),
        );
    }

    /** @param array<mixed> $vulnerability */
    private static function text(array $vulnerability, string $key): string
    {
        $value = $vulnerability[$key] ?? '';

        return \is_string($value) ? $value : '';
    }
}
