<?php

declare(strict_types=1);

namespace App\Demo\Stack;

use App\Demo\Proof\Refresh\LatestStableVersion;
use App\Demo\Proof\Refresh\PackagistApi;
use App\Demo\Proof\Refresh\SourceUnavailable;

/**
 * A-66-2: the state of an upstream issue through `gh` (its own authentication, no token read here) and the last stable
 * release on Packagist. Any failure gives null: the section says the state is unknown, never that the issue is open.
 */
final readonly class GhPackagistUpstreamStatus implements UpstreamStatus
{
    public function __construct(private PackagistApi $packagist)
    {
    }

    public function issueState(string $issue): ?string
    {
        if (1 !== preg_match('~^([\w.-]+/[\w.-]+)#(\d+)$~', $issue, $parts)) {
            return null;
        }
        $state = trim((string) shell_exec(\sprintf('gh issue view %s -R %s --json state -q .state 2>/dev/null', escapeshellarg($parts[2]), escapeshellarg($parts[1]))));

        return \in_array($state, ['OPEN', 'CLOSED'], true) ? $state : null;
    }

    public function latestStable(string $package): ?string
    {
        try {
            $data = $this->packagist->package($package);
        } catch (SourceUnavailable) {
            return null;
        }
        $versions = \is_array($data['versions'] ?? null) ? array_keys($data['versions']) : [];

        return LatestStableVersion::of($versions);
    }
}
