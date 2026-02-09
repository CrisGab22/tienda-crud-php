<?php
$old = $old ?? [];
$errors = $errors ?? [];
$pageTitle = $producto ? 'Editar producto' : 'Nuevo producto';
$actionUrl = $producto
    ? 'index.php?controller=producto&action=update&id=' . $producto->id
    : 'index.php?controller=producto&action=store';
$nombre = $old['nombre'] ?? $producto?->nombre ?? '';
$descripcion = $old['descripcion'] ?? $producto?->descripcion ?? '';
$precio = $old !== [] ? ($old['precio'] ?? '') : ($producto ? (string) $producto->precio : '');
$stock = $old !== [] ? ($old['stock'] ?? '') : ($producto !== null ? (string) $producto->stock : '0');
?>
<div class="page-header">
    <h1><?= $producto ? 'Editar producto' : 'Crear producto' ?></h1>
</div>

<div class="form-card">
    <form method="post" action="<?= htmlspecialchars($actionUrl) ?>">
        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required minlength="3">
            <?php if (!empty($errors['nombre'])): ?>
                <span class="error"><?= htmlspecialchars($errors['nombre']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($descripcion) ?></textarea>
        </div>
        <div class="form-group">
            <label for="precio">Precio *</label>
            <input type="number" id="precio" name="precio" value="<?= htmlspecialchars($precio) ?>" step="0.01" min="0.01" required>
            <?php if (!empty($errors['precio'])): ?>
                <span class="error"><?= htmlspecialchars($errors['precio']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="stock">Stock *</label>
            <input type="number" id="stock" name="stock" value="<?= htmlspecialchars($stock) ?>" min="0" required>
            <?php if (!empty($errors['stock'])): ?>
                <span class="error"><?= htmlspecialchars($errors['stock']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn"><?= $producto ? 'Actualizar' : 'Guardar' ?></button>
            <a href="index.php?controller=producto&action=index" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
