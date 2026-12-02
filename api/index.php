<?php
declare(strict_types=1);

// Enrutador serverless para Vercel PHP (mantiene compatibilidad con ejecución local)
if (ob_get_level() === 0) {
    ob_start();
}
$rootDir = dirname(__DIR__);
chdir($rootDir);

$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$path = (string) (parse_url($requestUri, PHP_URL_PATH) ?: '/');
$path = '/' . ltrim($path, '/');

// Servir archivos subidos temporalmente en /tmp cuando corre en Vercel
if (str_starts_with($path, '/tmp-uploads/')) {
    $file = basename($path);
    if (!preg_match('/^prod_[a-f0-9]{16}\.(jpg|png|webp)$/', $file)) {
        http_response_code(404);
        exit('Archivo no encontrado.');
    }
    $full = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'algeri_uploads' . DIRECTORY_SEPARATOR . $file;
    if (!is_file($full)) {
        http_response_code(404);
        exit('Archivo no encontrado.');
    }
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $mimeMap = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    header('Content-Type: ' . ($mimeMap[$ext] ?? 'application/octet-stream'));
    readfile($full);
    exit;
}

$routes = [
    '/' => 'index.php',
    '/index.php' => 'index.php',
    '/productos.php' => 'productos.php',
    '/carrito.php' => 'carrito.php',
    '/mostrarcarrito.php' => 'mostrarcarrito.php',
    '/cargar.php' => 'cargar.php',
    '/login.php' => 'login.php',
    '/logout.php' => 'logout.php',
    '/reporte.php' => 'reporte.php',
];

if (!isset($routes[$path])) {
    http_response_code(404);
    exit('Página no encontrada.');
}

$_SERVER['SCRIPT_NAME'] = '/' . $routes[$path];
require $rootDir . DIRECTORY_SEPARATOR . $routes[$path];
