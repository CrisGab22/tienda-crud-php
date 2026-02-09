<?php $pageTitle = 'Confirmar eliminación'; ?>
<div class="page-header">
    <h1>Confirmar eliminación</h1>
</div>

<div class="card">
    <p>¿Está seguro de que desea eliminar el siguiente producto?</p>
    <p><strong><?= htmlspecialchars($producto->nombre) ?></strong> (ID: <?= $producto->id ?>)</p>
</div>

<div class="confirm-actions">
    <form method="post" action="index.php?controller=producto&action=delete&id=<?= $producto->id ?>">
        <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    </form>
    <a href="index.php?controller=producto&action=index" class="btn btn-secondary">Cancelar</a>
</div>
