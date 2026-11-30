<?php

declare(strict_types=1);

// Mirrors the original src/tax.test.js: same inputs, same expected numbers.
require __DIR__ . '/../src/tax.php';

$failures = 0;
$checks = 0;

function check(string $label, array $actual, array $expected): void
{
    global $failures, $checks;
    $checks++;
    if ($actual === $expected) {
        echo "  ok   {$label}\n";
        return;
    }
    $failures++;
    echo "  FAIL {$label}\n";
    echo "       expected: " . json_encode($expected) . "\n";
    echo "       actual:   " . json_encode($actual) . "\n";
}

$round = static fn (array $tax): array => [(int) round($tax['newTax']), (int) round($tax['oldTax'])];

echo "tax\n";

check(
    'default inputs match the original calculator',
    $round(compute_tax(['income' => 1200000, 'deductions' => 200000, 'hra' => 100000])),
    [54600, 85800],
);

check(
    'rebate zeroes tax at the threshold, top slab applies above 24L',
    $round(compute_tax(['income' => 775000, 'deductions' => 0, 'hra' => 0])),
    [0, 59800],
);

check(
    'new regime at 30L equals 4,75,800',
    [$round(compute_tax(['income' => 3000000, 'deductions' => 0, 'hra' => 0]))[0]],
    [475800],
);

check(
    'empty or negative input is treated as zero',
    $round(compute_tax(['income' => '', 'deductions' => -5, 'hra' => 'x'])),
    [0, 0],
);

check(
    'indian digit grouping',
    [inr(1200000.0), inr(54600.0), inr(0.0), inr(999.0), inr(100000.0)],
    ['₹12,00,000', '₹54,600', '₹0', '₹999', '₹1,00,000'],
);

echo "\n{$checks} checks, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
