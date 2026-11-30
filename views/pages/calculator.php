<?php

declare(strict_types=1);

$wrap = 'mx-auto max-w-6xl px-4';
$values = [
    'income' => 1200000,
    'deductions' => 200000,
    'hra' => 100000,
];
$tax = compute_tax($values);
$diff = (int) round($tax['oldTax']) - (int) round($tax['newTax']);
$fields = [
    ['income', 'Gross Annual Salary / Income CTC (₹)'],
    ['deductions', 'Chapter VI-A Deductions (80C, 80D - Old Regime)'],
    ['hra', 'HRA &amp; LTA Exemptions (Old Regime)'],
];
?>
<div class="<?= $wrap ?> py-8">
  <nav class="mb-5 flex flex-wrap items-center gap-2 text-sm font-bold text-navy-500" aria-label="Breadcrumb">
    <a href="<?= url('/') ?>" class="hover:text-green-600">Home</a>
    <i class="fa-solid fa-chevron-right text-[10px]" aria-hidden="true"></i>
    <span class="text-navy-900">Tax Calculator</span>
  </nav>

  <span class="text-sm font-bold text-green-600">Tax Year 2026-27 (AY 2027-28) Calculator</span>
  <h1 class="mt-1 text-3xl leading-tight font-black sm:text-4xl">Sec 115BAC New Regime vs Old Tax Regime</h1>
  <p class="mt-2 max-w-3xl text-navy-600">Compare tax outflows incorporating the ₹75,000 Standard Deduction and ₹7 Lakh Zero-Tax Rebate under Sec 87A for Tax Year 2026-27.</p>

  <div class="mt-6 grid gap-6 lg:grid-cols-2" data-calculator>
    <div class="card space-y-4 p-6">
      <h2 class="text-lg font-black">Financial Income Inputs</h2>
      <?php foreach ($fields as [$name, $label]): ?>
        <label class="block">
          <span class="label"><?= $label ?></span>
          <input type="number" min="0" inputmode="numeric" name="<?= h($name) ?>" value="<?= h((string) $values[$name]) ?>" class="field font-mono" data-calc-input />
        </label>
      <?php endforeach; ?>
    </div>

    <div class="card flex flex-col gap-4 p-6">
      <h2 class="text-lg font-black">Tax Year 2026-27 Outflow Comparison</h2>
      <div data-tax-bars>
        <?php foreach ([['New Tax Regime', $tax['newTax'], 'bg-green-500'], ['Old Tax Regime', $tax['oldTax'], 'bg-navy-700']] as [$label, $amount, $color]): ?>
          <?php $max = max($tax['newTax'], $tax['oldTax'], 1.0); ?>
          <div class="mb-4">
            <div class="flex items-baseline justify-between font-bold">
              <span class="text-sm text-navy-600"><?= h($label) ?></span>
              <span class="font-display text-xl font-extrabold tabular-nums" data-bar-value="<?= h($label) ?>"><?= h(inr($amount)) ?></span>
            </div>
            <div class="mt-1 h-5 overflow-hidden rounded-full bg-navy-100">
              <div data-bar="<?= h($label) ?>" class="h-full rounded-full transition-[width] duration-500 ease-out <?= $color ?>" style="width: <?= round(($amount / $max) * 100, 2) ?>%"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <p class="rounded-2xl border-2 border-green-200 bg-green-50 p-4 text-sm font-semibold" aria-live="polite" data-calc-verdict>
        <?php if ($diff > 0): ?>
          <strong class="text-green-700">New Regime saves <?= h(inr((float) $diff)) ?>!</strong> Ideal choice for Tax Year 2026-27 without investment proofs.
        <?php elseif ($diff < 0): ?>
          <strong class="text-navy-700">Old Regime saves <?= h(inr((float) -$diff)) ?>!</strong> Submitting 80C &amp; HRA proof reduces tax outflow.
        <?php else: ?>
          Both tax regimes result in identical tax liability for Tax Year 2026-27.
        <?php endif; ?>
      </p>
      <p class="text-xs text-navy-500">Indicative estimate including 4% cess; surcharge and marginal relief are not applied.</p>
      <button class="btn btn-green mt-auto" type="button" data-modal-open="consult">Get Corporate Tax Declaration Audit</button>
    </div>
  </div>
</div>
