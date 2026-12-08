<?php

declare(strict_types=1);

namespace App\Demo\Mcp;

use Symfony\Component\DependencyInjection\EnvVarProcessorInterface;

/**
 * US-329: `%env(demo_mcp_host:DEFAULT_URI)%` is the bare host of an address (or of a bare host name), for
 * `mcp.servers.sylius_shop.http.allowed_hosts`: mcp-bundle 0.15 accepts only `localhost` unless the shop hosts are listed.
 * Without a usable value it gives `localhost` (already allowed), never an empty host that would let an empty Host header pass.
 */
final class McpHostProcessor implements EnvVarProcessorInterface
{
    private const FALLBACK = 'localhost';

    public function getEnv(string $prefix, string $name, \Closure $getEnv): string
    {
        $value = $getEnv($name);
        if (!\is_string($value)) {
            return self::FALLBACK;
        }

        $host = parse_url(str_contains($value, '://') ? $value : 'https://' . trim($value), \PHP_URL_HOST);

        return \is_string($host) && '' !== $host ? strtolower($host) : self::FALLBACK;
    }

    public static function getProvidedTypes(): array
    {
        return ['demo_mcp_host' => 'string'];
    }
}
