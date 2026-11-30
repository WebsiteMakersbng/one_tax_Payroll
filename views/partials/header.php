<?php

declare(strict_types=1);
?>
<header class="sticky top-0 z-40 bg-navy-900">
  <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3">
    <a href="<?= url('/') ?>" class="group flex items-center gap-2.5">
      <span class="grid h-11 w-11 shrink-0 place-items-center transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-12">
        <img src="<?= asset('logo.png') ?>" alt="" width="88" height="88" class="h-full w-full object-contain" />
      </span>
      <span>
        <span class="font-display block text-2xl leading-none font-extrabold tracking-tight text-white">
          One<span class="text-green-400">Tax</span>Payroll
        </span>
        <span class="mt-1 block text-[11px] font-bold text-green-400">Your Business. Our Compliance</span>
      </span>
    </a>

    <nav class="hidden items-center lg:flex">
      <?php foreach (NAV as [$href, $label]): ?>
        <a href="<?= url($href) ?>" class="rounded-xl px-3 py-2 font-bold transition hover:bg-navy-800 hover:text-white <?= is_active($href) ? 'text-green-400' : 'text-navy-200' ?>"><?= h($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="flex items-center gap-2">
      <button class="btn btn-green max-sm:hidden" type="button" data-modal-open="quote">Get a quote</button>
      <button class="grid h-11 w-11 cursor-pointer place-items-center rounded-xl border-2 border-navy-700 text-lg text-white lg:hidden" type="button" aria-label="Menu" aria-expanded="false" aria-controls="mobile-nav" id="nav-toggle">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </div>

  <nav id="mobile-nav" class="hidden border-t-2 border-navy-800 lg:hidden" aria-label="Mobile">
    <div class="flex flex-col gap-1 px-4 py-3">
      <?php foreach (NAV as [$href, $label]): ?>
        <a href="<?= url($href) ?>" class="rounded-xl px-3 py-2 font-bold transition hover:bg-navy-800 hover:text-white <?= is_active($href) ? 'text-green-400' : 'text-navy-200' ?>"><?= h($label) ?></a>
      <?php endforeach; ?>
      <button class="btn btn-green mt-2 mb-1" type="button" data-modal-open="quote">Get a quote</button>
    </div>
  </nav>
</header>
