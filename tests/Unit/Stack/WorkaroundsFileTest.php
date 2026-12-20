<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\PendingWorkaround;
use App\Demo\Stack\WorkaroundsFile;
use PHPUnit\Framework\TestCase;

/**
 * A-66-2: every Composer conflict of the demo is either documented with its upstream issue, or reported.
 */
final class WorkaroundsFileTest extends TestCase
{
    /** @var list<string> */
    private array $files = [];

    protected function tearDown(): void
    {
        array_map(unlink(...), array_filter($this->files, is_file(...)));
    }

    public function testADocumentedConflictIsAWorkaroundWithTheInstalledUpstreamVersion(): void
    {
        $pending = $this->file(['api-platform/metadata' => '>=5.1'])->read();

        self::assertEquals([new PendingWorkaround('API Platform 5.1 exclue', 'casse Sylius', 'Sylius/Sylius#19442', 'sylius/sylius', 'v2.3.5', 'T-TECH-66-04')], $pending?->workarounds);
    }

    public function testAConflictThatNoWorkaroundDocumentsIsReported(): void
    {
        $pending = $this->file(['api-platform/metadata' => '>=5.1', 'vendor/other' => '>=2.0'])->read();

        self::assertSame(['vendor/other >=2.0'], $pending?->undocumented);
    }

    public function testAMissingWorkaroundsFileIsNotReadAsNoWorkaround(): void
    {
        self::assertNull((new WorkaroundsFile('/nonexistent/workarounds.json', $this->write('{}'), $this->write('{}')))->read());
    }

    /** @param array<string, string> $conflicts */
    private function file(array $conflicts): WorkaroundsFile
    {
        $workarounds = ['workarounds' => [[
            'subject' => 'API Platform 5.1 exclue',
            'conflicts' => ['api-platform/metadata'],
            'reason' => 'casse Sylius',
            'issue' => 'Sylius/Sylius#19442',
            'upstream' => 'sylius/sylius',
            'task' => 'T-TECH-66-04',
        ]]];
        $lock = ['packages' => [['name' => 'sylius/sylius', 'version' => 'v2.3.5']], 'packages-dev' => []];

        return new WorkaroundsFile(
            $this->write((string) json_encode($workarounds)),
            $this->write((string) json_encode(['conflict' => $conflicts])),
            $this->write((string) json_encode($lock)),
        );
    }

    private function write(string $content): string
    {
        $path = sys_get_temp_dir() . '/workarounds-' . bin2hex(random_bytes(4)) . '.json';
        file_put_contents($path, $content);
        $this->files[] = $path;

        return $path;
    }
}
