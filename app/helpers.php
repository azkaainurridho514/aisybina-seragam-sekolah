<?php

use App\Support\Currency;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $amount, bool $prefix = true, int $decimals = 0): string
    {
        return Currency::rupiah($amount, $prefix, $decimals);
    }
}