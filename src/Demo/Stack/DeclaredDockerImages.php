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
            return null;
        }

        $references = [
            ...$this->dockerfileReferences((string) file_get_contents($this->dockerfile)),
            ...$this->workflowReferences((string) file_get_contents($this->workflow)),
        ];

        return array_map(DockerImage::fromReference(...), $references);
    }

    /** @return list<string> */
    private function dockerfileReferences(string $content): array
    {
        $stages = [];
        $references = [];
        foreach (preg_split('/\R/', $content) ?: [] as $line) {
            $reference = $this->lineReference($line);
            if (null !== $reference && !$this->isStage($reference, $stages)) {
                $references[] = $reference;
            }
            if (1 === preg_match('/^\s*FROM\s.*\sAS\s+(\S+)/i', $line, $stage)) {
                $stages[] = strtolower($stage[1]);
            }
        }

        return $references;
    }

    private function lineReference(string $line): ?string
    {
        foreach (['/^\s*ARG\s+\w+_IMAGE=(\S+)/i', '/^\s*FROM\s+(?:--platform=\S+\s+)?(\S+)/i', '/^\s*COPY\s.*--from=(\S+)/i'] as $pattern) {
            if (1 === preg_match($pattern, $line, $match)) {
                return $match[1];
            }
        }

        return null;
    }

    /** @param list<string> $stages */
    private function isStage(string $reference, array $stages): bool
    {
        return str_contains($reference, '$') || ctype_digit($reference) || \in_array(strtolower($reference), $stages, true);
    }

    /** @return list<string> a mapping key named `image:` with nothing after it on the line is not a reference */
    private function workflowReferences(string $content): array
    {
        preg_match_all('/^[ \t]*image:[ \t]*["\']?([^\s"\'#]+)/m', $content, $matches);

        return $matches[1];
    }
}
