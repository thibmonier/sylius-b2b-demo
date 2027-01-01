<?php

declare(strict_types=1);

namespace App\Demo\DataFixtures;

/** Numbers of the demo quotes, "Q-YYYY-NNN" (US-097). */
final class QuoteNumberSequence
{
    private int $last = 0;

    public function next(\DateTimeImmutable $createdAt): string
    {
        return sprintf('Q-%s-%03d', date('Y'), ++$this->last);
    }
}
