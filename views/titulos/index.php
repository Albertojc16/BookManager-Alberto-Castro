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

<h1>Títulos</h1>
<a href="crear.php" class="btn btn-primary mb-3">Nuevo título</a>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Título</th>
                <th scope="col">Precio</th>
                <th scope="col">Editorial</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($titulos as $libro): ?>
                <tr>
                    <td><?= (int) $libro['id_titulo'] ?></td>
                    <td><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float) $libro['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($libro['nombre_pub'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
    <a class="btn btn-sm btn-outline-primary"
       href="editar.php?id=<?= (int) $libro['id_titulo'] ?>">Editar</a>
</td>
<a class="btn btn-sm btn-outline-danger"
   href="eliminar.php?id=<?= (int) $libro['id_titulo'] ?>">Eliminar</a>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>