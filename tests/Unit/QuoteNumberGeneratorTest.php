<?php

use App\Services\SequentialNumberGenerator;

test('it generates first quote number for a year when last quote is null', function () {
    $result = SequentialNumberGenerator::generate('ORC', 2026, null);
    expect($result)->toBe('ORC-2026-0001');
});

test('it increments the sequence number for the same year', function () {
    $result = SequentialNumberGenerator::generate('ORC', 2026, 'ORC-2026-0001');
    expect($result)->toBe('ORC-2026-0002');
});

test('it resets sequence number to 0001 if the year changes', function () {
    $result = SequentialNumberGenerator::generate('ORC', 2026, 'ORC-2025-0042');
    expect($result)->toBe('ORC-2026-0001');
});

test('it handles invoice prefix NOT correctly', function () {
    $result = SequentialNumberGenerator::generate('NOT', 2026, 'NOT-2026-0005');
    expect($result)->toBe('NOT-2026-0006');
});
