<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\ImageSecurityFixesSource;
use App\Demo\Stack\ImageVulnerability;

final readonly class FakeImageSecurityFixesSource implements ImageSecurityFixesSource
{
    /** @param list<ImageVulnerability>|null $fixes */
    public function __construct(private ?array $fixes = [])
    {
    }

    public function missingFixes(): ?array
    {
        return $this->fixes;
    }
}
