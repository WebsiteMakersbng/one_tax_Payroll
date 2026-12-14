<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
$heading = 'mb-3 font-display text-lg font-bold text-white';
$hover = 'transition hover:text-green-400';
?>
<footer class="bg-navy-950 text-navy-200">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-[1.3fr_2fr_1fr_1fr]">
    <div>
      <a href="<?= url('/') ?>" class="block w-fit max-w-full">
        <img src="<?= asset('onetaxpayroll-logo.png') ?>" alt="OneTaxPayroll. Your Business. Our Compliance." width="1600" height="367" class="h-auto w-48 max-w-full" />
      </a>
      <p class="mt-4 max-w-xs text-sm leading-relaxed">Payroll, invoicing and Income Tax Act 2025 compliance for Tax Year 2026-27.</p>
    </div>

    <div>
      <h3 class="<?= $heading ?>">Services</h3>
      <ul class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
        <?php foreach ($appServices as $s): ?>
          <li><a href="<?= url('/services/' . $s['id']) ?>" class="<?= $hover ?>"><?= h(short_title($s['title'])) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h3 class="<?= $heading ?>">Company</h3>
      <ul class="space-y-2 text-sm">
        <?php foreach (array_slice(NAV, 1) as [$href, $label]): ?>
          <li><a href="<?= url($href) ?>" class="<?= $hover ?>"><?= h($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h3 class="<?= $heading ?>">Contact</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="<?= h(TEL) ?>" class="<?= $hover ?>"><?= h(PHONE) ?></a></li>
        <li><a href="mailto:<?= h(EMAIL) ?>" class="break-all <?= $hover ?>"><?= h(EMAIL) ?></a></li>
      </ul>
    </div>
  </div>
  <p class="border-t border-navy-800 px-4 py-4 text-center text-xs text-navy-300">© <?= date('Y') ?> OneTaxPayroll. Your Business. Our Compliance.</p>
</footer>
