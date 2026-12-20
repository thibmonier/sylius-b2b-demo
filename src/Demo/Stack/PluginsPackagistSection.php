<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-348: the plugins whose page is behind Packagist, with the commands that refresh it. The refresh is a pull request of
 * the demo: config/demo/proof.json and config/demo/compatibility.json are committed files.
 */
final class PluginsPackagistSection
{
    /** @param list<PluginVersionLag>|null $lags */
    public function render(?array $lags): string
    {
        return "## 📦 Plugins en retard sur Packagist\n\n" . match (true) {
            null === $lags => "Vérification impossible cette semaine : Packagist injoignable. Les pages ne sont pas déclarées à jour.\n",
            [] === $lags => "Toutes les pages annoncent la dernière version stable de Packagist.\n",
            default => implode("\n", array_map($this->line(...), $lags)) . "\n",
        };
    }

    private function line(PluginVersionLag $lag): string
    {
        return \sprintf(
            '- [ ] %1$s : pages en %2$s, Packagist en %3$s → `php bin/proof-refresh --only=%1$s` et `php bin/compat-refresh --only=%1$s`',
            $lag->slug,
            $lag->shown,
            $lag->published,
        );
    }
}
