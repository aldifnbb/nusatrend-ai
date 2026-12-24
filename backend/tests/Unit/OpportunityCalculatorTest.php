<?php

namespace Tests\Unit;

use App\Services\AI\OpportunityCalculator;
use PHPUnit\Framework\TestCase;

class OpportunityCalculatorTest extends TestCase
{
    public function test_score_accounts_for_popularity_and_fit(): void
    {
        $calculator = new OpportunityCalculator;
        $this->assertSame(0, $calculator->score(0, 0));
        $this->assertSame(100, $calculator->score(100, 100));
        $this->assertSame(60, $calculator->score(100, 0));
        $this->assertSame(40, $calculator->score(0, 100));
        $this->assertSame(85, $calculator->score(79, 95));
    }
}
