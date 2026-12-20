<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\DockerImage;
use App\Demo\Stack\DockerImagesSection;
use PHPUnit\Framework\TestCase;

/**
 * US-335: an image is late when an open Dependabot pull request bumps it, never because a list in the code says so.
 */
final class DockerImagesSectionTest extends TestCase
{
    public function testEachDeclaredImageIsListedWithItsRealTag(): void
    {
        $output = (new DockerImagesSection())->render($this->images(), [], []);

        self::assertStringContainsString('- dunglas/frankenphp : 1-php8.6-bookworm', $output);
        self::assertStringContainsString('- mysql : 8.4.13', $output);
    }

    public function testAnImageBumpedByAnOpenDependabotPullRequestIsLateWithItsLink(): void
    {
        $output = (new DockerImagesSection())->render($this->images(), [['number' => 321, 'title' => 'chore(deps): Bump node from 24-bookworm-slim to 26-bookworm-slim in /docker']], []);

        self::assertStringContainsString('- [ ] node : 24-bookworm-slim (PR Dependabot #321)', $output);
        self::assertStringNotContainsString('- [ ] mysql', $output);
    }

    public function testWithoutDependabotPullRequestTheImagesAreUpToDateAccordingToDependabot(): void
    {
        self::assertStringContainsString("### Images à jour selon Dependabot\n- dunglas/frankenphp", (new DockerImagesSection())->render($this->images(), [], []));
    }

    public function testAnImageWithoutDigestIsReportedAsNotPinned(): void
    {
        $output = (new DockerImagesSection())->render([new DockerImage('node', '24-bookworm-slim', false)], [], []);

        self::assertStringContainsString('- node : 24-bookworm-slim, sans empreinte `@sha256` (non figée)', $output);
    }

    public function testUnreadableFilesAreReportedRatherThanTakenForUpToDateImages(): void
    {
        $output = (new DockerImagesSection())->render(null, [], []);

        self::assertStringContainsString('Images non relevées', $output);
        self::assertStringNotContainsString('à jour', $output);
    }

    /** @return list<DockerImage> */
    private function images(): array
    {
        return [
            new DockerImage('dunglas/frankenphp', '1-php8.6-bookworm', true),
            new DockerImage('node', '24-bookworm-slim', true),
            new DockerImage('mysql', '8.4.13', true),
        ];
    }
}
