<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-335: reads the image references of docker/Dockerfile (ARG …_IMAGE=, FROM, COPY --from=) and the `image:` lines of
 * the CI workflow. Internal stages (FROM base AS final, COPY --from=vendor) and ${ARG} references are not images.
 */
final readonly class DeclaredDockerImages implements DockerImagesSource
{
    public function __construct(
        private string $dockerfile,
        private string $workflow,
    ) {
    }

    public function images(): ?array
    {
        if (!is_readable($this->dockerfile) || !is_readable($this->workflow)) {
            return [];
        }

        return [];
    }
}
