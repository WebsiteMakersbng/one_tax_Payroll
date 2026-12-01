<?php

declare(strict_types=1);

function load_smtp_environment(?string $path = null): void
{
    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__);
    $path ??= dirname(rtrim($documentRoot, '/\\')) . DIRECTORY_SEPARATOR . '.env';
    if (!file_exists($path)) {
        return;
    }
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('The private SMTP environment file is not readable.');
    }

    $values = parse_ini_file($path, false, INI_SCANNER_RAW);
    if (!is_array($values)) {
        throw new RuntimeException('The private SMTP environment file could not be parsed.');
    }

    foreach (['SMTP_HOST', 'SMTP_PORT', 'SMTP_ENCRYPTION', 'SMTP_USERNAME', 'SMTP_PASSWORD', 'SMTP_USER', 'SMTP_PASS'] as $name) {
        if (getenv($name) === false && isset($values[$name]) && is_string($values[$name])) {
            putenv($name . '=' . $values[$name]);
        }
    }
}

final class SMTPSettings
{
    public function __construct(
        public readonly string $host,
        public readonly int $port,
        public readonly string $encryption,
        public readonly string $username,
        public readonly string $password,
    ) {
    }

    public static function fromEnvironment(): self
    {
        load_smtp_environment();
        $host = getenv('SMTP_HOST') ?: 'smtp.hostinger.com';
        $portValue = getenv('SMTP_PORT') ?: '465';
        $encryption = strtolower(getenv('SMTP_ENCRYPTION') ?: 'ssl');
        $username = getenv('SMTP_USERNAME') ?: (getenv('SMTP_USER') ?: EMAIL);
        $password = getenv('SMTP_PASSWORD');
        if ($password === false || $password === '') {
            $password = getenv('SMTP_PASS');
        }

        if (!ctype_digit($portValue) || (int) $portValue < 1 || (int) $portValue > 65535) {
            throw new RuntimeException('SMTP_PORT must be a valid TCP port.');
        }
        if (!in_array($encryption, ['ssl', 'tls'], true)) {
            throw new RuntimeException('SMTP_ENCRYPTION must be either ssl or tls.');
        }
        if ($username !== EMAIL) {
            throw new RuntimeException('SMTP_USERNAME must match the verified sender address.');
        }
        if ($password === false || $password === '') {
            throw new RuntimeException('SMTP_PASSWORD is not configured.');
        }

        return new self($host, (int) $portValue, $encryption, $username, $password);
    }
}

function send_smtp_email(
    SMTPSettings $settings,
    string $from,
    string $to,
    string $subject,
    string $body,
    ?string $replyTo = null,
): void {
    $transport = $settings->encryption === 'ssl' ? 'ssl://' : 'tcp://';
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'peer_name' => $settings->host,
            'SNI_enabled' => true,
        ],
    ]);

    $socket = @stream_socket_client(
        $transport . $settings->host . ':' . $settings->port,
        $errorCode,
        $errorMessage,
        15,
        STREAM_CLIENT_CONNECT,
        $context,
    );
    if ($socket === false) {
        throw new RuntimeException("SMTP connection failed ({$errorCode}): {$errorMessage}");
    }

    stream_set_timeout($socket, 15);
    try {
        smtp_expect_response($socket, [220]);
        smtp_command($socket, 'EHLO onetaxpayroll.com', [250]);

        if ($settings->encryption === 'tls') {
            smtp_command($socket, 'STARTTLS', [220]);
            if (stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) !== true) {
                throw new RuntimeException('SMTP TLS negotiation failed.');
            }
            smtp_command($socket, 'EHLO onetaxpayroll.com', [250]);
        }

        smtp_command($socket, 'AUTH LOGIN', [334]);
        smtp_command($socket, base64_encode($settings->username), [334]);
        smtp_command($socket, base64_encode($settings->password), [235]);
        smtp_command($socket, "MAIL FROM:<{$from}>", [250]);
        smtp_command($socket, "RCPT TO:<{$to}>", [250, 251]);
        smtp_command($socket, 'DATA', [354]);

        $headers = [
            "From: OneTaxPayroll <{$from}>",
            "To: {$to}",
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'Date: ' . date(DATE_RFC2822),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        if ($replyTo !== null) {
            $headers[] = "Reply-To: {$replyTo}";
        }

        $message = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n");
        $message = preg_replace('/^\./m', '..', $message);
        smtp_write($socket, $message . ".\r\n");
        smtp_expect_response($socket, [250]);
    } finally {
        fclose($socket);
    }
}

function smtp_command($socket, string $command, array $expectedCodes): string
{
    smtp_write($socket, $command . "\r\n");
    return smtp_expect_response($socket, $expectedCodes);
}

function smtp_write($socket, string $data): void
{
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $count = fwrite($socket, substr($data, $written));
        if ($count === false || $count === 0) {
            throw new RuntimeException('SMTP connection closed while writing.');
        }
        $written += $count;
    }
}

function smtp_expect_response($socket, array $expectedCodes): string
{
    $response = '';
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            $metadata = stream_get_meta_data($socket);
            throw new RuntimeException(!empty($metadata['timed_out']) ? 'SMTP server timed out.' : 'SMTP server closed the connection.');
        }
        $response .= $line;
        if (!preg_match('/^(\d{3})([ -])/', $line, $matches)) {
            throw new RuntimeException('SMTP server returned an invalid response.');
        }
        $code = (int) $matches[1];
    } while ($matches[2] === '-');

    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException("SMTP server rejected a command with response code {$code}.");
    }

    return $response;
}
