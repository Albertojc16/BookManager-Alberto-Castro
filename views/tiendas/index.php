<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$tiendaModel = new Tienda($database->connect());
$tiendas = $tiendaModel->getAll();

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Gestión de tiendas</h1>

<p class="text-secondary">
    Administra las tiendas y puntos de distribución.
</p>

<a href="crear.php" class="btn btn-nuevo mb-3">
    + Nueva tienda
</a>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th>País</th>
                <th>Código postal</th>
                <th>Términos</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($tiendas as $tienda): ?>
                <tr>
                    <td>
                        <span class="codigo-registro">
                            <?= htmlspecialchars($tienda['id_tienda']) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($tienda['nombre_tienda']) ?></td>
                    <td><?= htmlspecialchars($tienda['direcc_tienda']) ?></td>
                    <td><?= htmlspecialchars($tienda['ciudad']) ?></td>
                    <td><?= htmlspecialchars($tienda['estado']) ?></td>
                    <td><?= htmlspecialchars($tienda['pais']) ?></td>
                    <td><?= htmlspecialchars($tienda['cod_postal']) ?></td>
                    <td><?= htmlspecialchars($tienda['terminos']) ?></td>

                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary btn-editar"
                           href="editar.php?id=<?= rawurlencode($tienda['id_tienda']) ?>">
                            Editar
                        </a>

                        <a class="btn btn-sm btn-outline-danger btn-eliminar"
                           href="eliminar.php?id=<?= rawurlencode($tienda['id_tienda']) ?>">
                            Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($tiendas)): ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        No hay tiendas registradas.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>