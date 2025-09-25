<?php

if (!function_exists('money')) {
    /**
     * Format a number as currency
     *
     * @param float|int|string $amount
     * @return string
     */
    function money($amount): string
    {
        return 'Rp ' . number_format((float)$amount, 0, ',', '.');
    }
}