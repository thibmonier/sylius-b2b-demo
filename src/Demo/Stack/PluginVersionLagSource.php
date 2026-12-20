<?php

declare(strict_types=1);

namespace App\Demo\Stack;

interface PluginVersionLagSource
{
    /**
     * @return list<PluginVersionLag>|null null when Packagist could not be read: the report says so instead of claiming the pages are up to date
     */
    public function lags(): ?array;
}
