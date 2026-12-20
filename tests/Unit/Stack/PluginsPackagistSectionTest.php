<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\PluginsPackagistSection;
use App\Demo\Stack\PluginVersionLag;
use PHPUnit\Framework\TestCase;

/**
 * US-348: the plugin, the version the pages show, the published one, and the commands that refresh the pages.
 */
final class PluginsPackagistSectionTest extends TestCase
{
    public function testALagNamesBothVersionsAndTheRefreshCommands(): void
    {
        $output = (new PluginsPackagistSection())->render([new PluginVersionLag('sylius-health-plugin', 'v0.8.0', 'v0.9.0')]);

        self::assertStringContainsString('- [ ] sylius-health-plugin : pages en v0.8.0, Packagist en v0.9.0 → `php bin/proof-refresh --only=sylius-health-plugin` et `php bin/compat-refresh --only=sylius-health-plugin`', $output);
    }

    public function testWithoutLagTheSectionSaysTheVersionsMatch(): void
    {
        self::assertStringContainsString('Toutes les pages annoncent la dernière version stable de Packagist', (new PluginsPackagistSection())->render([]));
    }

    public function testAnUnreachablePackagistIsSaidWithoutConcludingUpToDate(): void
    {
        $output = (new PluginsPackagistSection())->render(null);

        self::assertStringContainsString('Vérification impossible cette semaine : Packagist injoignable', $output);
        self::assertStringNotContainsString('dernière version stable', $output);
    }
}
