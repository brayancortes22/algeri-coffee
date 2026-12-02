<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

/**
 * Repositorio PDO para lectura, búsqueda, alta y baja de productos.
 */
final class ProductRepository
{
    public static function all(string $search = '', string $category = ''): array
    {
        $pdo = Database::getConnection();
        $where = [];
        $params = [];

        if (trim($search) !== '') {
            $where[] = '(LOWER(nomProducto) LIKE :q OR LOWER(Description) LIKE :q)';
            $params[':q'] = '%' . strtolower(trim($search)) . '%';
        }

        if (trim($category) !== '') {
            $where[] = 'categoria = :cat';
            $params[':cat'] = trim($category);
        }

        $sql = 'SELECT id, nomProducto, valProducto, Description, Imagen, categoria FROM productos';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY id ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function categories(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT DISTINCT categoria FROM productos ORDER BY categoria ASC');
        return $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
    }

    public static function featured(int $limit = 3): array
    {
        $items = self::all();
        if (count($items) <= $limit) {
            return $items;
        }
        // Priorizamos productos con fotografía propia y orden estable
        $preferredIds = [18, 15, 8, 13, 16, 17];
        $picked = [];
        foreach ($items as $item) {
            if (in_array((int) $item['id'], $preferredIds, true)) {
                $picked[] = $item;
            }
        }
        return array_slice($picked !== [] ? $picked : $items, 0, $limit);
    }

    public static function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, nomProducto, valProducto, Description, Imagen, categoria FROM productos WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, int $price, string $description, string $imagePath, string $category): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO productos (nomProducto, valProducto, Description, Imagen, categoria) VALUES (:nom, :val, :desc, :img, :cat)'
        );
        $stmt->execute([
            ':nom' => mb_substr(trim($name), 0, 100),
            ':val' => $price,
            ':desc' => trim($description),
            ':img' => mb_substr(trim($imagePath), 0, 255),
            ':cat' => mb_substr(trim($category), 0, 50),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): bool
    {
        $product = self::findById($id);
        if (!$product) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM productos WHERE id = :id');
        $deleted = $stmt->execute([':id' => $id]);

        // Solo elimina archivos subidos dinámicamente
        $imgPath = (string) $product['Imagen'];
        $cfg = appConfig();
        if ($deleted && (str_starts_with($imgPath, 'uploads/productos/') || str_starts_with($imgPath, 'tmp-uploads/'))) {
            $full = $cfg['uploads']['dir_path'] . DIRECTORY_SEPARATOR . basename($imgPath);
            if (is_file($full)) {
                @unlink($full);
            }
        }

        return $deleted;
    }
}
