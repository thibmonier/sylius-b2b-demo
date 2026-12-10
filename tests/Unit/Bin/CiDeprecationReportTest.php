<?php

declare(strict_types=1);

namespace App\Tests\Unit\Bin;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

/**
 * US-325 (scenario 4): bin/ci-deprecation-report reads the event logs of the PHPUnit shards (--log-events-text) and
 * counts the deprecations that come from the dependencies apart from those that come from the demo, for the job summary.
 * A-62-2 (sprint 63): a deprecation whose message names an App\ class is a demo one, even when PHPUnit attributes it to a
 * dependency (deprecations raised while the container is compiled).
 * US-332 (sprint 64): a listed family that a dependency raises and that only the message ties to the demo goes to its own
 * column, "Demo, upstream fix", named under the table: still visible, but apart from what the demo can fix itself.
 */
final class CiDeprecationReportTest extends TestCase
{
    private const THIRD_TO_THIRD = 'issue triggered by third-party code calling into third-party code, suppressed using operator';

    private const FIRST_TO_THIRD = 'issue triggered by first-party code calling into third-party code';

    private const TEST_TO_THIRD = 'issue triggered by test code calling into third-party code';

    private const THIRD_TO_PHP = 'issue triggered by third-party code calling into PHP runtime';

    private const FIRST_SELF = 'issue triggered by first-party code calling into first-party code';

