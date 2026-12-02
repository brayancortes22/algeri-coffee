<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/CartService.php';
require_once __DIR__ . '/AuthService.php';

/**
 * Gestión transaccional de pedidos, reportes de ventas y enlace a WhatsApp.
 */
final class OrderService
{
    private const GUEST_USER_ID = 2;

    /**
     * Registra un pedido y su detalle en una transacción atómica PDO.
     */
    public static function createFromCart(string $customerName = '', string $channel = 'Web'): array
    {
        $items = CartService::items();
        if ($items === []) {
            return ['ok' => false, 'error' => 'El carrito está vacío.'];
        }

        $pdo = Database::getConnection();
        $user = AuthService::currentUser();
        $userId = $user !== null ? (int) $user['id'] : self::GUEST_USER_ID;
        $displayCustomer = trim($customerName) !== ''
            ? mb_substr(trim($customerName), 0, 100)
            : ($user !== null ? ($user['nomUser'] . ' ' . $user['apeUser']) : 'Cliente Invitado');

        // Recalcular total desde precios actuales en BD para integridad financiera
        $verifiedItems = [];
        $grandTotal = 0;
        foreach ($items as $item) {
            $product = ProductRepository::findById((int) $item['id']);
            if (!$product) {
                continue;
            }
            $qty = max(1, (int) $item['cantidad']);
            $unitPrice = (int) $product['valProducto'];
            $subTotal = $unitPrice * $qty;
            $grandTotal += $subTotal;
            $verifiedItems[] = [
                'id' => (int) $product['id'],
                'nombre' => (string) $product['nomProducto'],
                'precio' => $unitPrice,
                'cantidad' => $qty,
                'subTotal' => $subTotal,
            ];
        }

        if ($verifiedItems === []) {
            return ['ok' => false, 'error' => 'Ninguno de los productos del carrito está disponible.'];
        }

        $pdo->beginTransaction();
        try {
            $stmtOrder = $pdo->prepare(
                'INSERT INTO pedidos (idUser, Total, cliente_nombre, canal, estado) VALUES (:uid, :total, :cname, :canal, :estado)'
            );
            $stmtOrder->execute([
                ':uid' => $userId,
                ':total' => $grandTotal,
                ':cname' => $displayCustomer,
                ':canal' => $channel,
                ':estado' => 'Pendiente',
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $stmtDetail = $pdo->prepare(
                'INSERT INTO detalle_pedidos (idPedido, idProducto, cantidad, subTotal) VALUES (:pid, :prodId, :qty, :sub)'
            );
            foreach ($verifiedItems as $line) {
                $stmtDetail->execute([
                    ':pid' => $orderId,
                    ':prodId' => $line['id'],
                    ':qty' => $line['cantidad'],
                    ':sub' => $line['subTotal'],
                ]);
            }

            $pdo->commit();
            $waUrl = self::buildWhatsAppUrl($verifiedItems, $grandTotal, $orderId, $displayCustomer);
            CartService::clear();

            return [
                'ok' => true,
                'order_id' => $orderId,
                'total' => $grandTotal,
                'whatsapp_url' => $waUrl,
                'items' => $verifiedItems,
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'No se pudo registrar el pedido. Intenta de nuevo.'];
        }
    }

    public static function buildWhatsAppUrl(array $items, int $total, ?int $orderId = null, string $customer = ''): string
    {
        $cfg = appConfig()['business'];
        $lines = ['Hola *Algeri Coffee*, quiero confirmar mi pedido:'];
        if ($orderId !== null) {
            $lines[] = "Pedido #{$orderId}";
        }
        if (trim($customer) !== '') {
            $lines[] = 'Cliente: ' . trim($customer);
        }
        $lines[] = '---';
        foreach ($items as $item) {
            $qty = (int) $item['cantidad'];
            $price = (int) ($item['precio'] ?? 0);
            $sub = $price * $qty;
            $lines[] = "• {$item['nombre']} x{$qty} ($" . number_format($sub, 0, ',', '.') . ')';
        }
        $lines[] = '---';
        $lines[] = '*Total: $' . number_format($total, 0, ',', '.') . ' COP*';

        return 'https://wa.me/' . $cfg['whatsapp'] . '?text=' . rawurlencode(implode("\n", $lines));
    }

    public static function getSalesReport(): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT p.id, p.Fecha, p.Total, p.cliente_nombre, p.canal, p.estado, '
            . 'u.nomUser, u.apeUser, u.Email, COUNT(d.id) AS total_lineas, SUM(d.cantidad) AS total_unidades '
            . 'FROM pedidos p '
            . 'INNER JOIN usuario u ON u.id = p.idUser '
            . 'LEFT JOIN detalle_pedidos d ON d.idPedido = p.id '
            . 'GROUP BY p.id, p.Fecha, p.Total, p.cliente_nombre, p.canal, p.estado, u.nomUser, u.apeUser, u.Email '
            . 'ORDER BY p.id DESC';
        $orders = $pdo->query($sql)->fetchAll();

        $detailStmt = $pdo->prepare(
            'SELECT pr.nomProducto, pr.valProducto, d.cantidad, d.subTotal '
            . 'FROM detalle_pedidos d '
            . 'INNER JOIN productos pr ON pr.id = d.idProducto '
            . 'WHERE d.idPedido = :pid'
        );
        foreach ($orders as &$order) {
            $detailStmt->execute([':pid' => (int) $order['id']]);
            $order['detalles'] = $detailStmt->fetchAll();
        }
        unset($order);

        return $orders;
    }
}
