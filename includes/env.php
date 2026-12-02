<?php
/**
 * Shared environment and configuration helpers.
 * Reads variables from the process environment or a local .env file.
 */

if (!function_exists('app_load_env')) {
    function app_load_env()
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
        if (!is_readable($envPath)) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#') {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $name = trim(substr($trimmed, 0, $pos));
            $value = trim(substr($trimmed, $pos + 1));
            $value = trim($value, "\"'");
            if ($name !== '' && getenv($name) === false) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
            }
        }
    }
}

if (!function_exists('app_env')) {
    function app_env($key, $default = '')
    {
        app_load_env();
        $val = getenv($key);
        if ($val === false || $val === '') {
            return $default;
        }
        return $val;
    }
}

if (!function_exists('app_pdo')) {
    function app_pdo()
    {
        $host = app_env('DB_HOST', 'localhost');
        $name = app_env('DB_NAME', 'projet');
        $user = app_env('DB_USER', 'root');
        $pass = app_env('DB_PASS', '');

        return new PDO(
            "mysql:host=$host;dbname=$name;charset=utf8mb4",
            $user,
            $pass,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            )
        );
    }
}

if (!function_exists('app_configure_mailer')) {
    function app_configure_mailer($mail)
    {
        $mail->isSMTP();
        $mail->Host = app_env('SMTP_HOST', 'smtp.gmail.com');
        $mail->Port = (int) app_env('SMTP_PORT', '587');
        $mail->SMTPSecure = app_env('SMTP_SECURE', 'tls');
        $mail->SMTPAuth = true;
        $mail->Username = app_env('SMTP_USER', '');
        $mail->Password = app_env('SMTP_PASS', '');

        $fromEmail = app_env('SMTP_FROM', $mail->Username);
        $fromName = app_env('SMTP_FROM_NAME', "Ha'Food");
        if ($fromEmail !== '') {
            $mail->setFrom($fromEmail, $fromName);
            $mail->addReplyTo($fromEmail, $fromName);
        }
    }
}
