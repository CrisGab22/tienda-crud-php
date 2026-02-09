<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos<?= isset($pageTitle) ? ' - ' . htmlspecialchars($pageTitle) : '' ?></title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<div class="app-wrap">
    <nav class="nav">
        <a href="index.php?controller=producto&action=index" class="nav-brand">Catálogo</a>
        <a href="index.php?controller=producto&action=index">Listado</a>
        <a href="index.php?controller=producto&action=create">Nuevo producto</a>
    </nav>
