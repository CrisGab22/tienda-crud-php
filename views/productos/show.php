<?php $pageTitle = 'Detalle'; ?>
<div class="page-header">
    <h1>Detalle del producto</h1>
</div>

<div class="card">
    <p><strong>ID:</strong> <?= $producto->id ?></p>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($producto->nombre) ?></p>
    <p><strong>Descripción:</strong></p>
    <p><?= nl2br(htmlspecialchars($producto->descripcion)) ?: '—' ?></p>
    <p><strong>Precio:</strong> <?= number_format($producto->precio, 2) ?> €</p>
    <p><strong>Stock:</strong> <?= $producto->stock ?></p>
    <p><strong>Fecha creación:</strong> <?= htmlspecialchars($producto->created_at) ?></p>
</div>

<div class="form-actions">
    <a href="index.php?controller=producto&action=edit&id=<?= $producto->id ?>" class="btn">Editar</a>
    <a href="index.php?controller=producto&action=confirmDelete&id=<?= $producto->id ?>" class="btn btn-danger">Eliminar</a>
    <a href="index.php?controller=producto&action=index" class="btn btn-secondary">Volver al listado</a>
</div>