    private const RESOURCE_INTERFACE = 'Since sylius/resource-bundle 1.6: Specifying the interface for resources is deprecated and will be removed in 2.0. Please rely on auto-discovering interfaces instead. ';

    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/ci-deprecation-report-' . bin2hex(random_bytes(4));
        new Filesystem()->mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        new Filesystem()->remove($this->directory);
    }

    public function testADeprecationTriggeredByADependencyIsCountedAsADependencyOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/symfony/contracts/Deprecation/function.php', 25, 'Since symfony/framework-bundle 8.2: the interface is deprecated.')]);

        $process = $this->report([$log]);

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        self::assertStringContainsString('| `shard-1.txt` | 1 | 0 | 0 | 1 |', $process->getOutput());
    }

    public function testADeprecationTriggeredByTheDemoOrItsTestsIsCountedAsADemoOne(): void
    {
        $log = $this->log('shard-1.txt', [
            $this->deprecation(self::FIRST_TO_THIRD, 'vendor/a/Foo.php', 10, 'The method foo() is deprecated.'),
            $this->deprecation(self::TEST_TO_THIRD, 'vendor/a/Foo.php', 11, 'The method bar() is deprecated.'),
            $this->deprecation(self::FIRST_SELF, 'src/Foo.php', 12, 'Our own method is deprecated.'),
        ]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 0 | 3 | 0 | 3 |', $process->getOutput());
    }

    public function testADeprecationWhoseMessageNamesADemoClassIsCountedAsADemoOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/symfony/dependency-injection/Compiler/AutowirePass.php', 450, 'Since symfony/dependency-injection 8.2: Autowiring the "App\\Mcp\\DemoToolLoader" service by argument name is deprecated, use #[Target] instead.')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 0 | 1 | 0 | 1 |', $process->getOutput());
    }

    public function testTheResourceInterfaceSetBySyliusOnADemoModelIsADemoOneWithAnUpstreamFix(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/symfony/contracts/Deprecation/function.php', 25, self::RESOURCE_INTERFACE . 'Triggered by resource "sylius.adjustment" with model "App\\Entity\\Order\\Adjustment" and interface "Sylius\\Component\\Order\\Model\\AdjustmentInterface".')]);

        $process = $this->report([$log]);

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        self::assertStringContainsString('| `shard-1.txt` | 0 | 0 | 1 | 1 |', $process->getOutput());
    }

    public function testTheUpstreamFamiliesFoundAreNamedUnderTheTable(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/symfony/contracts/Deprecation/function.php', 25, self::RESOURCE_INTERFACE . 'Triggered by resource "sylius.order" with model "App\\Entity\\Order\\Order" and interface "Sylius\\Component\\Core\\Model\\OrderInterface".')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('Demo, upstream fix: `classes.interface` set by default by the Sylius bundles on a resource whose model the demo replaces (US-332)', $process->getOutput());
    }

    public function testTheResourceInterfaceFamilyTriggeredByTheDemoItselfStaysADemoOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::FIRST_TO_THIRD, 'vendor/symfony/contracts/Deprecation/function.php', 25, self::RESOURCE_INTERFACE . 'Triggered by resource "app.thing" with model "App\\Entity\\Thing" and interface "App\\Entity\\ThingInterface".')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 0 | 1 | 0 | 1 |', $process->getOutput());
    }

    public function testTheResourceInterfaceFamilyOnADependencyModelStaysADependencyOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/symfony/contracts/Deprecation/function.php', 25, self::RESOURCE_INTERFACE . 'Triggered by resource "sylius_refund.refund" with model "Sylius\\RefundPlugin\\Entity\\Refund" and interface "Sylius\\RefundPlugin\\Entity\\RefundInterface".')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 1 | 0 | 0 | 1 |', $process->getOutput());
    }

    public function testNoUpstreamLineWhenNoUpstreamFamilyIsFound(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/a/Foo.php', 1, 'Since symfony/framework-bundle 8.2: the interface is deprecated.')]);

        $process = $this->report([$log]);

        self::assertStringNotContainsString('Demo, upstream fix:', $process->getOutput());
    }

    public function testAClassOfAnotherNamespaceThatContainsAppStaysADependencyOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_THIRD, 'vendor/a/Foo.php', 12, 'The "Acme\\App\\Foo" and "MyApp\\Bar" classes are deprecated.')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 1 | 0 | 0 | 1 |', $process->getOutput());
    }

    public function testAPhpDeprecationRaisedByADependencyIsCountedAsADependencyOne(): void
    {
        $log = $this->log('shard-1.txt', [$this->deprecation(self::THIRD_TO_PHP, 'vendor/a/Foo.php', 40, 'Implicit conversion is deprecated.', 'PHP Deprecation')]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 1 | 0 | 0 | 1 |', $process->getOutput());
    }

    public function testTheSameDeprecationTriggeredByManyTestsIsCountedOnce(): void
    {
        $same = $this->deprecation(self::THIRD_TO_THIRD, 'vendor/doctrine/deprecations/src/Deprecation.php', 208, 'Doctrine\DBAL\Types\Type::getType is deprecated.');
        $other = $this->deprecation(self::THIRD_TO_THIRD, 'vendor/doctrine/deprecations/src/Deprecation.php', 208, 'The DateTimeType type is deprecated.');
        $log = $this->log('shard-1.txt', [$same, $same, $other, $same]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 2 | 0 | 0 | 2 |', $process->getOutput());
    }

    public function testAMessageOnSeveralLinesIsOneDeprecationAndOtherEventsAreIgnored(): void
    {
        $multiline = $this->deprecation(self::THIRD_TO_THIRD, 'vendor/doctrine/orm/Foo.php', 133, "Specifying the nullable attribute is a no-op.\nThe ORM will always set it to false.\nDoing so is deprecated.");
        $warning = "Test Triggered PHP Warning (App\\Tests\\FooTest::testFoo, suppressed using operator) in /app/tests/FooTest.php:36\nUndefined variable\n";
        $log = $this->log('shard-1.txt', [$multiline, $warning]);

        $process = $this->report([$log]);

        self::assertStringContainsString('| `shard-1.txt` | 1 | 0 | 0 | 1 |', $process->getOutput());
    }

    public function testTheShardsAreAddedUpAndTheSameDeprecationIsCountedOncePerShard(): void
    {
        $dependency = $this->deprecation(self::THIRD_TO_THIRD, 'vendor/a/Foo.php', 1, 'Deprecated in every shard.');
        $first = $this->log('shard-1.txt', [$dependency, $this->deprecation(self::FIRST_TO_THIRD, 'vendor/a/Foo.php', 2, 'Called by the demo.')]);
        $second = $this->log('shard-2.txt', [$dependency]);

        $process = $this->report([$first, $second]);

        $output = $process->getOutput();
        self::assertStringContainsString('| `shard-1.txt` | 1 | 1 | 0 | 2 |', $output);
        self::assertStringContainsString('| `shard-2.txt` | 1 | 0 | 0 | 1 |', $output);
        self::assertStringContainsString('| **Total** | 2 | 1 | 0 | 3 |', $output);
    }

    public function testALogWithoutDeprecationGivesZeroes(): void
    {
        $process = $this->report([$this->log('shard-1.txt', ["Before Test Method Called (App\\Tests\\FooTest::setUp)\n"])]);

        self::assertStringContainsString('| **Total** | 0 | 0 | 0 | 0 |', $process->getOutput());
    }

    public function testAnUnreadableLogIsAnError(): void
    {
        $process = $this->report([$this->directory . '/absent.txt']);

        self::assertSame(2, $process->getExitCode());
        self::assertStringContainsString('Unreadable event log', $process->getErrorOutput());
    }

    private function deprecation(string $trigger, string $file, int $line, string $message, string $kind = 'Deprecation'): string
    {
        return \sprintf("Test Triggered %s (App\\Tests\\FooTest::testFoo, %s) in /app/%s:%d\n%s\n", $kind, $trigger, $file, $line, $message);
    }

    /** @param list<string> $events */
    private function log(string $name, array $events): string
    {
        $path = $this->directory . '/' . $name;
        file_put_contents($path, "Event Facade Sealed\nBefore Test Method Called (App\\Tests\\FooTest::setUp)\n" . implode("Before Test Method Finished:\n", $events));

        return $path;
    }

    /** @param list<string> $logs */
    private function report(array $logs): Process
    {
        $process = new Process(['php', \dirname(__DIR__, 3) . '/bin/ci-deprecation-report', ...$logs]);
        $process->run();

        return $process;
    }
}
