<?php

namespace Tests\Unit;

use App\Support\Money;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_integer_minor_units_round_trip(): void
    {
        foreach (['0.01' => 1, '11.9' => 1190, '180.00' => 18000, '001.40' => 140] as $input => $amount) {
            $this->assertSame($amount, Money::parse($input));
            $this->assertSame($amount, Money::parse(Money::show($amount)));
        }
        $this->assertSame('1,345.50', Money::show(134550));
    }

    public function test_excess_precision_is_not_rounded(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Money::parse('1.009');
    }
}
