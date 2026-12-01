<?php

declare(strict_types=1);

function validate_contact_submission(array $payload): array
{
    $schemas = [
        'Website enquiry' => [
            'Name' => [true, 160, false],
            'Company' => [false, 200, false],
            'Email' => [true, 254, false],
            'Phone' => [false, 40, false],
            'Topic' => [false, 200, false],
            'Message' => [true, 5000, false],
        ],
        'Retainership quote request' => [
            'Company' => [true, 200, false],
            'Phone' => [true, 40, false],
            'Headcount' => [false, 80, false],
            'Service' => [false, 200, true],
        ],
        'CA consultation request' => [
            'Name' => [true, 160, false],
            'Email' => [true, 254, false],
            'Preferred slot' => [true, 40, false],
        ],
    ];

    $form = $payload['form'] ?? null;
    $submittedFields = $payload['fields'] ?? null;
    if (!is_string($form) || !isset($schemas[$form]) || !is_array($submittedFields)) {
        throw new InvalidArgumentException('This form submission is invalid. Please check the form and try again.');
    }

    $schema = $schemas[$form];
    $fields = [];
    foreach ($submittedFields as $name => $value) {
        if (!is_string($name) || !isset($schema[$name])) {
            throw new InvalidArgumentException('This form submission is invalid. Please check the form and try again.');
        }

        [$required, $maxLength, $multiple] = $schema[$name];
        $values = $multiple && is_array($value) ? $value : [$value];
        if (($multiple && count($values) > 12) || (!$multiple && count($values) !== 1)) {
            throw new InvalidArgumentException('This form submission is invalid. Please check the form and try again.');
        }

        $normalized = [];
        foreach ($values as $item) {
            if (!is_string($item) || strlen($item) > $maxLength) {
                throw new InvalidArgumentException('One of the submitted values is too long or invalid.');
            }
            $normalized[] = trim($item);
        }

        if ($multiple) {
            $fields[$name] = array_values(array_filter($normalized, static fn (string $item): bool => $item !== ''));
        } else {
            $fields[$name] = $normalized[0];
        }
    }

    foreach ($schema as $name => [$required]) {
        $value = $fields[$name] ?? ($schema[$name][2] ? [] : '');
        if ($required && ($value === '' || $value === [])) {
            throw new InvalidArgumentException('Please complete all required fields and try again.');
        }
    }

    if (isset($fields['Email']) && $fields['Email'] !== '' && filter_var($fields['Email'], FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('Please enter a valid email address.');
    }

    return [
        'form' => $form,
        'fields' => $fields,
        'replyTo' => $fields['Email'] ?? null,
    ];
}

function handle_contact_request(): never
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        contact_json_response(405, ['message' => 'This endpoint only accepts form submissions.']);
    }
    if (!str_contains(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
        contact_json_response(415, ['message' => 'This form submission has an unsupported format.']);
    }
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) {
        contact_json_response(413, ['message' => 'This submission is too large. Please shorten your message and try again.']);
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || strlen($raw) > 20000) {
        contact_json_response(413, ['message' => 'This submission is too large. Please shorten your message and try again.']);
    }

    try {
        $payload = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($payload)) {
            throw new InvalidArgumentException('This form submission is invalid. Please check the form and try again.');
        }
        $submission = validate_contact_submission($payload);
    } catch (JsonException | InvalidArgumentException $error) {
        contact_json_response(422, ['message' => $error->getMessage()]);
    }

    try {
        $body = "New {$submission['form']} received from the OneTaxPayroll website.\n\n";
        foreach ($submission['fields'] as $name => $value) {
            $text = is_array($value) ? implode(', ', $value) : $value;
            $body .= "{$name}: {$text}\n";
        }
        send_smtp_email(
            SMTPSettings::fromEnvironment(),
            EMAIL,
            EMAIL,
            'OneTaxPayroll - ' . $submission['form'],
            $body,
            $submission['replyTo'],
        );
    } catch (RuntimeException $error) {
        error_log('Contact form email failed: ' . $error->getMessage());
        contact_json_response(503, ['message' => 'We could not send your message right now. Please try again or email support@onetaxpayroll.com.']);
    }

    contact_json_response(200, ['message' => 'Thank you. Your message has been sent to our team.']);
}

function contact_json_response(int $status, array $response): never
{
    http_response_code($status);
    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
