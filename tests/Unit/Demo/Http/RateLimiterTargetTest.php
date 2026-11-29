<?php

declare(strict_types=1);

namespace App\Tests\Unit\Demo\Http;

use App\Demo\Controller\WebhookReceiverController;
use App\Demo\Http\DemoGateListener;
use App\Demo\Http\RateLimitSubscriber;
use App\Demo\Http\ShopRateLimitListener;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Attribute\Target;

/**
 * US-325: every demo limiter is injected by its #[Target], never by the parameter name alone
 * (deprecated since Symfony 8.1, raised while the container compiles).
 */
final class RateLimiterTargetTest extends TestCase
{
    /** @return iterable<string, array{class-string, string, string}> */
    public static function limiters(): iterable
    {
        yield 'login' => [RateLimitSubscriber::class, 'demoLoginLimiter', 'demo_login'];
        yield 'public' => [RateLimitSubscriber::class, 'demoPublicLimiter', 'demo_public'];
        yield 'forms' => [RateLimitSubscriber::class, 'demoFormsLimiter', 'demo_forms'];
        yield 'punchout start' => [RateLimitSubscriber::class, 'demoPunchoutStartLimiter', 'demo_punchout_start'];
        yield 'punchout order' => [RateLimitSubscriber::class, 'demoPunchoutOrderLimiter', 'demo_punchout_order'];
        yield 'punchout OCI return' => [RateLimitSubscriber::class, 'demoPunchoutOciReturnLimiter', 'demo_punchout_oci_return'];
        yield 'API auth' => [RateLimitSubscriber::class, 'demoApiAuthLimiter', 'demo_api_auth'];
        yield 'API write' => [RateLimitSubscriber::class, 'demoApiWriteLimiter', 'demo_api_write'];
        yield 'MCP' => [RateLimitSubscriber::class, 'demoMcpLimiter', 'demo_mcp'];
        yield 'export' => [RateLimitSubscriber::class, 'demoExportLimiter', 'demo_export'];
        yield 'journey' => [RateLimitSubscriber::class, 'demoJourneyLimiter', 'demo_journey'];
        yield 'fleet' => [RateLimitSubscriber::class, 'demoFleetLimiter', 'demo_fleet'];
        yield 'shop' => [ShopRateLimitListener::class, 'demoShopLimiter', 'demo_shop'];
        yield 'gate' => [DemoGateListener::class, 'demoGateLimiter', 'demo_gate'];
        yield 'webhook receiver' => [WebhookReceiverController::class, 'demoWebhookReceiverLimiter', 'demo_webhook_receiver'];
    }

    /** @param class-string $class */
    #[DataProvider('limiters')]
    public function testTheLimiterIsInjectedByItsTarget(string $class, string $parameter, string $limiter): void
    {
        $constructor = (new \ReflectionClass($class))->getConstructor();
        self::assertNotNull($constructor);

        $targets = [];
        foreach ($constructor->getParameters() as $candidate) {
            if ($candidate->getName() !== $parameter) {
                continue;
            }
            foreach ($candidate->getAttributes(Target::class) as $attribute) {
                $targets[] = $attribute->newInstance()->name;
            }
        }

        self::assertSame([$limiter], $targets);
    }
}
