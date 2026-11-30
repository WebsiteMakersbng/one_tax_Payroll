<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
$tdsMasterChart2027 = $GLOBALS['tdsMasterChart2027'];
extract($GLOBALS['content']);

$DATES = ['7', '11', '13', '15', '20', '22'];
$wrap = 'mx-auto max-w-6xl px-4';
$OCCASIONAL = ['itr', 'fssai', 'trademark', 'msme'];
$GROUPS = [
    ['Runs every month', array_values(array_filter($appServices, static fn ($s) => !in_array($s['id'], $OCCASIONAL, true)))],
    ['Yearly or one-time', array_values(array_filter($appServices, static fn ($s) => in_array($s['id'], $OCCASIONAL, true)))],
];
$MAX_DOCS = 4;
$DAYS = array_map(static fn ($m) => (int) ($m['day'] ?? 30), $MONTH);
?>

<!-- Hero -->
<section class="relative overflow-hidden bg-navy-900 text-white">
  <?php partial('backdrop', ['variant' => 'silk']); ?>
  <div class="<?= $wrap ?> relative grid items-center gap-12 pt-12 pb-14 lg:grid-cols-[1.25fr_1fr] lg:py-24">
    <div>
      <h1 class="max-w-2xl text-balance text-[clamp(2.25rem,4.7vw,3.75rem)] leading-[1.06] font-extrabold">Every <?php foreach ($DATES as $i => $d): ?><span class="whitespace-nowrap"><span class="relative inline-block"><?= h(ordinal($d)) ?><svg viewBox="0 0 100 12" preserveAspectRatio="none" fill="none" aria-hidden="true" class="absolute -bottom-[0.06em] left-0 h-[0.16em] w-full overflow-visible"><path d="M2 8 Q 28 1 52 6 T 98 4" pathLength="100" vector-effect="non-scaling-stroke" stroke-width="4" stroke-linecap="round" class="stroke-green-400 draw" style="animation-delay: <?= 0.5 + $i * 0.3 ?>s" /></svg></span><?= $d !== '20' ? ',' : '' ?></span><?= $d === '20' ? ' and ' : ' ' ?><?php endforeach; ?>filed on time.
      <div class="fade-in" style="animation-delay: .15s">
        <p class="mt-6 max-w-lg leading-relaxed text-navy-200 sm:text-lg">
          Those are the due dates for TDS, GSTR-1, EPF and ESIC, and GSTR-3B. A Chartered Accountant-led team runs your payroll and files each one before it falls due.
        </p>
        <div class="mt-8 flex flex-col gap-4 sm:flex-row">
          <button class="btn btn-green" type="button" data-modal-open="quote"><span class="btn-coin" aria-hidden="true">₹</span>Get a custom quote</button>
          <button class="btn btn-ghost" type="button" data-modal-open="consult"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a CA consultation</button>
        </div>
        <p class="mt-8 max-w-md text-sm leading-relaxed text-navy-300">
          Income tax returns, e-invoicing, bookkeeping and four more services run on the same retainer.
          <a href="<?= url('/services') ?>" class="font-bold whitespace-nowrap text-white underline decoration-green-400 decoration-2 underline-offset-4 hover:text-green-400">See all 12</a>
        </p>
      </div>
    </div>
    <div>
      <p class="font-display mb-5 text-center text-lg font-bold">A month with OneTaxPayroll</p>
      <?php partial('month-dial', ['MONTH' => $MONTH, 'DAYS' => $DAYS]); ?>
    </div>
  </div>
</section>

<!-- Portals marquee -->
<section class="border-b-2 border-navy-100 py-6" aria-label="Government portals we file on">
  <div class="<?= $wrap ?> flex items-center gap-6">
    <p class="shrink-0 text-sm font-bold text-navy-500 max-sm:hidden">We file directly on</p>
    <div class="overflow-hidden [mask-image:linear-gradient(90deg,transparent,#000_8%,#000_92%,transparent)]">
      <ul class="marquee">
        <?php foreach ([1, 2] as $run): ?>
          <?php foreach ($PORTALS as $i => $p): ?>
            <li <?= $run === 2 ? 'aria-hidden="true"' : '' ?> class="font-display flex items-center gap-3 pr-10 text-xl font-bold whitespace-nowrap text-navy-700">
              <i class="fa-solid fa-circle-check text-green-500" aria-hidden="true"></i><?= h($p) ?>
            </li>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- Services -->
