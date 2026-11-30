<?php

declare(strict_types=1);

$STEPS = $GLOBALS['content']['STEPS'];
$groups = [
    ['Once, to get started', 'fa-flag', array_slice($STEPS, 0, 2)],
    ['Then every month', 'fa-rotate', array_slice($STEPS, 2)],
];
?>
<div class="relative grid gap-5 lg:grid-cols-2">
  <?php foreach ($groups as $g => [$name, $icon, $steps]): ?>
    <div class="flex flex-col rounded-[2rem] p-5 sm:p-6 <?= $g ? 'text-white' : 'border-2 border-navy-100 bg-navy-50' ?>"
      <?= $g ? 'style="background: radial-gradient(80% 120% at 100% 0%, rgb(34 197 94 / 0.3), transparent 60%), linear-gradient(140deg, var(--color-navy-900), var(--color-navy-800))"' : '' ?>>
      <p class="font-display mb-4 flex items-center gap-2.5 text-lg font-bold <?= $g ? 'text-green-400' : 'text-navy-600' ?>">
        <i class="fa-solid <?= h($icon) ?> <?= $g ? 'animate-[spin_8s_linear_infinite] motion-reduce:animate-none' : '' ?>" aria-hidden="true"></i><?= h($name) ?>
      </p>
      <ol start="<?= $g * 2 + 1 ?>" class="grid flex-1 gap-3 sm:grid-cols-2">
        <?php foreach ($steps as $i => $s): ?>
          <li class="rounded-2xl p-5 <?= $g ? 'bg-white/10' : 'bg-white shadow-[0_4px_0_var(--color-navy-100)]' ?>">
            <span class="font-display grid h-11 w-11 place-items-center rounded-full bg-green-400 text-lg font-extrabold text-navy-950 shadow-[0_4px_0_var(--color-green-700)]"><?= $g * 2 + $i + 1 ?></span>
            <h3 class="mt-4 text-lg leading-snug font-extrabold"><?= h($s['title']) ?></h3>
            <p class="mt-1.5 text-sm leading-relaxed <?= $g ? 'text-navy-200' : 'text-navy-600' ?>"><?= h($s['text']) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  <?php endforeach; ?>
  <span aria-hidden="true" class="absolute top-1/2 left-1/2 grid h-11 w-11 -translate-1/2 place-items-center rounded-full border-4 border-white bg-green-400 text-navy-950 max-lg:hidden"><i class="fa-solid fa-arrow-right"></i></span>
</div>
