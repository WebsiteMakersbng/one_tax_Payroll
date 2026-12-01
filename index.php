<?php

declare(strict_types=1);

// PHP's built-in server hands every request to this router; let it serve real files itself.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
    if (is_file($file)) {
        return false;
    }
}

require __DIR__ . '/src/tax.php';
require __DIR__ . '/src/helpers.php';

// The site used hash routes (#/services/payroll). Real URLs are /services/payroll,
// and the old hashes still land on the right page because the JS rewrites them.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');

define('BASE', $scriptDir === '/' ? '' : $scriptDir);
define('PATH', rtrim(substr($path, strlen(BASE)), '/') ?: '/');

$data = require __DIR__ . '/src/data.php';
$content = require __DIR__ . '/src/content.php';

$appServices = $data['appServices'];
$tdsMasterChart2027 = $data['tdsMasterChart2027'];
$GLOBALS['appServices'] = $appServices;
$GLOBALS['tdsMasterChart2027'] = $tdsMasterChart2027;
$GLOBALS['content'] = $content;

define('APP_ROOT', __DIR__);

if (PATH === '/api/contact') {
    require APP_ROOT . '/src/smtp.php';
    require APP_ROOT . '/src/contact.php';
    handle_contact_request();
}

$parts = array_values(array_filter(explode('/', PATH), static fn ($p) => $p !== ''));
$page = $parts[0] ?? 'home';
$slug = $parts[1] ?? null;

$service = null;
$status = 200;
$view = null;
$title = null;

switch ($page) {
    case '':
    case 'home':
        $view = 'home';
        break;
    case 'services':
        if ($slug === null) {
            $view = 'services';
            break;
        }
        $service = service_by_id($appServices, $slug);
        if ($service === null) {
            $status = 404;
            $view = 'not-found';
            break;
        }
        $view = 'service';
        $title = $service['title'];
        break;
    case 'tds':
        $view = 'tds';
        break;
    case 'calculator':
        $view = 'calculator';
        break;
    case 'about':
        $view = 'about';
        break;
    case 'contact':
        $view = 'contact';
        break;
    default:
        $status = 404;
        $view = 'not-found';
}

http_response_code($status);

define('PAGE', $view);

$GLOBALS['service'] = $service;
$GLOBALS['title'] = $title;

require APP_ROOT . '/views/layout.php';
