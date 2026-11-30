<?php

declare(strict_types=1);

$tdsMasterChart2027 = $GLOBALS['tdsMasterChart2027'];
$wrap = 'mx-auto max-w-6xl px-4';
?>
<div class="<?= $wrap ?> py-8">
  <nav class="mb-5 flex flex-wrap items-center gap-2 text-sm font-bold text-navy-500" aria-label="Breadcrumb">
    <a href="<?= url('/') ?>" class="hover:text-green-600">Home</a>
    <i class="fa-solid fa-chevron-right text-[10px]" aria-hidden="true"></i>
    <span class="text-navy-900">TDS &amp; TCS Rate Chart</span>
  </nav>

  <span class="text-sm font-bold text-green-600">IT Act 2025 Master Compliance Chart</span>
  <h1 class="mt-1 text-3xl leading-tight font-black sm:text-4xl">TDS &amp; TCS Rate Search (Tax Year 2026-27)</h1>
  <p class="mt-2 text-navy-600">Filter by Return Codes (1001-1092), Old Sections, or New IT Act 2025 Sections (Sec 392, 393, 394, 397).</p>

  <div class="mt-5 flex flex-wrap items-center gap-3" data-live-filter>
    <label class="relative w-full max-w-md">
      <span class="sr-only">Search the rate chart</span>
      <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-4 -translate-y-1/2 text-navy-300" aria-hidden="true"></i>
      <input type="search" placeholder="Search code (1027), old sec (194C) or new sec (393)..." class="field pl-11" autocomplete="off" data-filter-input />
    </label>
    <span class="chip" aria-live="polite"><span data-row-count><?= count($tdsMasterChart2027) ?></span> of <?= count($tdsMasterChart2027) ?> entries</span>
  </div>

  <div class="card mt-6 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="bg-navy-900 text-xs tracking-wider text-white uppercase">
          <tr>
            <?php foreach (['Return Code', 'Old Sec', 'Nature of Payment', 'New Section (IT Act 2025)', 'Rate', 'Threshold (₹)'] as $heading): ?>
              <th class="p-3.5" scope="col"><?= h($heading) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="font-semibold" data-rows>
          <?php foreach ($tdsMasterChart2027 as $t): ?>
            <tr class="border-t-2 border-navy-100 transition-colors hover:bg-green-50" data-search="<?= h(strtolower($t['code'] . ' ' . $t['oldSec'] . ' ' . $t['newSec'] . ' ' . $t['nature'])) ?>">
              <td class="p-3.5 font-mono font-bold text-green-700"><?= h($t['code']) ?></td>
              <td class="p-3.5 font-mono text-navy-500"><?= h($t['oldSec']) ?></td>
              <td class="p-3.5"><?= h($t['nature']) ?></td>
              <td class="p-3.5 font-mono text-navy-700"><?= h($t['newSec']) ?></td>
              <td class="p-3.5 font-black whitespace-nowrap"><?= h($t['rate']) ?></td>
              <td class="p-3.5 text-navy-600"><?= h($t['threshold']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr data-empty class="hidden"><td colspan="6" class="p-8 text-center text-navy-500">No matching return code, section or nature of payment found.</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
