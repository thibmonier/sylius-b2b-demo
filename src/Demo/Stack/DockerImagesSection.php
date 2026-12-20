<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-335: the "Images Docker" section of the weekly watch. An image is late when an open Dependabot pull request bumps it:
 * Dependabot already follows docker/ every week, so no registry is called here.
 */
final class DockerImagesSection
{
    /**
     * @param list<DockerImage>|null                        $images
     * @param array<int, array{number: int, title: string}> $pullRequests
     * @param list<string>                                  $ignored
     */
    public function render(?array $images, array $pullRequests, array $ignored): string
    {
        $ignoredText = [] === $ignored ? "Aucune exclusion\n" : implode("\n", $ignored) . "\n";

        return "## 🐳 Images Docker\n\n"
            . (null === $images ? $this->unreadable() : $this->declared($images, $pullRequests))
            . "\n### Images volontairement ignorées\n" . $ignoredText;
    }

    private function unreadable(): string
    {
        return "Images non relevées : `docker/Dockerfile` ou `.github/workflows/ci.yaml` introuvable ou illisible.\n";
    }

    /**
     * @param list<DockerImage>                             $images
     * @param array<int, array{number: int, title: string}> $pullRequests
     */
    private function declared(array $images, array $pullRequests): string
    {
        $late = [];
        $upToDate = [];
        foreach ($images as $image) {
            $number = $this->bumpingPullRequest($image, $pullRequests);
            if (null === $number) {
                $upToDate[] = sprintf('- %s : %s', $image->name, $image->tag);
            } else {
                $late[] = sprintf('- [ ] %s : %s (PR Dependabot #%d)', $image->name, $image->tag, $number);
            }
        }

        return "Images lues dans `docker/Dockerfile` et `.github/workflows/ci.yaml`.\n\n"
            . "### Images en retard\n" . $this->lines($late, 'Aucune PR Dependabot ouverte sur une image')
            . "\n### Images à jour selon Dependabot\n" . $this->lines($upToDate, 'Aucune')
            . "\n### Images non figées\n" . $this->lines($this->unpinned($images), 'Aucune : toutes portent une empreinte `@sha256`');
    }

    /** @param array<int, array{number: int, title: string}> $pullRequests */
    private function bumpingPullRequest(DockerImage $image, array $pullRequests): ?int
    {
        foreach ($pullRequests as $pullRequest) {
            if (1 === preg_match('/\bBump ' . preg_quote($image->name, '/') . ' from /i', $pullRequest['title'])) {
                return $pullRequest['number'];
            }
        }

        return null;
    }

    /**
     * @param list<DockerImage> $images
     *
     * @return list<string>
     */
    private function unpinned(array $images): array
    {
        $lines = [];
        foreach ($images as $image) {
            if (!$image->pinned) {
                $lines[] = sprintf('- %s : %s, sans empreinte `@sha256` (non figée)', $image->name, $image->tag);
            }
        }

        return $lines;
    }

    /** @param list<string> $lines */
    private function lines(array $lines, string $none): string
    {
        return ([] === $lines ? $none : implode("\n", $lines)) . "\n";
    }
}
