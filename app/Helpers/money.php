<?php

if(!function_exists('money_format')) {
    /**
     * Return money format.
     *
     * @param int|float|string $amount
     * @param string|null $currency
     *
     * @return string
     */
    function money_format(int|float|string $amount): string
    {
        return 'Rp. ' . number_format($amount, 0, ',', '.');
    }
}
