<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Kernel;

/**
 * US-324: Symfony 8.1 loses its security support on 2027-01-31, the demo must run on 8.2 or later.
 */
final class SymfonyVersionTest extends TestCase
{
    public function testTheKernelRunsOnSymfony82OrLater(): void
    {
        // Read through reflection: PHPStan folds Kernel::VERSION to the installed version and flags the assertion as constant.
        $version = (new \ReflectionClassConstant(Kernel::class, 'VERSION'))->getValue();
        self::assertIsString($version);

        self::assertTrue(version_compare($version, '8.2.0', '>='), \sprintf('Symfony %s is installed, 8.2.0 or later is expected.', $version));
    }

    public function testTheInstalledFrameworkBundleIsSymfony82OrLater(): void
    {
        $version = InstalledVersions::getPrettyVersion('symfony/framework-bundle');

        self::assertTrue(null !== $version && version_compare(ltrim($version, 'v'), '8.2.0', '>='), \sprintf('symfony/framework-bundle %s is installed, 8.2.0 or later is expected.', $version ?? 'none'));
    }
}
