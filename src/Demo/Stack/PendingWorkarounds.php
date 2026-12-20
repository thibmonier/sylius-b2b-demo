<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: the documented workarounds, and the `conflict` entries of composer.json that no workaround documents.
 */
final readonly class PendingWorkarounds
{
    /**
     * @param list<PendingWorkaround> $workarounds
     * @param list<string>            $undocumented "package constraint" of each undocumented conflict
     */
    public function __construct(
        public array $workarounds,
        public array $undocumented,
    ) {
    }
}
