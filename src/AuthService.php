<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Security.php';

/**
 * Servicio de autenticación y autorización por roles (1=Admin, 2=Cliente).
 */
final class AuthService
{
    public const ROLE_ADMIN = 1;
    public const ROLE_CLIENT = 2;

    public static function currentUser(): ?array
    {
        Security::ensureSession();
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        $user = self::currentUser();
        return $user !== null && (int) $user['rolUser'] === self::ROLE_ADMIN;
    }

    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            Security::setFlash('warning', 'Acceso restringido. Inicia sesión como Administrador.');
            Security::redirect('login.php');
        }
    }

    /**
     * Autentica al usuario con contraseña cifrada bcrypt y regenera el ID de sesión.
     */
    public static function login(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return ['ok' => false, 'error' => 'Ingresa un correo válido y tu contraseña.'];
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, nomUser, apeUser, Email, passUser, rolUser FROM usuario WHERE LOWER(Email) = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string) $user['passUser'])) {
            return ['ok' => false, 'error' => 'Correo o contraseña incorrectos.'];
        }

        Security::ensureSession();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nomUser' => (string) $user['nomUser'],
            'apeUser' => (string) $user['apeUser'],
            'Email' => (string) $user['Email'],
            'rolUser' => (int) $user['rolUser'],
        ];

        return ['ok' => true, 'user' => $_SESSION['user']];
    }

    /**
     * Registra un nuevo cliente con rol estándar (rolUser = 2).
     */
    public static function register(string $nombre, string $apellido, string $email, string $password): array
    {
        $nombre = trim($nombre);
        $apellido = trim($apellido);
        $email = strtolower(trim($email));

        if ($nombre === '' || $apellido === '') {
            return ['ok' => false, 'error' => 'Nombre y apellido son obligatorios.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'El correo electrónico no es válido.'];
        }
        if (strlen($password) < 6) {
            return ['ok' => false, 'error' => 'La contraseña debe tener al menos 6 caracteres.'];
        }

        $pdo = Database::getConnection();
        $exists = $pdo->prepare('SELECT id FROM usuario WHERE LOWER(Email) = :email LIMIT 1');
        $exists->execute([':email' => $email]);
        if ($exists->fetchColumn() !== false) {
            return ['ok' => false, 'error' => 'Ya existe una cuenta registrada con ese correo.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO usuario (nomUser, apeUser, Email, passUser, rolUser) VALUES (:nom, :ape, :email, :pass, :rol)'
        );
        $stmt->execute([
            ':nom' => mb_substr($nombre, 0, 60),
            ':ape' => mb_substr($apellido, 0, 60),
            ':email' => mb_substr($email, 0, 120),
            ':pass' => $hash,
            ':rol' => self::ROLE_CLIENT,
        ]);

        return self::login($email, $password);
    }

    public static function logout(): void
    {
        Security::ensureSession();
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
