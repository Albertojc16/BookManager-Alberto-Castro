<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$tituloModel = new Titulo($database->connect());
$titulos = $tituloModel->getAll();

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Gestión de títulos</h1>

<p class="text-secondary">
    Administra el catálogo de libros de la librería.
</p>

<a href="crear.php" class="btn btn-nuevo mb-3">
    + Nuevo título
</a>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">

        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Editorial</th>
                <th>Precio</th>
                <th>Avance</th>
                <th>Ventas</th>
                <th>Publicación</th>
                <th>Contrato</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($titulos as $libro): ?>
                <tr>

                    <td>
                        <span class="codigo-registro">
                            <?= htmlspecialchars($libro['id_titulo']) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($libro['titulo']) ?></td>

                    <td><?= htmlspecialchars($libro['tipo']) ?></td>

                    <td>
                        <?= htmlspecialchars($libro['nombre_pub'] ?? 'Sin editorial') ?>
                    </td>

                    <td class="text-nowrap">
                        <?= $libro['precio'] === null
                            ? 'Sin precio'
                            : '$' . number_format((float) $libro['precio'], 2) ?>
                    </td>

                    <td class="text-nowrap">
                        <?= $libro['avance'] === null
                            ? '—'
                            : '$' . number_format((float) $libro['avance'], 2) ?>
                    </td>

                    <td><?= htmlspecialchars((string) ($libro['total_ventas'] ?? '—')) ?></td>

                    <td class="text-nowrap">
                        <?= htmlspecialchars(substr($libro['fecha_pub'], 0, 10)) ?>
                    </td>

                    <td>
                        <?php if ($libro['contrato'] === '1'): ?>
                            <span class="badge bg-success">Sí</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">No</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-nowrap">

                        <a class="btn btn-sm btn-outline-primary btn-editar"
                           href="editar.php?id=<?= rawurlencode($libro['id_titulo']) ?>">
                            Editar
                        </a>

                        <a class="btn btn-sm btn-outline-danger btn-eliminar"
                           href="eliminar.php?id=<?= rawurlencode($libro['id_titulo']) ?>">
                            Eliminar
                        </a>

                    </td>

                </tr>
            <?php endforeach; ?>

            <?php if (empty($titulos)): ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        No hay títulos registrados.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>

    </table>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>