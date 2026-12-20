<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-335: the "Images Docker" section of the weekly watch. An image is late when an open Dependabot pull request bumps it.
 */
final class DockerImagesSection
{
    /**
     * @param list<DockerImage>|null                   $images
     * @param array<int, array{number: int, title: string}> $pullRequests
     * @param list<string>                             $ignored
     */
    public function render(?array $images, array $pullRequests, array $ignored): string
    {
        $ignoredText = [] === $ignored ? "Aucune exclusion\n" : implode("\n", $ignored) . "\n";

        return "## 🐳 Images Docker\n\n### Images volontairement ignorées\n" . $ignoredText;
    }
}
