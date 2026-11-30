<?php

declare(strict_types=1);

// Slabs as [lower bound, rate]; figures come from the original site content (Tax Year 2026-27).
const NEW_SLABS = [[0, 0.0], [400000, 0.05], [800000, 0.1], [1200000, 0.15], [1600000, 0.2], [2000000, 0.25], [2400000, 0.3]];
const OLD_SLABS = [[0, 0.0], [250000, 0.05], [500000, 0.2], [1000000, 0.3]];
const CESS = 1.04;

function slab_tax(float $net, array $slabs): float
{
    $tax = 0.0;
    $count = count($slabs);
    for ($i = 0; $i < $count; $i++) {
        $from = $slabs[$i][0];
        $rate = $slabs[$i][1];
        $to = $i + 1 < $count ? $slabs[$i + 1][0] : INF;
        $tax += max(0.0, min($net, $to) - $from) * $rate;
    }
    return $tax;
}

function compute_tax(array $values): array
{
    $num = static fn ($v): float => max(0.0, is_numeric($v) ? (float) $v : 0.0);
    $income = $num($values['income'] ?? 0);
    $deductions = $num($values['deductions'] ?? 0);
    $hra = $num($values['hra'] ?? 0);

    $newNet = max(0.0, $income - 75000);
    $oldNet = max(0.0, $income - 50000 - $deductions - $hra);

    return [
        // Sec 87A rebate: zero tax up to 7L (new) / 5L (old) net income, as in the original content
        'newTax' => $newNet <= 700000 ? 0.0 : slab_tax($newNet, NEW_SLABS) * CESS,
        'oldTax' => $oldNet <= 500000 ? 0.0 : slab_tax($oldNet, OLD_SLABS) * CESS,
    ];
}

function inr(float $n): string
{
    return '₹' . amount_indian((int) round($n));
}

// en-IN digit grouping: 12,34,567 rather than 1,234,567
function amount_indian(int $n): string
{
    $digits = (string) abs($n);
    $len = strlen($digits);
    if ($len <= 3) {
        return ($n < 0 ? '-' : '') . $digits;
    }
    $last3 = substr($digits, -3);
    $rest = substr($digits, 0, $len - 3);
    $groups = [];
    while (strlen($rest) > 2) {
        $groups[] = substr($rest, -2);
        $rest = substr($rest, 0, -2);
    }
    if ($rest !== '') {
        $groups[] = $rest;
    }
    return ($n < 0 ? '-' : '') . implode(',', array_reverse($groups)) . ',' . $last3;
}
