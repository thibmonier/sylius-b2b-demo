<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Debian security fixes published but missing from the image built from main (A-63-2).
 */
interface ImageSecurityFixesSource
{
    /**
     * @return list<ImageVulnerability>|null null when the scan could not be read: the report says so instead of claiming the image is clean
     */
    public function missingFixes(): ?array;
}
