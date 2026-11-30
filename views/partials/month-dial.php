<?php

declare(strict_types=1);

$dayLabel = static fn (?string $day): string => $day === null ? '<i class="fa-solid fa-flag-checkered" aria-hidden="true"></i>' : h($day);
?>
<div class="relative mx-auto aspect-square w-full max-w-[26rem]" data-month-dial data-month="<?= h(json_encode($MONTH, JSON_THROW_ON_ERROR)) ?>" data-days="<?= h(json_encode($DAYS, JSON_THROW_ON_ERROR)) ?>">
  <ol class="sr-only" aria-label="Statutory due dates in a month">
    <?php foreach ($MONTH as $x): ?>
      <li><?= $x['day'] ? h($x['day']) . 'th: ' : '' ?><?= h($x['title']) ?>. <?= h($x['note']) ?></li>
    <?php endforeach; ?>
  </ol>

  <div aria-hidden="true" class="absolute inset-0">
    <div class="absolute inset-0 rounded-full" style="background: radial-gradient(circle, rgb(7 18 48 / 0.85) 30%, rgb(34 197 94 / 0.12) 55%, transparent 70%)"></div>

    <div class="absolute inset-[1%] animate-[spin_90s_linear_infinite] rounded-full border border-dashed border-white/20 motion-reduce:animate-none">
      <span class="absolute -top-1 left-1/2 h-2 w-2 -translate-x-1/2 rounded-full bg-green-400 shadow-[0_0_10px_2px_var(--color-green-400)]"></span>
    </div>

    <svg viewBox="0 0 100 100" fill="none" class="absolute inset-0 h-full w-full overflow-visible">
      <defs>
        <linearGradient id="dial-arc" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="100" y2="100">
          <stop offset="0" stop-color="var(--color-green-300)" />
          <stop offset="1" stop-color="var(--color-green-600)" />
        </linearGradient>
      </defs>
      <g transform="rotate(-90 50 50)">
        <circle cx="50" cy="50" r="39" stroke-width="4.5" class="stroke-navy-800/80" />
        <circle data-dial-arc cx="50" cy="50" r="39" stroke-width="4.5" stroke-linecap="round" stroke="url(#dial-arc)" style="filter: drop-shadow(0 0 1.5px var(--color-green-400))" />
      </g>
    </svg>

    <div class="absolute inset-[23%] rounded-full border border-white/15 bg-linear-to-b from-navy-800/80 to-navy-950/90 shadow-[inset_0_2px_0_rgb(255_255_255/0.08),0_20px_40px_rgb(0_0_0/0.35)] backdrop-blur-md"></div>

    <?php foreach ($MONTH as $i => $x): ?>
      <?php $a = ($DAYS[$i] / 30) * 2 * M_PI; ?>
      <span data-dial-marker="<?= $i ?>" style="left: <?= 50 + 39 * sin($a) ?>%; top: <?= 50 - 39 * cos($a) ?>%; transform: translate(-50%, -50%)"
        class="font-display absolute grid h-11 w-11 place-items-center rounded-full font-extrabold transition-colors delay-700 duration-300 bg-navy-700 text-navy-200 shadow-[0_4px_0_var(--color-navy-950)]">
        <span class="col-start-1 row-start-1 transition-opacity delay-700" data-marker-day><?= $dayLabel($x['day']) ?></span>
        <i class="fa-solid fa-check col-start-1 row-start-1 opacity-0 transition-opacity delay-700" aria-hidden="true" data-marker-tick></i>
      </span>
    <?php endforeach; ?>

    <div data-dial-rotor class="absolute inset-0">
      <span data-dial-coin style="transform: translate(-50%, -50%)" class="font-display absolute top-[18.5%] left-1/2 grid h-7 w-7 place-items-center rounded-full bg-white text-sm font-extrabold text-green-600 shadow-[0_0_14px_2px_rgb(74_222_128/0.6)]">₹</span>
    </div>

    <div class="absolute inset-0 grid place-items-center text-center">
      <div data-dial-center class="w-[44%]">
        <span class="font-display block text-4xl leading-none font-extrabold text-green-400 sm:text-5xl" data-center-day>1<sup class="text-lg">st</sup></span>
        <span class="font-display mt-2 block leading-tight font-bold text-white sm:text-lg" data-center-title>The month begins</span>
        <span class="mt-1 block text-xs text-navy-200 sm:text-sm" data-center-note>Four due dates ahead</span>
        <span class="pop-badge mt-3 hidden rounded-lg border-2 border-green-400 px-2 py-0.5 text-xs font-extrabold tracking-widest text-green-400 uppercase" data-center-badge>On time</span>
      </div>
    </div>
  </div>
</div>
