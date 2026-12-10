<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\ImageSecurityFixesSection;
use App\Demo\Stack\ImageVulnerability;
use PHPUnit\Framework\TestCase;

/**
 * A-63-2: a Debian fix missing from the image shows up in the weekly issue, before a merge makes the image scan of main red.
 */
final class ImageSecurityFixesSectionTest extends TestCase
{
    public function testAnImageWithoutMissingFixSaysSo(): void
    {
        self::assertStringContainsString('Aucun correctif Debian CRITICAL en attente', (new ImageSecurityFixesSection())->render(new FakeImageSecurityFixesSource()));
    }

    public function testAMissingFixIsListedWithBothVersions(): void
    {
        $output = (new ImageSecurityFixesSection())->render(new FakeImageSecurityFixesSource([new ImageVulnerability('CVE-2026-139281', 'linux-libc-dev', '6.1.192-2', '6.1.194-1')]));

        self::assertStringContainsString('| `linux-libc-dev` | 6.1.192-2 | 6.1.194-1 | CVE-2026-139281 |', $output);
    }

    public function testAMissingFixAsksForTheAptRefreshBeforeTheNextMerge(): void
    {
        $output = (new ImageSecurityFixesSection())->render(new FakeImageSecurityFixesSource([new ImageVulnerability('CVE-2026-139281', 'linux-libc-dev', '6.1.192-2', '6.1.194-1')]));

        self::assertStringContainsString('**1 correctif(s) Debian CRITICAL absent(s) de l\'image de `main`.** Relever `APT_SECURITY_REFRESH`', $output);
    }

    public function testAnUnreadableScanIsReportedRatherThanTakenForACleanImage(): void
    {
        $output = (new ImageSecurityFixesSection())->render(new FakeImageSecurityFixesSource(null));

        self::assertStringContainsString('Scan de l\'image indisponible cette semaine', $output);
    }

    public function testTheSectionHasItsHeading(): void
    {
        self::assertStringStartsWith('## 🛡️ Correctifs Debian de l\'image', (new ImageSecurityFixesSection())->render(new FakeImageSecurityFixesSource()));
    }
}
