<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-348: the plugins whose page is behind Packagist, with the commands that refresh it.
 */
final class PluginsPackagistSection
{
    /** @param list<PluginVersionLag>|null $lags */
    public function render(?array $lags): string
    {
        return "## 📦 Plugins en retard sur Packagist\n";
    }
}
