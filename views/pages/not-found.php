<?php

declare(strict_types=1);
?>
<section class="relative overflow-hidden bg-navy-900 text-white">
  <div class="mx-auto max-w-6xl px-4 py-24 text-center">
    <p class="font-display text-sm font-bold text-green-400">404</p>
    <h1 class="mt-2 text-[clamp(2.25rem,5vw,3.5rem)] leading-[1.05] font-extrabold">That page is not on file.</h1>
    <p class="mx-auto mt-4 max-w-lg leading-relaxed text-navy-200">The link may be out of date. Pick a service below, or head back to the start.</p>
    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
      <a class="btn btn-green" href="<?= url('/') ?>">Back to home</a>
      <a class="btn btn-ghost" href="<?= url('/services') ?>">See all services</a>
    </div>
  </div>
</section>
