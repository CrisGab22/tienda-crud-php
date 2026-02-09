<?php $pageTitle = 'Listado'; ?>
<div class="page-header">
    <h1>Catálogo de Productos</h1>
</div>

<?php if (!empty($_GET['created'])): ?>
    <div class="alert alert-success">Producto creado correctamente.</div>
<?php endif; ?>
<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">Producto actualizado correctamente.</div>
<?php endif; ?>
<?php if (!empty($_GET['deleted'])): ?>
    <div class="alert alert-success">Producto eliminado correctamente.</div>
<?php endif; ?>

<p class="mb-1"><a href="index.php?controller=producto&action=create" class="btn">Crear producto</a></p>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr class="empty-row"><td colspan="5">No hay productos. <a href="index.php?controller=producto&action=create">Crear el primero</a>.</td></tr>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $p->id) ?></td>
                        <td><?= htmlspecialchars($p->nombre) ?></td>
                        <td><?= number_format($p->precio, 2) ?> €</td>
                        <td><?= $p->stock ?></td>
                        <td class="actions">
                            <a href="index.php?controller=producto&action=show&id=<?= $p->id ?>" class="btn btn-secondary">Ver</a>
                            <a href="index.php?controller=producto&action=edit&id=<?= $p->id ?>" class="btn">Editar</a>
                            <a href="index.php?controller=producto&action=confirmDelete&id=<?= $p->id ?>" class="btn btn-danger">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
