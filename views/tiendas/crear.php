<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$nombre = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = $_POST['nombre_tienda'] ?? '';
    $nombre = is_string($valor) ? trim($valor) : '';

    if (preg_match('/\A.{1,100}\z/us', $nombre) !== 1) {
        $error = 'Escribe un nombre de entre 1 y 100 caracteres.';
    } else {
        $config = require __DIR__ . '/../../config/local.php';
        $database = new Database(
            $config['host'],
            $config['dbname'],
            $config['user'],
            $config['password']
        );

        $tiendaModel = new Tienda($database->connect());
        $tiendaModel->create($nombre);

        header('Location: index.php', true, 303);
        exit;
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Nueva tienda</h1>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger" role="alert"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="crear.php">
    <div class="mb-3">
        <label for="nombre_tienda" class="form-label">Nombre de la tienda</label>
        <input type="text" id="nombre_tienda" name="nombre_tienda"
               class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>