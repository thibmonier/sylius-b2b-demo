<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-335: the Docker images the demo really declares.
 */
interface DockerImagesSource
{
    /**
     * @return list<DockerImage>|null null when a file could not be read: the report says so instead of claiming the images are up to date
     */
    public function images(): ?array;
}
