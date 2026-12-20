<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: the workarounds waiting for an upstream fix. The weekly watch, not the memory, says when one can be removed.
 */
final readonly class PendingWorkaroundsSection
{
    public function __construct(private UpstreamStatus $upstream)
    {
    }

    public function render(?PendingWorkarounds $pending): string
    {
        return "## 🩹 Contournements en attente\n";
    }
}