<section id="services" class="<?= $wrap ?> scroll-mt-24 py-16">
  <div class="reveal mb-10 max-w-2xl">
    <h2 class="h2">Twelve kinds of compliance, one team.</h2>
    <p class="mt-4 text-lg text-navy-600">Pick a service to see what it covers.</p>
  </div>

  <div class="grid gap-6 lg:grid-cols-2" data-explorer>
    <div role="tablist" aria-label="Services" class="flex gap-2 overflow-x-auto pb-2 lg:block lg:space-y-6 lg:overflow-visible lg:pb-0">
      <?php foreach ($GROUPS as [$name, $list]): ?>
        <div role="presentation" class="contents lg:block">
          <p class="mb-2.5 text-sm font-bold text-navy-500 max-lg:hidden"><?= h($name) ?></p>
          <div role="presentation" class="contents lg:grid lg:grid-cols-2 lg:gap-2.5">
            <?php foreach ($list as $idx => $x): ?>
              <button type="button" role="tab" aria-selected="<?= $x === $appServices[0] ? 'true' : 'false' ?>" data-tab="<?= h($x['id']) ?>" class="svc-tab <?= $x === $appServices[0] ? 'is-active' : '' ?>">
                <span class="svc-tab-icon"><i class="<?= h($x['icon']) ?>" aria-hidden="true"></i></span>
                <span class="font-display relative leading-tight font-bold whitespace-nowrap lg:whitespace-normal"><?= h(short_title($x['title'])) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div role="tabpanel" class="dots self-start rounded-[2rem] bg-navy-900 p-6 text-white sm:p-8 lg:sticky lg:top-24 lg:min-h-[31rem]">
      <?php foreach ($appServices as $s): ?>
        <?php $docs = documents_of($s); ?>
        <div data-panel="<?= h($s['id']) ?>" class="svc-panel <?= $s === $appServices[0] ? 'is-active' : '' ?>">
          <div class="flex flex-wrap items-center gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-green-400 text-2xl text-navy-950 shadow-[0_5px_0_var(--color-green-700)]"><i class="<?= h($s['icon']) ?>" aria-hidden="true"></i></span>
            <div class="min-w-0 flex-1">
              <h3 class="text-2xl leading-tight font-extrabold"><?= h(short_title($s['title'])) ?></h3>
              <p class="mt-1 text-sm font-bold text-green-400"><?= h($s['badge']) ?></p>
            </div>
          </div>
          <p class="mt-5 leading-relaxed text-navy-200"><?= h($s['overview']) ?></p>
          <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <div>
              <h4 class="mb-3 text-sm font-bold text-green-400">We handle</h4>
              <ul class="space-y-2.5">
                <?php foreach ($s['subservices'] as $sub): ?>
                  <li class="flex items-start gap-2.5 leading-snug font-bold"><i class="fa-solid fa-circle-check mt-1 text-green-400" aria-hidden="true"></i><?= h($sub['title']) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <div>
              <h4 class="mb-3 text-sm font-bold text-green-400">You send</h4>
              <ul class="space-y-2.5">
                <?php foreach (array_slice($docs, 0, $MAX_DOCS) as $d): ?>
                  <li class="flex items-start gap-2.5 leading-snug text-navy-100"><i class="fa-regular fa-file-lines mt-1 text-navy-300" aria-hidden="true"></i><?= h($d) ?></li>
                <?php endforeach; ?>
                <?php if (count($docs) > $MAX_DOCS): ?>
                  <li class="pl-6 text-sm text-navy-300">and <?= count($docs) - $MAX_DOCS ?> more</li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
          <a href="<?= url('/services/' . $s['id']) ?>" class="btn btn-green mt-7">See workflow and documents</a>
          <p class="mt-6 border-t border-navy-700 pt-5 text-sm leading-relaxed text-navy-300">
            <i class="fa-solid fa-gavel mr-2 text-green-400" aria-hidden="true"></i><?= h($s['subservices'][0]['statute']) ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Reasons -->
<section class="bg-navy-50 py-16">
  <div class="<?= $wrap ?>">
    <div class="reveal mb-10 max-w-2xl">
      <h2 class="h2">Why finance teams hand this to us.</h2>
    </div>
    <?php require APP_ROOT . '/views/partials/reasons.php'; ?>
  </div>
</section>

<!-- Steps -->
<section class="<?= $wrap ?> py-16">
  <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
    <div>
      <h2 class="h2">From first call to filed return.</h2>
      <p class="mt-4 max-w-xl text-lg text-navy-600">Four steps, and the last two repeat every month without you chasing anyone.</p>
    </div>
    <button class="btn btn-green" type="button" data-modal-open="quote">Start with a quote</button>
  </div>
  <?php partial('steps'); ?>
