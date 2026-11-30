<?php

declare(strict_types=1);

const SITE_NAME = 'OneTaxPayroll';
const EMAIL = 'support@onetaxpayroll.com';
const PHONE = '+91 98765 43210';
const TEL = 'tel:+919876543210';

const NAV = [
    ['/services', 'Services'],
    ['/tds', 'TDS chart'],
    ['/calculator', 'Calculator'],
    ['/about', 'About'],
    ['/contact', 'Contact'],
];

const QUOTE_SERVICES = [
    'End-to-End Payroll', 'Billing & E-Invoicing', 'TDS/TCS Compliance (IT Act 2025)', 'Income Tax Returns',
    'EPFO Payroll', 'GST Full Suite', 'Bookkeeping & BRS', 'ESIC Filings',
    'Professional Tax', 'FSSAI Food License', 'Trademark Application', 'MSME Registration',
];

/** Escape for HTML text and attribute contexts. */
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Short service name, matching the original `title.split(" (")[0]`. */
function short_title(string $title): string
{
    return explode(' (', $title)[0];
}

function asset(string $path): string
{
    return h(BASE . '/assets/' . ltrim($path, '/'));
}

function url(string $path = '/'): string
{
    return h(BASE . $path);
}

function is_active(string $href): bool
{
    return $href === PATH;
}

/** Renders views/partials/{name}.php with the given variables. */
function partial(string $name, array $vars = []): void
{
    extract($vars);
    require APP_ROOT . '/views/partials/' . $name . '.php';
}

function service_by_id(array $services, ?string $id): ?array
{
    foreach ($services as $service) {
        if ($service['id'] === $id) {
            return $service;
        }
    }
    return null;
}

function documents_of(array $service): array
{
    $all = [];
    foreach ($service['subservices'] as $sub) {
        foreach ($sub['docs'] as $doc) {
            if (is_string($doc)) {
                $all[] = $doc;
            } else {
                foreach ($doc['items'] as $item) {
                    $all[] = $item;
                }
            }
        }
    }
    return array_values(array_unique($all));
}

/** Ordinal suffix as in the original: 1st, 2nd, 3rd, 11th..13th, else th. */
function ordinal(string $n): string
{
    $special = ['11', '12', '13'];
    $last = substr($n, -1);
    $suffix = in_array($n, $special, true) ? 'th' : (['1' => 'st', '2' => 'nd', '3' => 'rd'][$last] ?? 'th');
    return $n . $suffix;
}

/** Body class hook so the JS knows which page it is on. */
function page_key(): string
{
    if (PAGE === 'service') {
        return 'service';
    }
    return PAGE;
}
