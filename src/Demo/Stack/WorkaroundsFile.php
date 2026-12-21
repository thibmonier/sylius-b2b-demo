<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * A-66-2: reads config/demo/workarounds.json, the `conflict` of composer.json and the installed version of each upstream
 * package in composer.lock. No network: the upstream issue and the published version come from UpstreamStatus.
 */
final readonly class WorkaroundsFile
{
    public function __construct(
        private string $workarounds,
        private string $composerJson,
        private string $composerLock,
    ) {
    }

    /** @return PendingWorkarounds|null null when a file cannot be read: the report says so */
    public function read(): ?PendingWorkarounds
    {
        $config = self::json($this->workarounds);
        $composer = self::json($this->composerJson);
        $lock = self::json($this->composerLock);
        if (null === $config || null === $composer || null === $lock) {
            return null;
        }

        $workarounds = [];
        $documented = [];
        foreach ((array) ($config['workarounds'] ?? []) as $entry) {
            if (\is_array($entry)) {
                $workarounds[] = $this->workaround($entry, $lock);
                $documented = [...$documented, ...array_values(array_filter((array) ($entry['conflicts'] ?? []), is_string(...)))];
            }
        }

        return new PendingWorkarounds($workarounds, self::undocumented((array) ($composer['conflict'] ?? []), $documented));
    }

    /**
     * @param array<mixed> $entry
     * @param array<mixed> $lock
     */
    private function workaround(array $entry, array $lock): PendingWorkaround
    {
        $upstream = self::text($entry, 'upstream');

        return new PendingWorkaround(
            self::text($entry, 'subject'),
            self::text($entry, 'reason'),
            self::text($entry, 'issue'),
            $upstream,
            self::installed($lock, $upstream),
            self::text($entry, 'task'),
        );
    }

    /** @param array<mixed> $entry */
    private static function text(array $entry, string $key): string
    {
        return \is_string($entry[$key] ?? null) ? $entry[$key] : '';
    }

    /** @param array<mixed> $lock */
    private static function installed(array $lock, string $package): ?string
    {
        foreach ([...(array) ($lock['packages'] ?? []), ...(array) ($lock['packages-dev'] ?? [])] as $installed) {
            if (\is_array($installed) && $package === ($installed['name'] ?? null)) {
                return \is_string($installed['version'] ?? null) ? $installed['version'] : null;
            }
        }

        return null;
    }

    /**
     * @param array<mixed> $conflicts
     * @param list<string> $documented
     *
     * @return list<string>
     */
    private static function undocumented(array $conflicts, array $documented): array
    {
        $lines = [];
        foreach ($conflicts as $package => $constraint) {
            if (!\in_array((string) $package, $documented, true)) {
                $lines[] = $package . ' ' . (\is_string($constraint) ? $constraint : '');
            }
        }

        return $lines;
    }

    /** @return array<mixed>|null */
    private static function json(string $path): ?array
    {
        $data = is_readable($path) ? json_decode((string) file_get_contents($path), true) : null;

        return \is_array($data) ? $data : null;
    }
}
