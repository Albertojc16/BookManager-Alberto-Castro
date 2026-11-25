<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$id) {
    http_response_code(400);
    exit('El ID de la tienda no es válido.');
}

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$tiendaModel = new Tienda($database->connect());
$tienda = $tiendaModel->getById($id);

if ($tienda === null) {
    http_response_code(404);
    exit('La tienda no existe.');
}

$_SESSION['token_eliminar'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token_eliminar'], $token)) {
        http_response_code(403);
        exit('Confirmación inválida. Vuelve al listado e inténtalo otra vez.');
    }

    $tiendaModel->delete($id);
    header('Location: index.php', true, 303);
    exit;
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar tienda</h1>

<p>
    ¿Quieres eliminar
    <strong><?= htmlspecialchars($tienda['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?></strong>?
</p>

<form method="post" action="eliminar.php?id=<?= $id ?>">
    <input type="hidden" name="token" value="<?= $_SESSION['token_eliminar'] ?>">
    <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>