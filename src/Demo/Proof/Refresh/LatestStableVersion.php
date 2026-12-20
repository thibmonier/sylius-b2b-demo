<?php

declare(strict_types=1);

namespace App\Demo\Proof\Refresh;

/**
 * The highest stable tag of a package ("v1.2.0", "1.2"): a beta, an RC or a dev branch is never the published version.
 * Shared by the proof refresh and the weekly watch (US-348), so both read the same version.
 */
final class LatestStableVersion
{
    /** @param list<int|string> $versions */
    public static function of(array $versions): ?string
    {
        $latest = null;
        foreach ($versions as $version) {
            $version = (string) $version;
            if (1 !== preg_match('/^v?\d+(?:\.\d+){0,3}$/', $version)) {
                continue;
            }
            if (null === $latest || version_compare(ltrim($version, 'v'), ltrim($latest, 'v'), '>')) {
                $latest = $version;
            }
        }

        return $latest;
    }
}
