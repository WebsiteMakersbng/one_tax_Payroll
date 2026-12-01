<?php

declare(strict_types=1);
?>
<dialog id="modal-quote" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-3xl border-2 border-navy-100 bg-white p-0 text-navy-900 backdrop:bg-navy-950/60 backdrop:backdrop-blur-sm" aria-labelledby="modal-quote-title">
  <div class="relative p-6 sm:p-8">
    <button type="button" class="absolute top-4 right-4 grid h-9 w-9 cursor-pointer place-items-center rounded-full text-lg text-navy-500 hover:bg-navy-50" aria-label="Close" data-modal-close>
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <h3 id="modal-quote-title" class="flex items-center gap-2 pr-8 text-2xl font-extrabold"><i class="fa-solid fa-file-invoice-dollar text-green-500" aria-hidden="true"></i> Request a retainer quote</h3>
    <p class="mt-1 mb-5 text-sm text-navy-500">Tell us your headcount and the services you need.</p>
    <form data-mail-form="Retainership quote request" data-mail-endpoint="<?= url('/api/contact') ?>" class="space-y-4">
      <label class="block"><span class="label">Company / Entity Name *</span>
        <input name="Company" required placeholder="e.g. Acme Digital Solutions Pvt Ltd" class="field" /></label>
      <div class="grid gap-3 sm:grid-cols-2">
        <label class="block"><span class="label">Phone Number *</span>
          <input name="Phone" type="tel" required placeholder="<?= h(PHONE) ?>" class="field" /></label>
        <label class="block"><span class="label">Headcount Range</span>
          <select name="Headcount" class="field">
            <option>1 - 15 Employees</option><option>16 - 50 Employees</option><option>51 - 200 Employees</option><option>200+ Enterprise</option>
          </select></label>
      </div>
      <fieldset>
        <legend class="label">Select Services Required:</legend>
        <div class="grid max-h-40 gap-2 overflow-y-auto rounded-2xl border-2 border-navy-100 bg-navy-50 p-3 text-sm font-bold sm:grid-cols-2">
          <?php foreach (QUOTE_SERVICES as $i => $s): ?>
            <label class="flex items-center gap-2"><input type="checkbox" name="Service" value="<?= h($s) ?>" <?= $i < 3 ? 'checked' : '' ?> class="h-4 w-4 accent-green-500" /> <?= h($s) ?></label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <button class="btn btn-green w-full" type="submit">Request quote</button>
      <p class="text-sm text-navy-500" data-form-status role="status" aria-live="polite"></p>
    </form>
  </div>
</dialog>

<dialog id="modal-consult" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-3xl border-2 border-navy-100 bg-white p-0 text-navy-900 backdrop:bg-navy-950/60 backdrop:backdrop-blur-sm" aria-labelledby="modal-consult-title">
  <div class="relative p-6 sm:p-8">
    <button type="button" class="absolute top-4 right-4 grid h-9 w-9 cursor-pointer place-items-center rounded-full text-lg text-navy-500 hover:bg-navy-50" aria-label="Close" data-modal-close>
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <h3 id="modal-consult-title" class="flex items-center gap-2 pr-8 text-2xl font-extrabold"><i class="fa-solid fa-user-tie text-green-500" aria-hidden="true"></i> Book a CA consultation</h3>
    <p class="mt-1 mb-5 text-sm text-navy-500">A 1-on-1 session with senior Chartered Accountants & Compliance Officers.</p>
    <form data-mail-form="CA consultation request" data-mail-endpoint="<?= url('/api/contact') ?>" class="space-y-4">
      <label class="block"><span class="label">Your Full Name *</span>
        <input name="Name" required placeholder="John Doe" class="field" /></label>
      <label class="block"><span class="label">Official Work Email *</span>
        <input name="Email" type="email" required placeholder="john@company.com" class="field" /></label>
      <label class="block"><span class="label">Consultation Date & Time *</span>
        <input name="Preferred slot" type="datetime-local" required class="field" /></label>
      <button class="btn btn-green w-full" type="submit">Request consultation</button>
      <p class="text-sm text-navy-500" data-form-status role="status" aria-live="polite"></p>
    </form>
  </div>
</dialog>
