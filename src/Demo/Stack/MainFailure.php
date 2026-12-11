<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Why and since when the default branch of a plugin is red (A-63-3): the failed steps of the red jobs, and the date of
 * the first run of the red streak of their workflow on main.
 */
final readonly class MainFailure
{
    /**
     * @param list<string> $steps          failed steps, "step (job)", or the check name when it is not an Actions job
     * @param ?string      $firstRedRun    Y-m-d of the oldest run of the red streak, null when the history could not be read
     * @param bool         $olderRunsUnread true when every run read was red: the streak may have started earlier
     */
    public function __construct(
        public array $steps = [],
        public ?string $firstRedRun = null,
        public bool $olderRunsUnread = false,
    ) {
    }
}
