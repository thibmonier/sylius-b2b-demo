<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Reads the JSON report of `trivy image --pkg-types os --ignore-unfixed` run by the weekly watch on the image built from main.
 */
final readonly class TrivyImageScanFile implements ImageSecurityFixesSource
{
    public function __construct(private string $path)
    {
    }

    public function missingFixes(): ?array
    {
        return '' === $this->path ? null : [new ImageVulnerability($this->path, '', '', '')];
    }
}
