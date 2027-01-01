<?php

declare(strict_types=1);

namespace App\Tests\Unit\Demo\DataFixtures;

use App\Demo\DataFixtures\QuoteNumberSequence;
use PHPUnit\Framework\TestCase;

final class QuoteNumberSequenceTest extends TestCase
{
    public function testQuotesOfTheSameYearFollowEachOther(): void
    {
        $sequence = new QuoteNumberSequence();

        self::assertSame('Q-2026-001', $sequence->next(new \DateTimeImmutable('2026-10-06')));
        self::assertSame('Q-2026-002', $sequence->next(new \DateTimeImmutable('2026-10-15')));
    }

    public function testANumberCarriesTheYearOfItsQuoteAndEachYearStartsAtOne(): void
    {
        $sequence = new QuoteNumberSequence();

        self::assertSame('Q-2026-001', $sequence->next(new \DateTimeImmutable('2026-12-24')));
        self::assertSame('Q-2027-001', $sequence->next(new \DateTimeImmutable('2027-01-02')));
        self::assertSame('Q-2026-002', $sequence->next(new \DateTimeImmutable('2026-12-31')));
    }
}
