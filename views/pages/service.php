<?php

declare(strict_types=1);

$service = $GLOBALS['service'];
$wrap = 'mx-auto max-w-6xl px-4';

$renderBlocks = static function (array $blocks): void {
    foreach ($blocks as $block) {
        ?>
        <section class="mt-8">
          <h3 class="mb-4 flex items-start gap-2 text-xs font-black tracking-widest text-green-600 uppercase">
            <i class="<?= h($block['icon']) ?> mt-0.5" aria-hidden="true"></i>
            <?= h($block['title']) ?>
          </h3>
          <ol>
            <?php foreach ($block['items'] as $i => $item): ?>
              <li class="reveal relative flex items-start gap-3 pb-3 sm:gap-4 sm:pb-4">
                <?php if ($i < count($block['items']) - 1): ?>
                  <span class="absolute top-9 bottom-0 left-[1.125rem] w-1 -translate-x-1/2 rounded bg-green-200 sm:top-10 sm:left-[1.25rem]" aria-hidden="true"></span>
                <?php endif; ?>
                <span class="relative z-10 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-green-500 text-sm font-black text-white shadow-[0_3px_0_var(--color-green-700)] sm:h-10 sm:w-10 sm:text-base"><?= $i + 1 ?></span>
                <p class="card min-w-0 flex-1 p-3.5 text-sm leading-relaxed font-semibold sm:p-4 sm:text-base"><?= h($item) ?></p>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>
        <?php
    }
};
?>
<div class="<?= $wrap ?> py-8">
  <nav class="mb-5 flex flex-wrap items-center gap-2 text-sm font-bold text-navy-500" aria-label="Breadcrumb">
    <a href="<?= url('/') ?>" class="hover:text-green-600">Home</a>
    <i class="fa-solid fa-chevron-right text-[10px]" aria-hidden="true"></i>
    <span class="text-navy-900"><?= h($service['title']) ?></span>
  </nav>

  <div class="rounded-[2rem] bg-navy-900 p-6 text-white sm:p-10">
    <span class="grid h-16 w-16 place-items-center rounded-2xl bg-green-500 text-3xl shadow-[0_5px_0_var(--color-green-700)]">
      <i class="<?= h($service['icon']) ?>" aria-hidden="true"></i>
    </span>
    <p class="mt-5 text-xs font-black tracking-widest text-green-400 uppercase"><?= h($service['category']) ?> · <?= h($service['badge']) ?></p>
    <h1 class="mt-1 text-3xl leading-tight font-black sm:text-4xl"><?= h($service['title']) ?></h1>
    <p class="mt-3 max-w-3xl leading-relaxed text-navy-200"><?= h($service['overview']) ?></p>
    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
      <button class="btn btn-green" type="button" data-modal-open="quote">Request Proposal</button>
      <button class="btn btn-white" type="button" data-modal-open="consult">Speak to CA Specialist</button>
    </div>
  </div>

  <?php if (!empty($service['blocks'])) { $renderBlocks($service['blocks']); } ?>

  <?php foreach ($service['subservices'] as $sub): ?>
    <section class="mt-12">
      <div class="reveal">
        <span class="chip"><?= h($sub['badge']) ?></span>
        <h2 class="mt-3 text-2xl leading-tight font-black sm:text-3xl"><?= h($sub['title']) ?></h2>
        <p class="mt-2 max-w-3xl leading-relaxed text-navy-600"><?= h($sub['description']) ?></p>
      </div>

      <?php if (!empty($sub['blocks'])) { $renderBlocks($sub['blocks']); } ?>

      <div class="mt-6 grid gap-6 lg:grid-cols-[2fr_1fr]">
        <div>
          <h3 class="mb-4 text-xs font-black tracking-widest text-green-600 uppercase"><i class="fa-solid fa-list-check mr-1" aria-hidden="true"></i> Standard Operating Procedure &amp; Workflow</h3>
          <ol>
            <?php foreach ($sub['workflow'] as $i => $step): ?>
              <li class="reveal relative flex gap-4 pb-4">
                <?php if ($i < count($sub['workflow']) - 1): ?>
                  <span class="absolute top-10 bottom-0 left-[1.2rem] w-1 -translate-x-1/2 rounded bg-green-200" aria-hidden="true"></span>
                <?php endif; ?>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-green-500 font-black text-white shadow-[0_3px_0_var(--color-green-700)]"><?= $i + 1 ?></span>
                <p class="card flex-1 p-4 text-sm leading-relaxed font-semibold sm:text-base"><?= h($step) ?></p>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>

        <div class="reveal space-y-5">
          <div class="card p-5">
            <h3 class="mb-3 text-xs font-black tracking-widest text-navy-700 uppercase"><i class="fa-solid fa-folder-open mr-1 text-green-500" aria-hidden="true"></i> Required Documents Checklist</h3>
            <ul class="space-y-2 text-sm font-semibold">
              <?php foreach ($sub['docs'] as $doc): ?>
                <li class="flex items-start gap-2">
                  <?php partial('tick'); ?>
                  <?php if (is_string($doc)): ?>
                    <?= h($doc) ?>
                  <?php else: ?>
                    <div>
                      <span class="font-bold"><?= h($doc['title']) ?></span>
                      <ul class="mt-2 space-y-2">
                        <?php foreach ($doc['items'] as $item): ?>
                          <li class="flex items-start gap-2">
                            <?php partial('tick'); ?>
                            <?= h($item) ?>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="rounded-3xl border-2 border-green-200 bg-green-50 p-5">
            <h3 class="mb-2 text-xs font-black tracking-widest text-green-700 uppercase"><i class="fa-solid fa-gavel mr-1" aria-hidden="true"></i> Statutory Framework</h3>
            <p class="text-sm leading-relaxed font-semibold"><?= h($sub['statute']) ?></p>
          </div>
        </div>
      </div>
    </section>
  <?php endforeach; ?>

  <?php if (!empty($service['closingBlocks'])) { $renderBlocks($service['closingBlocks']); } ?>
</div>
