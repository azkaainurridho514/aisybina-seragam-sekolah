<?php

namespace App\Support;

class Currency
{
    public static function rupiah(int|float|string|null $amount, bool $prefix = true, int $decimals = 0): string
    {
        $number = number_format((float) $amount, $decimals, ',', '.');

        return $prefix ? 'Rp ' . $number : $number;
    }
}