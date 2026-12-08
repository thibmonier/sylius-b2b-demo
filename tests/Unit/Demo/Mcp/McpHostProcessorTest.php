<?php

declare(strict_types=1);

namespace App\Tests\Unit\Demo\Mcp;

use App\Demo\Mcp\McpHostProcessor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** US-329: the hosts given to the MCP server (DNS rebinding protection) come from the addresses the demo already knows. */
final class McpHostProcessorTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function values(): iterable
    {
        yield 'public address' => ['https://Sylius-B2B.thibaut-monier.fr/', 'sylius-b2b.thibaut-monier.fr'];
        yield 'address with a port' => ['http://localhost:8080', 'localhost'];
        yield 'bare host' => ['web-production-3c17c.up.railway.app', 'web-production-3c17c.up.railway.app'];
        yield 'empty' => ['', 'localhost'];
        yield 'blank' => ['   ', 'localhost'];
    }

    #[DataProvider('values')]
    public function testItGivesTheBareHostOrLocalhost(string $value, string $expected): void
    {
        $host = (new McpHostProcessor())->getEnv('demo_mcp_host', 'DEFAULT_URI', static fn (): string => $value);

        self::assertSame($expected, $host);
    }
}
