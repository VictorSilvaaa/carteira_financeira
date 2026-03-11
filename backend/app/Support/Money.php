<?php

namespace App\Support;

use InvalidArgumentException;

class Money
{
    public static function toCents(string|int|float $amount): int
    {
        $normalized = str_replace(',', '.', trim((string) $amount));

        if (!preg_match('/^\d+(\.\d{1,2})?$/', $normalized)) {
            throw new InvalidArgumentException('Valor monetário inválido.');
        }

        $parts = explode('.', $normalized);
        $whole = (int) $parts[0];
        $fraction = isset($parts[1]) ? str_pad($parts[1], 2, '0') : '00';

        return ($whole * 100) + (int) substr($fraction, 0, 2);
    }

    public static function toDecimal(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
