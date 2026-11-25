<?php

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

$nombre = $tienda['nombre_tienda'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = $_POST['nombre_tienda'] ?? '';
    $nombre = is_string($valor) ? trim($valor) : '';

    if ($nombre === '') {
        $error = 'Escribe el nombre de la tienda.';
    } elseif (preg_match('/\A.{1,100}\z/us', $nombre) !== 1) {
        $error = 'El nombre debe tener como máximo 100 caracteres.';
    } else {
        $tiendaModel->update($id, $nombre);
        header('Location: index.php', true, 303);
        exit;
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Editar tienda</h1>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger" role="alert"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="editar.php?id=<?= $id ?>">
    <div class="mb-3">
        <label for="nombre_tienda" class="form-label">Nombre de la tienda</label>
        <input
            type="text"
            id="nombre_tienda"
            name="nombre_tienda"
            class="form-control"
            maxlength="100"
            required
            value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>

    <button type="submit" class="btn btn-primary">Guardar cambios</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
