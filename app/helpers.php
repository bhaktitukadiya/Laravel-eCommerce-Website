<?php

use App\Models\SiteSetting;

if (!function_exists('currency_symbol')) {
    /**
     * Get the dynamic site currency symbol from SiteSetting.
     */
    function currency_symbol(): string
    {
        return SiteSetting::get('currency_symbol', '$');
    }
}

if (!function_exists('format_currency')) {
    /**
     * Format a numeric amount with the dynamic site currency symbol.
     */
    function format_currency($amount, int $decimals = 2): string
    {
        return currency_symbol() . number_format((float)$amount, $decimals);
    }
}
