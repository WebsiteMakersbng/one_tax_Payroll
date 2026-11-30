<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
$wrap = 'mx-auto max-w-6xl px-4';
$categories = [];
foreach ($appServices as $s) {
    $categories[$s['category']][] = $s;
}
?>
<section class="relative overflow-hidden bg-navy-900 text-white">
  <?php partial('backdrop', ['variant' => 'silk']); ?>
  <div class="<?= $wrap ?> relative py-16 lg:py-24">
    <p class="text-sm font-bold text-green-400">All 12 compliance services</p>
    <h1 class="mt-2 text-[clamp(2.5rem,6vw,4.25rem)] leading-[1.05] font-extrabold">Everything statutory, in one place.</h1>
    <p class="mt-4 max-w-xl leading-relaxed text-navy-200 sm:text-lg">Payroll, GST, TDS, EPFO, ESIC, licensing and IP, run by a Chartered Accountant-led team.</p>
  </div>
</section>

<?php foreach ($categories as $category => $services): ?>
  <section class="<?= $wrap ?> py-12">
    <h2 class="h2 max-w-2xl"><?= h($category) ?></h2>
    <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $s): ?>
        <li>
          <a href="<?= url('/services/' . $s['id']) ?>" class="card group flex h-full flex-col p-6 transition-colors hover:border-green-400">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-green-50 text-xl text-green-600"><i class="<?= h($s['icon']) ?>" aria-hidden="true"></i></span>
            <h3 class="mt-4 text-lg leading-snug font-extrabold"><?= h(short_title($s['title'])) ?></h3>
            <p class="mt-2 flex-1 text-sm leading-relaxed text-navy-600"><?= h($s['overview']) ?></p>
            <span class="mt-4 self-start rounded-full border-2 border-green-200 bg-white px-3 py-1 text-xs font-bold text-green-600"><?= h($s['badge']) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>

<section class="px-4 py-16">
  <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-navy-900 px-6 py-16 text-center text-white">
    <?php partial('backdrop', ['variant' => 'silk']); ?>
    <div class="relative mx-auto max-w-3xl">
      <h2 class="text-[clamp(1.9rem,4vw,2.75rem)] leading-tight font-extrabold tracking-tight">Not sure where you fit?</h2>
      <p class="mx-auto mt-4 max-w-xl text-lg text-navy-200">Send us your headcount and we will map the services you need.</p>
      <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
        <button class="btn btn-green" type="button" data-modal-open="quote"><span class="btn-coin" aria-hidden="true">₹</span>Get a custom quote</button>
        <button class="btn btn-ghost" type="button" data-modal-open="consult"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a CA consultation</button>
      </div>
    </div>
  </div>
</section>
