<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Security.php';
require_once __DIR__ . '/src/AuthService.php';

AuthService::logout();
Security::setFlash('info', 'Has cerrado sesión correctamente.');
Security::redirect('index.php');
