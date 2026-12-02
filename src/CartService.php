<?php
declare(strict_types=1);

require_once __DIR__ . '/ProductRepository.php';
require_once __DIR__ . '/Security.php';

/**
 * Servicio del carrito de compras en sesión validando precios directamente desde la BD.
 */
final class CartService
{
    public static function items(): array
    {
        Security::ensureSession();
        return $_SESSION['carrito'] ?? [];
    }

    public static function count(): int
    {
        $totalQty = 0;
        foreach (self::items() as $item) {
            $totalQty += (int) $item['cantidad'];
        }
        return $totalQty;
    }

    public static function total(): int
    {
        $total = 0;
        foreach (self::items() as $item) {
            $total += ((int) $item['precio']) * ((int) $item['cantidad']);
        }
        return $total;
    }

    /**
     * Agrega un producto validado contra la base de datos y acumula cantidad si ya existe.
     */
    public static function add(int $productId, int $quantity = 1): array
    {
        Security::ensureSession();
        $quantity = max(1, min(50, $quantity));
        $product = ProductRepository::findById($productId);

        if (!$product) {
            return ['ok' => false, 'error' => 'El producto seleccionado no existe.'];
        }

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        if (isset($_SESSION['carrito'][$productId])) {
            $newQty = min(50, (int) $_SESSION['carrito'][$productId]['cantidad'] + $quantity);
            $_SESSION['carrito'][$productId]['cantidad'] = $newQty;
        } else {
            $_SESSION['carrito'][$productId] = [
                'id' => (int) $product['id'],
                'nombre' => (string) $product['nomProducto'],
                'precio' => (int) $product['valProducto'],
                'imagen' => (string) $product['Imagen'],
                'cantidad' => $quantity,
            ];
        }

        return ['ok' => true, 'product' => $product];
    }

    public static function updateQuantity(int $productId, int $quantity): void
    {
        Security::ensureSession();
        if (!isset($_SESSION['carrito'][$productId])) {
            return;
        }
        if ($quantity <= 0) {
            unset($_SESSION['carrito'][$productId]);
            return;
        }
        $_SESSION['carrito'][$productId]['cantidad'] = min(50, $quantity);
    }

    public static function remove(int $productId): void
    {
        Security::ensureSession();
        unset($_SESSION['carrito'][$productId]);
    }

    public static function clear(): void
    {
        Security::ensureSession();
        unset($_SESSION['carrito']);
    }
}
