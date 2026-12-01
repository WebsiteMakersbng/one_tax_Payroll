<?php

declare(strict_types=1);

// Mirrors the original src/tax.test.js: same inputs, same expected numbers.
require __DIR__ . '/../src/tax.php';
require __DIR__ . '/../src/contact.php';
require __DIR__ . '/../src/smtp.php';

$failures = 0;
$checks = 0;

function check(string $label, array $actual, array $expected): void
{
    global $failures, $checks;
    $checks++;
    if ($actual === $expected) {
        echo "  ok   {$label}\n";
        return;
    }
    $failures++;
    echo "  FAIL {$label}\n";
    echo "       expected: " . json_encode($expected) . "\n";
    echo "       actual:   " . json_encode($actual) . "\n";
}

$round = static fn (array $tax): array => [(int) round($tax['newTax']), (int) round($tax['oldTax'])];

echo "tax\n";

check(
    'default inputs match the original calculator',
    $round(compute_tax(['income' => 1200000, 'deductions' => 200000, 'hra' => 100000])),
    [54600, 85800],
);

check(
    'rebate zeroes tax at the threshold, top slab applies above 24L',
    $round(compute_tax(['income' => 775000, 'deductions' => 0, 'hra' => 0])),
    [0, 59800],
);

check(
    'new regime at 30L equals 4,75,800',
    [$round(compute_tax(['income' => 3000000, 'deductions' => 0, 'hra' => 0]))[0]],
    [475800],
);

check(
    'empty or negative input is treated as zero',
    $round(compute_tax(['income' => '', 'deductions' => -5, 'hra' => 'x'])),
    [0, 0],
);

check(
    'indian digit grouping',
    [inr(1200000.0), inr(54600.0), inr(0.0), inr(999.0), inr(100000.0)],
    ['₹12,00,000', '₹54,600', '₹0', '₹999', '₹1,00,000'],
);

echo "\ncontact form validation\n";

$submission = validate_contact_submission([
    'form' => 'Website enquiry',
    'fields' => [
        'Name' => '  Avery Smith  ',
        'Email' => 'avery@example.com',
        'Message' => 'Please contact me.',
        'Company' => 'Example Ltd',
    ],
]);
check(
    'valid enquiry fields are trimmed and retained for the email',
    [$submission['fields']['Name'], $submission['fields']['Company'], $submission['replyTo']],
    ['Avery Smith', 'Example Ltd', 'avery@example.com'],
);

$quote = validate_contact_submission([
    'form' => 'Retainership quote request',
    'fields' => ['Company' => 'Example Ltd', 'Phone' => '1234567890', 'Service' => ['Payroll', 'GST']],
]);
check('repeated service selections are retained', $quote['fields']['Service'], ['Payroll', 'GST']);

$invalidEmailRejected = false;
try {
    validate_contact_submission([
        'form' => 'Website enquiry',
        'fields' => ['Name' => 'Avery', 'Email' => 'not-an-email', 'Message' => 'Hello'],
    ]);
} catch (InvalidArgumentException) {
    $invalidEmailRejected = true;
}
check('invalid email addresses are rejected', [$invalidEmailRejected], [true]);

$unknownFormRejected = false;
try {
    validate_contact_submission(['form' => 'Unknown form', 'fields' => []]);
} catch (InvalidArgumentException) {
    $unknownFormRejected = true;
}
check('unknown forms are rejected', [$unknownFormRejected], [true]);

$previousSmtpHost = getenv('SMTP_HOST');
$previousSmtpPort = getenv('SMTP_PORT');
$previousSmtpPassword = getenv('SMTP_PASSWORD');
putenv('SMTP_HOST=environment.example');
putenv('SMTP_PORT');
putenv('SMTP_PASSWORD=unit-test-only');
$envFile = tempnam(sys_get_temp_dir(), 'onetaxpayroll-');
if ($envFile === false) {
    throw new RuntimeException('Could not create SMTP environment test file.');
}
try {
    file_put_contents($envFile, "SMTP_HOST=file.example\nSMTP_PORT=587\nSMTP_PASSWORD=file-only\n");
    load_smtp_environment($envFile);
    check(
        'server environment overrides private env file values',
        [getenv('SMTP_HOST'), getenv('SMTP_PORT'), getenv('SMTP_PASSWORD')],
        ['environment.example', '587', 'unit-test-only'],
    );
} finally {
    unlink($envFile);
    foreach (['SMTP_HOST' => $previousSmtpHost, 'SMTP_PORT' => $previousSmtpPort, 'SMTP_PASSWORD' => $previousSmtpPassword] as $name => $value) {
        if ($value === false) {
            putenv($name);
        } else {
            putenv($name . '=' . $value);
        }
    }
}

echo "\n{$checks} checks, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
