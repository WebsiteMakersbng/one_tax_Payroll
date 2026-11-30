<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
$tdsMasterChart2027 = $GLOBALS['tdsMasterChart2027'];
extract($GLOBALS['content']);

$SECTION_MOVES = [];
foreach ([['1002', 'Salary'], ['1024', 'Contractors'], ['1027', 'Professionals']] as [$code, $what]) {
    foreach ($tdsMasterChart2027 as $t) {
        if ($t['code'] === $code) {
            $SECTION_MOVES[] = ['what' => $what, 'from' => $t['oldSec'], 'to' => explode(' [', $t['newSec'])[0]];
            break;
        }
    }
}
$SAMPLE = $appServices[0]['subservices'][0];
$RAMP = ['#1b3670', '#16597a', '#108468', '#16a34a'];
[$main, $law, $ca, $cites, $lists] = $REASONS;

$cards = [
    ['reason' => $law, 'icon' => 'fa-scale-balanced', 'body' => 'sections'],
    ['reason' => $ca, 'icon' => 'fa-user-tie', 'body' => 'consult'],
    ['reason' => $cites, 'icon' => 'fa-gavel', 'body' => 'statute'],
    ['reason' => $lists, 'icon' => 'fa-list-check', 'body' => 'docs'],
];
?>

<div class="grid items-center gap-x-12 gap-y-6 rounded-[2rem] px-6 py-8 text-white sm:px-10 lg:grid-cols-2"
  style="background: radial-gradient(70% 150% at 100% 50%, rgb(34 197 94 / 0.32), transparent 65%), linear-gradient(115deg, var(--color-navy-950), var(--color-navy-800))">
  <div>
    <h3 class="text-2xl leading-tight font-extrabold sm:text-3xl"><?= h($main['title']) ?></h3>
    <p class="mt-2 max-w-md leading-relaxed text-navy-200"><?= h($main['text']) ?></p>
  </div>
  <div class="flex items-center">
    <ul class="grid w-[72%] grid-cols-6 gap-1.5 sm:w-[62%] sm:gap-2">
      <?php foreach ($appServices as $s): ?>
        <li>
          <a href="<?= url('/services/' . $s['id']) ?>" title="<?= h(short_title($s['title'])) ?>" class="grid aspect-square place-items-center rounded-lg bg-white/10 text-xs text-green-400 shadow-[0_3px_0_var(--color-navy-950)] transition-colors hover:bg-white/20 sm:rounded-xl sm:text-base">
            <i class="<?= h($s['icon']) ?>" aria-hidden="true"></i><span class="sr-only"><?= h(short_title($s['title'])) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="relative min-w-6 flex-1 self-stretch">
      <svg viewBox="0 0 100 100" preserveAspectRatio="none" fill="none" aria-hidden="true" class="absolute inset-0 h-full w-full">
        <?php foreach ([25, 75] as $y): ?>
          <path d="M6 <?= $y ?> C 55 <?= $y ?> 45 50 94 50" vector-effect="non-scaling-stroke" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="3 7" class="flow stroke-green-400" />
        <?php endforeach; ?>
      </svg>
    </div>
    <span aria-hidden="true" class="font-display grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white text-2xl font-extrabold text-green-600 shadow-[0_0_0_6px_rgb(74_222_128/0.2),0_0_28px_rgb(74_222_128/0.6)] sm:h-16 sm:w-16 sm:text-3xl">₹</span>
  </div>
</div>

<div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <?php foreach ($cards as $i => $card): ?>
    <div class="reason flex flex-col p-6" style="--c: <?= h($RAMP[$i]) ?>">
      <span class="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i class="fa-solid <?= h($card['icon']) ?>" aria-hidden="true"></i></span>
      <h3 class="mt-4 text-lg leading-snug font-extrabold"><?= h($card['reason']['title']) ?></h3>
      <p class="mt-1.5 text-sm leading-relaxed text-navy-600"><?= h($card['reason']['text']) ?></p>
      <div class="mt-auto pt-5">
        <?php if ($card['body'] === 'sections'): ?>
          <p class="text-xs font-bold text-navy-500">TDS sections, old to new</p>
          <ul class="mt-1 text-sm font-bold">
            <?php foreach ($SECTION_MOVES as $i2 => $m): ?>
              <li class="rise flex items-center justify-between gap-2 border-t border-navy-100 py-1.5" style="--i: <?= $i2 ?>">
                <?= h($m['what']) ?>
                <span class="whitespace-nowrap tabular-nums">
                  <span class="font-normal text-navy-500 line-through"><?= h($m['from']) ?></span>
                  <i class="fa-solid fa-arrow-right mx-1.5 text-[10px] text-navy-300" role="img" aria-label="is now"></i>
                  <span class="text-(--c)"><?= h($m['to']) ?></span>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php elseif ($card['body'] === 'consult'): ?>
          <button class="btn btn-navy w-full px-3 py-2.5 text-sm" type="button" data-modal-open="consult"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a CA consultation</button>
        <?php elseif ($card['body'] === 'statute'): ?>
          <p class="border-l-4 border-(--c) pl-3 text-sm leading-snug font-bold">
            <?= h($SAMPLE['statute']) ?>
            <span class="mt-1 block text-xs font-normal text-navy-500">Cited in our payroll workflow</span>
          </p>
        <?php else: ?>
          <ul class="space-y-2 text-sm font-bold">
            <?php foreach ($SAMPLE['docs'] as $i3 => $d): ?>
              <li class="flex items-center gap-2.5">
                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-md border-2 border-(--c) text-[10px] text-(--c)">
                  <i class="fa-solid fa-check check-in" style="--i: <?= $i3 ?>" aria-hidden="true"></i>
                </span>
                <?= h($d) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
