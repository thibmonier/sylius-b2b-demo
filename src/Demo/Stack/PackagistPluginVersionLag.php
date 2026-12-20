<?php

declare(strict_types=1);

namespace App\Demo\Stack;

use App\Demo\Proof\ProofFact;
use App\Demo\Proof\ProofReport;
use App\Demo\Proof\Refresh\LatestStableVersion;
use App\Demo\Proof\Refresh\PackagistApi;
use App\Demo\Proof\Refresh\SourceUnavailable;

/**
 * US-348: compares the version config/demo/proof.json shows for each plugin with the last stable one on Packagist. The
 * check stays in the weekly watch: the CI of a pull request has no network access to Packagist.
 */
final readonly class PackagistPluginVersionLag implements PluginVersionLagSource
{
    /** @param list<string> $slugs */
    public function __construct(
        private array $slugs,
        private ProofReport $proof,
        private PackagistApi $packagist,
        private string $vendor = 'tmonier',
    ) {
    }

    public function lags(): ?array
    {
        $lags = [];

        try {
            foreach ($this->slugs as $slug) {
                $lag = $this->lag($slug);
                if (null !== $lag) {
                    $lags[] = $lag;
                }
            }
        } catch (SourceUnavailable) {
            return null;
        }

        return $lags;
    }

    /** @throws SourceUnavailable */
    private function lag(string $slug): ?PluginVersionLag
    {
        $shown = $this->proof->fact($slug, 'version');
        if (ProofFact::VERIFIED !== $shown->status || !\is_string($shown->value)) {
            return null;
        }
        $package = $this->packagist->package($this->vendor . '/' . $slug);
        $versions = \is_array($package['versions'] ?? null) ? array_keys($package['versions']) : [];
        $published = LatestStableVersion::of($versions);
        if (null === $published || !version_compare(ltrim($published, 'v'), ltrim($shown->value, 'v'), '>')) {
            return null;
        }

        return new PluginVersionLag($slug, $shown->value, $published);
    }
}
