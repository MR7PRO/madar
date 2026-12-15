<?php

use App\Support\Money;

function money(int $amount): string
{
    return Money::show($amount);
}
