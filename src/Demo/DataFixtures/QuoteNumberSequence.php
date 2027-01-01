<?php

declare(strict_types=1);

namespace App\Demo\DataFixtures;

/** Numbers of the demo quotes, "Q-YYYY-NNN": the year of the quote's date, a sequence per year (US-097). */
final class QuoteNumberSequence
{
    /** @var array<int, int> last sequence by year */
    private array $last = [];

    public function next(\DateTimeImmutable $createdAt): string
    {
        $year = (int) $createdAt->format('Y');
        $this->last[$year] = ($this->last[$year] ?? 0) + 1;

        return sprintf('Q-%d-%03d', $year, $this->last[$year]);
    }
}
