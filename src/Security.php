<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once __DIR__ . '/CookieSessionHandler.php';

/**
 * Utilidades de seguridad: sesión segura, CSRF, Honeypot, escape XSS y rate limit.
 */
final class Security
{
    public static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $cfg = appConfig();
            if ($cfg['is_serverless'] && PHP_SAPI !== 'cli') {
                if (ob_get_level() === 0) {
                    ob_start();
                }
                session_set_save_handler(new CookieSessionHandler($cfg['app_key']), true);
            }
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        self::ensureSession();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::e(self::csrfToken());
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }

    /**
     * Renderiza campo trampa invisible para bloquear bots automatizados.
     */
    public static function honeypotField(): string
    {
        return '<div class="hp-trap" aria-hidden="true">'
            . '<label for="website_url">Sitio web</label>'
            . '<input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off" value="">'
            . '</div>';
    }

    /**
     * Valida que el formulario sea legítimo (CSRF + Honeypot vacío + Rate limit opcional).
     */
    public static function guardPostRequest(string $bucket = 'mutation', int $maxAttempts = 40, int $windowSec = 60): void
    {
        self::ensureSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        $hp = trim((string) ($_POST['website_url'] ?? ''));
        if ($hp !== '') {
            http_response_code(400);
            exit('Solicitud rechazada.');
        }

        $token = (string) ($_POST['_csrf_token'] ?? '');
        $expected = (string) ($_SESSION['_csrf_token'] ?? '');
        if ($token === '' || $expected === '' || !hash_equals($expected, $token)) {
            http_response_code(403);
            exit('Token de seguridad inválido o expirado. Recarga la página e intenta de nuevo.');
        }

        if (!self::checkRateLimit($bucket, $maxAttempts, $windowSec)) {
            http_response_code(429);
            exit('Demasiadas solicitudes. Espera unos segundos e intenta nuevamente.');
        }
    }

    public static function checkRateLimit(string $bucket, int $maxAttempts, int $windowSec): bool
    {
        self::ensureSession();
        $now = time();
        $records = $_SESSION['_rate_limits'][$bucket] ?? [];
        $records = array_values(array_filter($records, static fn(int $ts): bool => ($now - $ts) < $windowSec));

        if (count($records) >= $maxAttempts) {
            $_SESSION['_rate_limits'][$bucket] = $records;
            return false;
        }

        $records[] = $now;
        $_SESSION['_rate_limits'][$bucket] = $records;
        return true;
    }

    public static function setFlash(string $type, string $message): void
    {
        self::ensureSession();
        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }

    public static function pullFlash(): ?array
    {
        self::ensureSession();
        if (empty($_SESSION['_flash'])) {
            return null;
        }
        $flash = $_SESSION['_flash'];
        unset($_SESSION['_flash']);
        return $flash;
    }

    public static function redirect(string $path): never
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        header('Location: ' . $path);
        exit;
    }
}
