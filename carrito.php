<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Security.php';
require_once __DIR__ . '/src/CartService.php';
require_once __DIR__ . '/src/OrderService.php';

Security::guardPostRequest('cart_action', 60, 60);

$action = (string) ($_POST['action'] ?? '');
$returnTo = (string) ($_POST['return_to'] ?? 'mostrarcarrito.php');

// Solo permitir redirecciones locales relativas para evitar open-redirect
if (!in_array(strtok($returnTo, '?'), ['index.php', 'productos.php', 'mostrarcarrito.php'], true)) {
    $returnTo = 'mostrarcarrito.php';
}

switch ($action) {
    case 'add':
        $productId = (int) ($_POST['producto_id'] ?? 0);
        $quantity = (int) ($_POST['cantidad'] ?? 1);
        $res = CartService::add($productId, $quantity);
        if ($res['ok']) {
            Security::setFlash('success', 'Agregaste "' . $res['product']['nomProducto'] . '" al carrito.');
        } else {
            Security::setFlash('danger', $res['error']);
        }
        Security::redirect($returnTo);

    case 'update':
        $productId = (int) ($_POST['producto_id'] ?? 0);
        $quantity = (int) ($_POST['cantidad'] ?? 1);
        CartService::updateQuantity($productId, $quantity);
        Security::setFlash('info', 'Cantidad actualizada en tu carrito.');
        Security::redirect('mostrarcarrito.php');

    case 'remove':
        $productId = (int) ($_POST['producto_id'] ?? 0);
        CartService::remove($productId);
        Security::setFlash('warning', 'Producto eliminado del carrito.');
        Security::redirect('mostrarcarrito.php');

    case 'clear':
        CartService::clear();
        Security::setFlash('info', 'Carrito vaciado.');
        Security::redirect('mostrarcarrito.php');

    case 'checkout':
        $customerName = (string) ($_POST['cliente_nombre'] ?? '');
        $res = OrderService::createFromCart($customerName, 'WhatsApp');
        if ($res['ok']) {
            $_SESSION['last_order'] = $res;
            Security::setFlash('success', 'Pedido #' . $res['order_id'] . ' registrado correctamente.');
        } else {
            Security::setFlash('danger', $res['error']);
        }
        Security::redirect('mostrarcarrito.php');

    default:
        Security::setFlash('danger', 'Acción de carrito no reconocida.');
        Security::redirect('mostrarcarrito.php');
}
