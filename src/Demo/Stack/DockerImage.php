<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-335: an image the demo declares (Dockerfile, CI services), as written in the file.
 */
final readonly class DockerImage
{
    public function __construct(
        public string $name,
        public string $tag,
        public bool $pinned,
    ) {
    }

    /** "registry/name:tag@sha256:…": the tag follows the last colon after the last slash, the digest follows "@". */
    public static function fromReference(string $reference): self
    {
        [$nameAndTag, $digest] = array_pad(explode('@', $reference, 2), 2, '');
        $colon = strrpos($nameAndTag, ':');
        $slash = strrpos($nameAndTag, '/');
        if (false === $colon || (false !== $slash && $colon < $slash)) {
            return new self($nameAndTag, 'latest', str_starts_with($digest, 'sha256:'));
        }

        return new self(substr($nameAndTag, 0, $colon), substr($nameAndTag, $colon + 1), str_starts_with($digest, 'sha256:'));
    }
}
