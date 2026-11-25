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

<h1>Tiendas</h1>
<a href="crear.php" class="btn btn-primary mb-3">Nueva tienda</a>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tiendas as $tienda): ?>
                <td>
    <a class="btn btn-sm btn-outline-primary"
       href="editar.php?id=<?= (int) $tienda['id_tienda'] ?>">Editar</a>
</td>
<a class="btn btn-sm btn-outline-danger"
   href="eliminar.php?id=<?= (int) $tienda['id_tienda'] ?>">Eliminar</a>
                <tr>
                    <td><?= (int) $tienda['id_tienda'] ?></td>
                    <td><?= htmlspecialchars($tienda['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>