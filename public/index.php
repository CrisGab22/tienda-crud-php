<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/Producto.php';
require_once dirname(__DIR__) . '/controllers/ProductoController.php';

$controller = $_GET['controller'] ?? 'producto';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($controller !== 'producto') {
    header('Location: index.php?controller=producto&action=index');
    exit;
}

$productoController = new ProductoController();
$productoController->run($action, $id);
