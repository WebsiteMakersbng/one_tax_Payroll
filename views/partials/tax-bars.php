<?php

declare(strict_types=1);

$max = max($newTax, $oldTax, 1.0);
$bars = [
    ['New Tax Regime', $newTax, 'bg-green-500'],
    ['Old Tax Regime', $oldTax, 'bg-navy-700'],
];
?>
<div class="space-y-4" data-tax-bars>
  <?php foreach ($bars as [$label, $tax, $color]): ?>
    <div>
      <div class="flex items-baseline justify-between font-bold">
        <span class="text-sm text-navy-600"><?= h($label) ?></span>
        <span class="font-display text-xl font-extrabold tabular-nums" data-bar-value><?= h(inr($tax)) ?></span>
      </div>
      <div class="mt-1 h-5 overflow-hidden rounded-full bg-navy-100">
        <div data-bar class="h-full rounded-full <?= $color ?>" style="width: 0%; --pct: <?= round(($tax / $max) * 100, 2) ?>%"></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
