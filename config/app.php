<?php
declare(strict_types=1);

/**
 * Carga variables desde .env si existe y retorna la configuración centralizada.
 */
function loadEnvFile(string $envPath): void
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }
}

/**
 * Lee una variable de entorno con valor por defecto seguro.
 */
function envValue(string $key, string $default = ''): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : (string) $value;
}

/**
 * Retorna la configuración global de la aplicación sin valores quemados.
 */
function appConfig(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $rootPath = dirname(__DIR__);
    loadEnvFile($rootPath . DIRECTORY_SEPARATOR . '.env');
    $isServerless = envValue('VERCEL', '') !== '';
    $defaultSqlite = $isServerless
        ? sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'algericoffee.sqlite'
        : $rootPath . DIRECTORY_SEPARATOR . str_replace(
            ['/', '\\'],
            DIRECTORY_SEPARATOR,
            envValue('DB_SQLITE_PATH', 'database/algericoffee.sqlite')
        );
    $uploadDirPath = $isServerless
        ? sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'algeri_uploads'
        : $rootPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'productos';

    $config = [
        'app_name' => envValue('APP_NAME', 'Algeri Coffee'),
        'app_env' => envValue('APP_ENV', 'local'),
        'app_key' => envValue('APP_KEY', 'algeri-coffee-sena-2023-session-key'),
        'app_url' => envValue('APP_URL', 'http://localhost:8088'),
        'is_serverless' => $isServerless,
        'root_path' => $rootPath,
        'db' => [
            'driver' => strtolower(envValue('DB_DRIVER', 'sqlite')),
            'host' => envValue('DB_HOST', '127.0.0.1'),
            'port' => envValue('DB_PORT', '3306'),
            'name' => envValue('DB_NAME', 'algericoffee'),
            'user' => envValue('DB_USER', 'root'),
            'pass' => envValue('DB_PASS', ''),
            'sqlite_path' => $defaultSqlite,
        ],
        'business' => [
            'name' => 'Algeri Coffee',
            'location' => 'Algeciras, Huila - Colombia',
            'whatsapp' => preg_replace('/\D+/', '', envValue('WHATSAPP_NUMBER', '573182125475')),
            'facebook' => 'https://www.facebook.com/algeri.coffee.3',
            'instagram' => 'https://www.instagram.com/algericoffee/',
            'currency_symbol' => '$',
        ],
        'uploads' => [
            'dir_path' => $uploadDirPath,
            'dir_relative' => $isServerless ? 'tmp-uploads' : 'uploads/productos',
            'max_bytes' => (int) envValue('UPLOAD_MAX_BYTES', '2097152'),
            'allowed_mimes' => [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ],
        ],
    ];

    return $config;
}
