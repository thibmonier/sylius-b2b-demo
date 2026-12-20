<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\DeclaredDockerImages;
use App\Demo\Stack\DockerImage;
use PHPUnit\Framework\TestCase;

/**
 * US-335: the images of the weekly watch are read from the files, no longer written in the code.
 */
final class DeclaredDockerImagesTest extends TestCase
{
    public function testTheImagesAreReadFromTheDockerfileAndTheWorkflow(): void
    {
        self::assertEquals([
            new DockerImage('dunglas/frankenphp', '1-php8.6-bookworm', true),
            new DockerImage('composer', '2.10.3', true),
            new DockerImage('node', '24-bookworm-slim', true),
            new DockerImage('mysql', '8.4.13', true),
        ], (new DeclaredDockerImages($this->fixture('Dockerfile-sample'), $this->fixture('ci-workflow-sample.yaml')))->images());
    }

    public function testAnInternalStageIsNotAnImage(): void
    {
        $names = array_map(
            static fn (DockerImage $image): string => $image->name,
            (array) (new DeclaredDockerImages($this->fixture('Dockerfile-sample'), $this->fixture('ci-workflow-sample.yaml')))->images(),
        );

        self::assertContains('node', $names);
        self::assertSame([], array_intersect($names, ['base', 'vendor', 'autoload', 'assets', '${PHP_IMAGE}']));
    }

    public function testAnImageWithoutDigestIsNotPinned(): void
    {
        $dockerfile = sys_get_temp_dir() . '/Dockerfile-' . bin2hex(random_bytes(4));
        file_put_contents($dockerfile, "FROM node:24-bookworm-slim AS assets\n");

        try {
            $images = (new DeclaredDockerImages($dockerfile, $this->fixture('ci-workflow-sample.yaml')))->images();
        } finally {
            unlink($dockerfile);
        }

        self::assertEquals(new DockerImage('node', '24-bookworm-slim', false), ((array) $images)[0] ?? null);
    }

    public function testAMissingDockerfileIsNotReadAsNoImage(): void
    {
        self::assertNull((new DeclaredDockerImages('/nonexistent/Dockerfile', $this->fixture('ci-workflow-sample.yaml')))->images());
    }

    private function fixture(string $name): string
    {
        return \dirname(__DIR__, 2) . '/Fixtures/Stack/' . $name;
    }
}
