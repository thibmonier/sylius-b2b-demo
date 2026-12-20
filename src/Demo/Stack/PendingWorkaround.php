<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: a workaround waiting for an upstream fix (a Composer conflict, a subclass), with the issue that tracks the fix.
 */
final readonly class PendingWorkaround
{
    public function __construct(
        public string $subject,
        public string $reason,
        public string $issue,
        public string $upstream,
        public ?string $installed,
        public string $task,
    ) {
    }
}
