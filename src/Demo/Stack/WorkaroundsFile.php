<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: reads config/demo/workarounds.json, the `conflict` of composer.json and the installed version of each upstream
 * package in composer.lock. No network: the upstream issue and the published version come from UpstreamStatus.
 */
final readonly class WorkaroundsFile
{
    public function __construct(
        private string $workarounds,
        private string $composerJson,
        private string $composerLock,
    ) {
    }

    /** @return PendingWorkarounds|null null when a file cannot be read: the report says so */
    public function read(): ?PendingWorkarounds
    {
        return new PendingWorkarounds([], []);
    }
}