</section>

<!-- Tools -->
<section class="bg-navy-50 py-16">
  <div class="<?= $wrap ?>">
    <div class="reveal mb-10 max-w-2xl">
      <h2 class="h2">Free tools for Tax Year 2026-27.</h2>
    </div>
    <div class="grid gap-5 lg:grid-cols-2">
      <a href="<?= url('/tds') ?>" class="card group flex flex-col p-7 transition-colors hover:border-green-400">
        <h3 class="text-xl font-extrabold">Look up any TDS or TCS rate</h3>
        <p class="mt-2 text-navy-600">Search by return code, old section or new IT Act 2025 section.</p>
        <div class="my-6 overflow-hidden rounded-2xl border-2 border-navy-100">
          <?php foreach ($tdsMasterChart2027 as $t): ?>
            <?php if (!in_array($t['code'], ['1002', '1024', '1027'], true)) { continue; } ?>
            <div class="flex items-center gap-3 border-b-2 border-navy-100 p-3 last:border-0">
              <span class="rounded-lg bg-navy-900 px-2 py-1 text-sm font-bold text-white tabular-nums"><?= h($t['code']) ?></span>
              <span class="flex-1 text-sm font-bold"><?= h($t['nature']) ?></span>
              <span class="font-display font-extrabold whitespace-nowrap text-green-600"><?= h($t['rate']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <span class="btn btn-navy mt-auto self-start">Open the rate chart</span>
      </a>

      <a href="<?= url('/calculator') ?>" class="card group flex flex-col p-7 transition-colors hover:border-green-400">
        <h3 class="text-xl font-extrabold">Compare the new and old tax regime</h3>
        <p class="mt-2 text-navy-600">Tax Year 2026-27 slabs, with the ₹75,000 standard deduction.</p>
        <div class="my-6 space-y-4 rounded-2xl border-2 border-navy-100 p-4">
          <p class="text-sm font-bold text-navy-500">Example: ₹12,00,000 gross salary</p>
          <?php partial('tax-bars', compute_tax(['income' => 1200000, 'deductions' => 200000, 'hra' => 100000])); ?>
        </div>
        <span class="btn btn-navy mt-auto self-start">Try the calculator</span>
      </a>
    </div>
  </div>
</section>

<!-- Reviews -->
<section class="py-16">
  <?php require APP_ROOT . '/views/partials/reviews.php'; ?>
</section>

<!-- FAQ -->
<section class="bg-linear-to-b from-green-50 to-green-100 py-16">
  <div class="<?= $wrap ?> grid gap-10 lg:grid-cols-[1fr_1.4fr]">
    <div class="self-start lg:sticky lg:top-28">
      <h2 class="h2">Questions we hear every month.</h2>
      <p class="mt-4 text-lg text-navy-600">Something else? <a href="<?= url('/contact') ?>" class="font-bold text-green-700 underline">Ask us directly.</a></p>
      <?php partial('mascot', ['class' => 'mx-auto mt-6 w-48 lg:mx-0 lg:mt-8 lg:w-64']); ?>
    </div>
    <div class="space-y-3">
      <?php foreach ($FAQ as $f): ?>
        <details class="card group px-6 py-1 open:border-green-400">
          <summary class="font-display flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-lg font-bold [&::-webkit-details-marker]:hidden">
            <?= h($f['q']) ?>
            <i class="fa-solid fa-plus text-green-500 transition-transform duration-300 group-open:rotate-45" aria-hidden="true"></i>
          </summary>
          <p class="pb-5 leading-relaxed text-navy-600"><?= h($f['a']) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="px-4 py-16">
  <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-navy-900 px-6 py-16 text-center text-white">
    <?php partial('backdrop', ['variant' => 'silk']); ?>
    <div class="relative mx-auto max-w-3xl">
      <h2 class="text-[clamp(1.9rem,4vw,2.75rem)] leading-tight font-extrabold tracking-tight">Hand over this month's filings.</h2>
      <p class="mx-auto mt-4 max-w-xl text-lg text-navy-200">Tell us your headcount and services for a retainer quote, or talk to a Chartered Accountant first.</p>
      <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
        <button class="btn btn-green" type="button" data-modal-open="quote"><span class="btn-coin" aria-hidden="true">₹</span>Get a custom quote</button>
        <button class="btn btn-ghost" type="button" data-modal-open="consult"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a CA consultation</button>
      </div>
    </div>
  </div>
</section>
