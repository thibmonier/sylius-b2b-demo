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
        $title = "## 🩹 Contournements en attente\n\n";
        if (null === $pending) {
            return $title . "Contournements non relevés : `config/demo/workarounds.json`, `composer.json` ou `composer.lock` illisible.\n";
        }
        $lines = [
            ...array_map($this->line(...), $pending->workarounds),
            ...array_map(static fn (string $conflict): string => '- [ ] `conflict` sans contournement documenté : ' . $conflict . ' (à décrire dans `config/demo/workarounds.json` avec son issue amont)', $pending->undocumented),
        ];

        return $title . ([] === $lines ? 'Aucun contournement en attente' : implode("\n", $lines)) . "\n";
    }

    private function line(PendingWorkaround $workaround): string
    {
        return \sprintf('- [ ] %s (%s) : %s. %s ; %s', $workaround->subject, $workaround->task, $workaround->reason, $this->issue($workaround->issue), $this->release($workaround));
    }

    private function issue(string $issue): string
    {
        return match ($this->upstream->issueState($issue)) {
            'OPEN' => $issue . ' ouverte',
            'CLOSED' => '**' . $issue . ' fermée : lever le contournement**',
            default => 'état de ' . $issue . ' inconnu cette semaine',
        };
    }

    private function release(PendingWorkaround $workaround): string
    {
        $installed = $workaround->upstream . ' installé ' . ($workaround->installed ?? '(absent du lock)');
        $latest = $this->upstream->latestStable($workaround->upstream);
        if (null === $latest) {
            return $installed . ', dernière version publiée inconnue';
        }
        if (null !== $workaround->installed && version_compare(ltrim($latest, 'v'), ltrim($workaround->installed, 'v'), '>')) {
            return $installed . ', **' . $latest . ' publiée : vérifier si elle corrige**';
        }

        return $installed . ', aucune version plus récente';
    }
}
