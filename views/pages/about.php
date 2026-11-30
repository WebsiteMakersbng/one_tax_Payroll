<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
extract($GLOBALS['content']);
$wrap = 'mx-auto max-w-6xl px-4';

$categories = [];
foreach ($appServices as $s) {
    if (!in_array($s['category'], $categories, true)) {
        $categories[] = $s['category'];
    }
}
$files = $appServices;
usort($files, static fn ($a, $b) => array_search($a['category'], $categories, true) - array_search($b['category'], $categories, true));
?>
<section class="relative overflow-hidden bg-navy-900 text-white">
  <?php partial('backdrop', ['variant' => 'swell']); ?>
  <div class="<?= $wrap ?> relative py-16 lg:py-24">
    <h1 class="text-[clamp(2.5rem,6vw,4.25rem)] leading-[1.05] font-extrabold">Your compliance team.</h1>
    <p class="mt-4 max-w-xl leading-relaxed text-navy-200 sm:text-lg">Payroll, GST, TDS, EPF and ESI, run by a Chartered Accountant-led team.</p>
  </div>
</section>

<section class="<?= $wrap ?> py-16">
  <h2 class="h2 max-w-2xl">What we take off your desk.</h2>
  <p class="mt-3 text-lg text-navy-600"><?= count($appServices) ?> services across <?= count($categories) ?> kinds of work. Open one to see how we run it.</p>

  <ul class="mt-10 grid gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($files as $s): ?>
      <?php $pct = (int) round((array_search($s['category'], $categories, true) / max(1, count($categories) - 1)) * 100); ?>
      <li class="group relative pt-8 transition-transform duration-300 hover:-translate-y-1.5" style="--c: color-mix(in oklab, var(--color-navy-700), var(--color-green-600) <?= $pct ?>%)">
        <span aria-hidden="true" class="absolute inset-x-3 top-4 h-8 rounded-t-lg border-2 border-navy-100 bg-white transition-transform duration-300 group-hover:-translate-y-2.5"></span>
        <span class="absolute top-0 left-0 rounded-t-xl bg-(--c) px-4 pt-1.5 pb-2.5 text-sm font-bold text-white"><?= h($s['category']) ?></span>
        <a href="<?= url('/services/' . $s['id']) ?>" class="reason relative flex h-full flex-col rounded-tl-none p-5">
          <span class="flex items-start justify-between">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i class="<?= h($s['icon']) ?>" aria-hidden="true"></i></span>
            <i class="fa-solid fa-arrow-right mt-1 text-(--c) opacity-0 transition duration-300 group-hover:translate-x-1 group-hover:opacity-100" aria-hidden="true"></i>
          </span>
          <h3 class="mt-4 mb-4 text-lg leading-snug font-extrabold"><?= h(short_title($s['title'])) ?></h3>
          <span class="mt-auto self-start rounded-full border-2 border-(--c)/20 bg-white px-3 py-1 text-xs font-bold text-(--c)"><?= h($s['badge']) ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="bg-navy-50 py-16">
  <div class="<?= $wrap ?> grid gap-12 lg:grid-cols-2">
    <div>
      <h2 class="h2">How we work.</h2>
      <ul class="mt-8 space-y-7">
        <?php foreach ($REASONS as $r): ?>
          <li>
            <h3 class="text-xl font-extrabold"><?= h($r['title']) ?></h3>
            <p class="mt-1 max-w-md leading-relaxed text-navy-600"><?= h($r['text']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="dots self-start rounded-[2rem] bg-navy-900 p-8 text-white lg:sticky lg:top-28">
      <h2 class="text-2xl font-extrabold">What we are tracking for Tax Year 2026-27</h2>
      <ul class="mt-6 space-y-4">
        <?php foreach ($TRACKED as $t): ?>
          <li class="flex items-start gap-3 leading-relaxed text-navy-200"><i class="fa-solid fa-circle-check mt-1 text-green-400" aria-hidden="true"></i><?= h($t) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="<?= $wrap ?> py-16">
  <h2 class="h2 max-w-2xl">Working with us.</h2>
  <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($STEPS as $i => $s): ?>
      <li class="reveal card h-full p-6" style="--i: <?= $i ?>">
        <span class="font-display grid h-12 w-12 place-items-center rounded-full bg-green-500 text-xl font-extrabold text-white shadow-[0_4px_0_var(--color-green-700)]"><?= $i + 1 ?></span>
        <h3 class="mt-4 text-xl font-extrabold"><?= h($s['title']) ?></h3>
        <p class="mt-1 leading-relaxed text-navy-600"><?= h($s['text']) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
  <div class="mt-10 flex flex-col gap-3 sm:flex-row">
    <button class="btn btn-green" type="button" data-modal-open="quote">Get a custom quote</button>
    <button class="btn btn-white" type="button" data-modal-open="consult">Book a CA consultation</button>
  </div>
</section>
