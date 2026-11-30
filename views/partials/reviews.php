<?php

declare(strict_types=1);

$REVIEWS = $GLOBALS['content']['REVIEWS'];
$SAMPLE_REVIEWS = $GLOBALS['content']['SAMPLE_REVIEWS'];
$RAMP = ['#1b3670', '#16597a', '#108468', '#16a34a'];
$wrap = 'mx-auto max-w-6xl px-4';
$arrow = 'grid h-12 w-12 cursor-pointer place-items-center rounded-full border-2 border-navy-100 bg-white text-navy-700 shadow-[0_4px_0_var(--color-navy-100)] transition hover:border-green-400 hover:text-green-600 active:translate-y-1 active:shadow-none disabled:pointer-events-none disabled:opacity-40';
?>
<div class="<?= $wrap ?> mb-8 flex items-end justify-between gap-4">
  <h2 class="h2">What clients say.</h2>
  <div class="flex gap-2.5">
    <button class="<?= $arrow ?>" type="button" aria-label="Previous reviews" data-carousel-prev><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
    <button class="<?= $arrow ?>" type="button" aria-label="Next reviews" data-carousel-next><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
  </div>
</div>
<ul data-carousel class="flex snap-x snap-mandatory scroll-pl-4 gap-5 overflow-x-auto scroll-smooth px-4 pb-2 [scrollbar-width:none] motion-reduce:scroll-auto lg:scroll-pl-[max(1rem,calc((100vw-70rem)/2))] lg:px-[max(1rem,calc((100vw-70rem)/2))]">
  <?php foreach ($REVIEWS as $i => $r): ?>
    <li class="reason flex w-[85vw] max-w-md shrink-0 snap-start flex-col p-7 sm:p-8" style="--c: <?= h($RAMP[$i % count($RAMP)]) ?>">
      <div class="flex items-center justify-between">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i class="fa-solid fa-quote-left" aria-hidden="true"></i></span>
        <span class="text-sm text-amber-400" role="img" aria-label="5 out of 5 stars">
          <?php for ($n = 0; $n < 5; $n++): ?><i class="fa-solid fa-star ml-0.5" aria-hidden="true"></i><?php endfor; ?>
        </span>
      </div>
      <blockquote class="font-display mt-5 flex-1 text-xl leading-snug font-bold"><?= h($r['quote']) ?></blockquote>
      <p class="mt-6 border-t-2 border-(--c)/15 pt-4 font-bold"><?= h($r['who']) ?><span class="block text-sm font-normal text-navy-600"><?= h($r['where']) ?></span></p>
    </li>
  <?php endforeach; ?>
</ul>
<?php if ($SAMPLE_REVIEWS): ?>
  <p class="<?= $wrap ?> mt-3 text-sm text-navy-500">Sample reviews shown for layout. Replace with real client reviews before launch.</p>
<?php endif; ?>
