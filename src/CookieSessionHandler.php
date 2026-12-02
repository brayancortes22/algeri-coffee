<?php
declare(strict_types=1);

/**
 * Manejador de sesiones basado en cookie cifrada y firmada (AES-256-GCM)
 * para entornos serverless stateless como Vercel.
 */
final class CookieSessionHandler implements SessionHandlerInterface
{
    private string $cookieName = 'algeri_sess';
    private string $key;

    public function __construct(string $secret)
    {
        $this->key = hash('sha256', $secret, true);
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string
    {
        $raw = $_COOKIE[$this->cookieName] ?? '';
        if (!is_string($raw) || $raw === '' || !str_contains($raw, '.')) {
            return '';
        }

        $parts = explode('.', $raw, 3);
        if (count($parts) !== 3) {
            return '';
        }

        $iv = base64_decode($parts[0], true);
        $tag = base64_decode($parts[1], true);
        $cipher = base64_decode($parts[2], true);
        if ($iv === false || $tag === false || $cipher === false || strlen($iv) !== 12 || strlen($tag) !== 16) {
            return '';
        }

        $plain = openssl_decrypt($cipher, 'aes-256-gcm', $this->key, OPENSSL_RAW_DATA, $iv, $tag);
        return $plain === false ? '' : $plain;
    }

    public function write(string $id, string $data): bool
    {
        if (headers_sent()) {
            return false;
        }

        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($data, 'aes-256-gcm', $this->key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false) {
            return false;
        }

        $payload = base64_encode($iv) . '.' . base64_encode($tag) . '.' . base64_encode($cipher);
        setcookie($this->cookieName, $payload, [
            'expires' => time() + 7200,
            'path' => '/',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE[$this->cookieName] = $payload;
        return true;
    }

    public function destroy(string $id): bool
    {
        if (!headers_sent()) {
            setcookie($this->cookieName, '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        unset($_COOKIE[$this->cookieName]);
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return 0;
    }
}
