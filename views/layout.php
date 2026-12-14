<?php

declare(strict_types=1);

$pageTitles = [
    'home' => 'OneTaxPayroll | End-to-End Payroll, Invoicing & Income Tax Act 2025 Compliance',
    'services' => 'All 12 compliance services | OneTaxPayroll',
    'service' => ($title ?? 'Service') . ' | OneTaxPayroll',
    'tds' => 'TDS & TCS Rate Chart, Tax Year 2026-27 | OneTaxPayroll',
    'calculator' => 'New vs Old Tax Regime Calculator (Sec 115BAC) | OneTaxPayroll',
    'about' => 'About OneTaxPayroll | Chartered Accountant-led compliance',
    'contact' => 'Contact OneTaxPayroll | Talk to a CA',
    'not-found' => 'Page not found | OneTaxPayroll',
];
$pageTitle = $pageTitles[PAGE] ?? $pageTitles['home'];
$description = 'OneTaxPayroll manages payroll, GST e-invoicing, TDS/TCS filings under the Income Tax Act 2025, EPFO/ESI remittances and MSME Udyam registration.';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h($description) ?>" />
    <meta name="theme-color" content="#0b1b3f" />
    <link rel="icon" type="image/png" sizes="344x344" href="<?= asset('onetaxpayroll-icon.png') ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="<?= asset('app.css') ?>?v=<?= filemtime(APP_ROOT . '/assets/app.css') ?>" />
    <script>document.documentElement.className += " js";</script>
  </head>
  <body class="page-<?= h(page_key()) ?>" data-page="<?= h(page_key()) ?>">
    <?php partial('header', ['current' => PATH]); ?>

    <main id="main" class="min-h-[70vh] overflow-x-clip">
      <?php require APP_ROOT . '/views/pages/' . PAGE . '.php'; ?>
    </main>

    <?php partial('footer'); ?>
    <?php partial('modals'); ?>

    <script type="module" src="<?= asset('app.js') ?>?v=<?= filemtime(APP_ROOT . '/assets/app.js') ?>"></script>
  </body>
</html>
