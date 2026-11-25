<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$id) {
    http_response_code(400);
    exit('El ID del título no es válido.');
}

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$tituloModel = new Titulo($database->connect());
$libro = $tituloModel->getById($id);

if ($libro === null) {
    http_response_code(404);
    exit('El título no existe.');
}

$_SESSION['token_eliminar_titulo'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['token_eliminar_titulo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenRecibido = $_POST['token'] ?? '';

    if (!is_string($tokenRecibido) || !hash_equals($token, $tokenRecibido)) {
        http_response_code(403);
        exit('Confirmación inválida. Vuelve al listado e inténtalo otra vez.');
    }

    $tituloModel->delete($id);

    header('Location: index.php', true, 303);
    exit;
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar título</h1>

<p>
    ¿Quieres eliminar
    <strong><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></strong>?
</p>

<form method="post" action="eliminar.php?id=<?= $id ?>">
    <input type="hidden" name="token"
           value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>