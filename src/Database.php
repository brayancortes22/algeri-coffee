<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';

/**
 * Proveedor de conexión PDO único con soporte MySQL 8/MariaDB y SQLite portable.
 */
final class Database
{
    private static ?PDO $pdo = null;

    /**
     * Retorna una instancia PDO configurada con excepciones y FETCH_ASSOC.
     */
    public static function getConnection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $cfg = appConfig()['db'];
        if ($cfg['driver'] === 'mysql') {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $cfg['host'],
                $cfg['port'],
                $cfg['name']
            );
            self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return self::$pdo;
        }

        $sqlitePath = $cfg['sqlite_path'];
        $dir = dirname($sqlitePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        self::$pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        self::$pdo->exec('PRAGMA foreign_keys = ON;');
        self::bootstrapSqliteIfEmpty(self::$pdo);

        return self::$pdo;
    }

    /**
     * Inicializa el esquema y datos semilla de SQLite la primera vez que arranca.
     */
    private static function bootstrapSqliteIfEmpty(PDO $pdo): void
    {
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='productos'");
        if ($stmt && $stmt->fetchColumn() !== false) {
            return;
        }

        $schemaFile = dirname(__DIR__) . '/database/schema.sqlite.sql';
        $sql = file_get_contents($schemaFile);
        if ($sql === false) {
            throw new RuntimeException('No se pudo leer database/schema.sqlite.sql');
        }
        $pdo->exec($sql);
    }
}
