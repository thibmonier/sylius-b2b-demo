<?php

declare(strict_types=1);

namespace App\Demo\Check;

/**
 * US-097: data control of the demo quotes. A number "Q-YYYY-NNN" must carry the year of its date (the audit found
 * Q-2024-001 dated 2026) and must be unique. Early January, a quote dated a few days back keeps the previous year
 * (decision of 2027-01-01).
 */
final class QuoteNumberingCheck
{
    private const PATTERN = '/^Q-(\d{4})-(\d{3})$/';

    /**
     * @param iterable<array{number: string, createdAt: \DateTimeInterface}> $quotes
     *
     * @return list<string> one message per violation, empty when the numbering is coherent
     */
    public function violations(iterable $quotes): array
    {
        $violations = [];
        $seen = [];
        foreach ($quotes as $quote) {
            $number = $quote['number'];
            if (isset($seen[$number])) {
                $violations[] = sprintf('Quote number %s is used twice.', $number);
            }
            $seen[$number] = true;

            $violation = $this->violation($number, $quote['createdAt']);
            if (null !== $violation) {
                $violations[] = $violation;
            }
        }

        return $violations;
    }

    private function violation(string $number, \DateTimeInterface $createdAt): ?string
    {
        if (1 !== preg_match(self::PATTERN, $number, $matches)) {
            return sprintf('Quote number %s does not follow "Q-YYYY-NNN".', $number);
        }
        if ($matches[1] !== $createdAt->format('Y')) {
            return sprintf('Quote %s is dated %s: the year of the number differs from the year of the date.', $number, $createdAt->format('Y-m-d'));
        }

        return null;
    }
}
