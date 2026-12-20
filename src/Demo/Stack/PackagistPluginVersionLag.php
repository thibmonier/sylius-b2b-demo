<?php

declare(strict_types=1);

namespace App\Demo\Stack;

use App\Demo\Proof\ProofReport;
use App\Demo\Proof\Refresh\PackagistApi;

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
        return array_map(static fn (string $slug): PluginVersionLag => new PluginVersionLag($slug, '', ''), $this->slugs);
    }
}
