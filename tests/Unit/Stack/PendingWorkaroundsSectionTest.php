<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\PendingWorkaround;
use App\Demo\Stack\PendingWorkarounds;
use App\Demo\Stack\PendingWorkaroundsSection;
use App\Demo\Stack\UpstreamStatus;
use PHPUnit\Framework\TestCase;

/**
 * A-66-2: the weekly watch, not the memory, says when the API Platform exclusion can be removed.
 */
final class PendingWorkaroundsSectionTest extends TestCase
{
    public function testAnOpenIssueKeepsTheWorkaroundListedWithItsReasonAndTask(): void
    {
        self::assertStringContainsString(
            '- [ ] API Platform 5.1 exclue (T-TECH-66-04) : casse Sylius. Sylius/Sylius#19442 ouverte ; sylius/sylius installé v2.3.5, aucune version plus récente',
            $this->render('OPEN', 'v2.3.5'),
        );
    }

    public function testAClosedIssueAsksToRemoveTheWorkaround(): void
    {
        self::assertStringContainsString('**Sylius/Sylius#19442 fermée : lever le contournement**', $this->render('CLOSED', 'v2.3.5'));
    }

    public function testANewerUpstreamReleaseIsPointedOut(): void
    {
        self::assertStringContainsString('sylius/sylius installé v2.3.5, **v2.3.6 publiée : vérifier si elle corrige**', $this->render('OPEN', 'v2.3.6'));
    }

    public function testAnUnreadableIssueIsSaidRatherThanTakenForOpen(): void
    {
        $output = $this->render(null, 'v2.3.5');

        self::assertStringContainsString('état de Sylius/Sylius#19442 inconnu cette semaine', $output);
        self::assertStringNotContainsString('ouverte', $output);
    }

    public function testAnUndocumentedConflictIsReported(): void
    {
        $output = (new PendingWorkaroundsSection($this->upstream('OPEN', 'v2.3.5')))->render(new PendingWorkarounds([], ['vendor/other >=2.0']));

        self::assertStringContainsString('- [ ] `conflict` sans contournement documenté : vendor/other >=2.0', $output);
    }

    public function testWithoutWorkaroundTheSectionSaysSo(): void
    {
        self::assertStringContainsString('Aucun contournement en attente', (new PendingWorkaroundsSection($this->upstream('OPEN', null)))->render(new PendingWorkarounds([], [])));
    }

    public function testUnreadableFilesAreSaid(): void
    {
        self::assertStringContainsString('Contournements non relevés', (new PendingWorkaroundsSection($this->upstream('OPEN', null)))->render(null));
    }

    /** @param 'OPEN'|'CLOSED'|null $state */
    private function render(?string $state, ?string $latest): string
    {
        $workaround = new PendingWorkaround('API Platform 5.1 exclue', 'casse Sylius', 'Sylius/Sylius#19442', 'sylius/sylius', 'v2.3.5', 'T-TECH-66-04');

        return (new PendingWorkaroundsSection($this->upstream($state, $latest)))->render(new PendingWorkarounds([$workaround], []));
    }

    /** @param 'OPEN'|'CLOSED'|null $state */
    private function upstream(?string $state, ?string $latest): UpstreamStatus
    {
        return new class($state, $latest) implements UpstreamStatus {
            /** @param 'OPEN'|'CLOSED'|null $state */
            public function __construct(private readonly ?string $state, private readonly ?string $latest)
            {
            }

            public function issueState(string $issue): ?string
            {
                return $this->state;
            }

            public function latestStable(string $package): ?string
            {
                return $this->latest;
            }
        };
    }
}
