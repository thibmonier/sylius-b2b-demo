<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Proof\ProofFact;
use App\Demo\Proof\ProofReport;
use App\Demo\Proof\Refresh\PackagistApi;
use App\Demo\Proof\Refresh\SourceUnavailable;
use App\Demo\Stack\PackagistPluginVersionLag;
use App\Demo\Stack\PluginVersionLag;
use PHPUnit\Framework\TestCase;

/**
 * US-348: a release published since the last refresh of proof.json is named by the weekly watch.
 */
final class PackagistPluginVersionLagTest extends TestCase
{
    public function testAPluginBehindPackagistIsALag(): void
    {
        $lags = $this->source(['sylius-health-plugin' => ['v0.8.0', 'v0.9.0']])->lags();

        self::assertEquals([new PluginVersionLag('sylius-health-plugin', 'v0.8.0', 'v0.9.0')], $lags);
    }

    public function testAPluginShowingTheLastStableVersionIsNoLag(): void
    {
        self::assertSame([], $this->source(['sylius-health-plugin' => ['v0.8.0']])->lags());
    }

    public function testAPreReleaseIsNotALag(): void
    {
        self::assertSame([], $this->source(['sylius-health-plugin' => ['v0.8.0', 'v0.9.0-beta.1']])->lags());
    }

    public function testAnUnreachablePackagistGivesNoVerdict(): void
    {
        self::assertNull($this->source(null)->lags());
    }

    /** @param array<string, list<string>>|null $published versions per slug; null: Packagist does not answer */
    private function source(?array $published): PackagistPluginVersionLag
    {
        $proof = new ProofReport('2026-12-20T00:00:00Z', [
            'sylius-health-plugin' => ['version' => ProofFact::verified('v0.8.0', 'https://packagist.org/packages/tmonier/sylius-health-plugin', '2026-12-20')],
        ]);
        $packagist = new class($published) implements PackagistApi {
            /** @param array<string, list<string>>|null $published */
            public function __construct(private readonly ?array $published)
            {
            }

            public function package(string $name): ?array
            {
                if (null === $this->published) {
                    throw new SourceUnavailable('Packagist is not reachable for ' . $name);
                }
                $versions = $this->published[substr($name, \strlen('tmonier/'))] ?? null;

                return null === $versions ? null : ['versions' => array_fill_keys($versions, [])];
            }
        };

        return new PackagistPluginVersionLag(['sylius-health-plugin'], $proof, $packagist);
    }
}
