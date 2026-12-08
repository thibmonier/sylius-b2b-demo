<?php

declare(strict_types=1);

namespace App\Tests\Unit\Demo\Mcp;

use PHPUnit\Framework\TestCase;

/**
 * US-329: sylius/mcp-server-plugin 0.3 serves the MCP server on /mcp/shop. No file of the demo may keep the former
 * /_mcp entry point; the failure names every file that does.
 */
final class NoLegacyMcpEndpointTest extends TestCase
{
    private const LEGACY_ENDPOINT = '/_mcp';

    private const SCANNED_DIRECTORIES = ['config', 'src', 'templates'];

    private const IGNORED_FILES = ['config/reference.php', 'config/schema.json'];

    public function testNoFileKeepsTheLegacyMcpEndpoint(): void
    {
        self::assertSame([], $this->filesKeepingTheLegacyEndpoint(), 'Files still on ' . self::LEGACY_ENDPOINT);
    }

    /** @return list<string> */
    private function filesKeepingTheLegacyEndpoint(): array
    {
        $root = \dirname(__DIR__, 4);
        $offenders = [];
        foreach (self::SCANNED_DIRECTORIES as $directory) {
            foreach ($this->filesOf($root, $directory) as $relative) {
                if (!\in_array($relative, self::IGNORED_FILES, true) && str_contains((string) file_get_contents($root . '/' . $relative), self::LEGACY_ENDPOINT)) {
                    $offenders[] = $relative;
                }
            }
        }
        sort($offenders);

        return $offenders;
    }

    /** @return iterable<string> */
    private function filesOf(string $root, string $directory): iterable
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/' . $directory, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file instanceof \SplFileInfo && $file->isFile()) {
                yield substr($file->getPathname(), \strlen($root) + 1);
            }
        }
    }
}
