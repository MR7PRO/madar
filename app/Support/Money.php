<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public static function parse(string $value): int
    {
        if (! preg_match('/\A[0-9]{1,7}(?:\.[0-9]{1,2})?\z/', $value)) {
            throw new InvalidArgumentException('Invalid decimal amount');
        }
        [$whole,$fraction] = array_pad(explode('.', $value), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function show(int $amount): string
    {
        return number_format(intdiv($amount, 100)).($amount % 100 ? '.'.sprintf('%02d', $amount % 100) : '');
    }
}
