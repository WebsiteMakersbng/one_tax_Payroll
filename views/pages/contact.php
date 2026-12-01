<?php

declare(strict_types=1);

$appServices = $GLOBALS['appServices'];
$wrap = 'mx-auto max-w-6xl px-4';
$way = 'font-display block text-xl font-bold break-words text-white transition-colors hover:text-green-400 sm:text-2xl';
?>
<section class="relative overflow-hidden bg-navy-900 text-white">
  <?php partial('backdrop', ['variant' => 'links']); ?>
  <div class="<?= $wrap ?> relative py-16 lg:py-24">
    <h1 class="text-[clamp(2.5rem,6vw,4.25rem)] leading-[1.05] font-extrabold">Talk to us.</h1>
    <p class="mt-4 max-w-xl leading-relaxed text-navy-200 sm:text-lg">Call, write, or send the form below.</p>
  </div>
</section>

<section class="<?= $wrap ?> grid gap-8 py-16 lg:grid-cols-[1fr_1.2fr]">
  <div class="dots self-start rounded-[2rem] bg-navy-900 p-8 text-white">
    <p class="text-sm font-bold text-green-400">Phone</p>
    <a href="<?= h(TEL) ?>" class="<?= $way ?>"><?= h(PHONE) ?></a>
    <p class="mt-6 text-sm font-bold text-green-400">Email</p>
    <a href="mailto:<?= h(EMAIL) ?>" class="<?= $way ?>"><?= h(EMAIL) ?></a>
    <div class="mt-8 flex flex-col gap-3">
      <button class="btn btn-green" type="button" data-modal-open="quote">Get a custom quote</button>
      <button class="btn btn-white" type="button" data-modal-open="consult">Book a CA consultation</button>
    </div>
  </div>

  <form data-mail-form="Website enquiry" data-mail-endpoint="<?= url('/api/contact') ?>" class="card space-y-4 p-6 sm:p-8">
    <h2 class="text-2xl font-extrabold">Send a message</h2>
    <div class="grid gap-4 sm:grid-cols-2">
      <label class="block"><span class="label">Your name *</span>
        <input name="Name" required autocomplete="name" class="field" /></label>
      <label class="block"><span class="label">Company</span>
        <input name="Company" autocomplete="organization" class="field" /></label>
      <label class="block"><span class="label">Work email *</span>
        <input name="Email" type="email" required autocomplete="email" class="field" /></label>
      <label class="block"><span class="label">Phone</span>
        <input name="Phone" type="tel" autocomplete="tel" class="field" /></label>
    </div>
    <label class="block"><span class="label">What do you need help with?</span>
      <select name="Topic" class="field">
        <?php foreach ($appServices as $s): ?>
          <option><?= h($s['title']) ?></option>
        <?php endforeach; ?>
        <option>Something else</option>
      </select></label>
    <label class="block"><span class="label">Message *</span>
      <textarea name="Message" required rows="5" class="field"></textarea></label>
    <button class="btn btn-green w-full sm:w-auto" type="submit">Send message</button>
    <p class="text-sm text-navy-500" data-form-status role="status" aria-live="polite">Your message will be sent securely to <?= h(EMAIL) ?>.</p>
  </form>
</section>
