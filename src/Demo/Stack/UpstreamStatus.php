<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: what upstream says about a workaround.
 */
interface UpstreamStatus
{
    /** @return 'OPEN'|'CLOSED'|null the state of an issue written "Owner/Repo#123", null when it cannot be read */
    public function issueState(string $issue): ?string;

    /** @return string|null the last stable version of a Packagist package, null when Packagist cannot be read */
    public function latestStable(string $package): ?string;
}
