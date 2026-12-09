<?php

if (! function_exists('rupiah')) {
    /** 89000 → "Rp 89.000" */
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
