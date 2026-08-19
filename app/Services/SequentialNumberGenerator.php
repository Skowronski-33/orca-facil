<?php

namespace App\Services;

class SequentialNumberGenerator
{
    /**
     * Generate next sequential number based on prefix, year, and last number.
     *
     * @param string $prefix E.g. 'ORC' or 'NOT'
     * @param int $year E.g. 2026
     * @param string|null $lastNumber E.g. 'ORC-2026-0001' or null
     * @return string E.g. 'ORC-2026-0002'
     */
    public static function generate(string $prefix, int $year, ?string $lastNumber): string
    {
        $nextSequence = 1;
        
        if ($lastNumber) {
            $parts = explode('-', $lastNumber);
            // Ensure the last number starts with the prefix and belongs to the same year
            if (count($parts) === 3 && $parts[0] === $prefix && intval($parts[1]) === $year) {
                $nextSequence = intval($parts[2]) + 1;
            }
        }
        
        return $prefix . '-' . $year . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
