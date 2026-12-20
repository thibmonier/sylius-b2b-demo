<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-348: a plugin whose page still shows an older version than the last stable one on Packagist.
 */
final readonly class PluginVersionLag
{
    public function __construct(
        public string $slug,
        public string $shown,
        public string $published,
    ) {
    }
}
