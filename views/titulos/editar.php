<?php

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

$publicadores = $tituloModel->getPublicadores();
$idsPublicadores = array_map('intval', array_column($publicadores, 'id_pub'));

$titulo = $libro['titulo'];
$precio = (string) $libro['precio'];
$idPub = (int) $libro['id_pub'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valorTitulo = $_POST['titulo'] ?? '';
    $valorPrecio = $_POST['precio'] ?? '';

    $titulo = is_string($valorTitulo) ? trim($valorTitulo) : '';
    $precio = is_string($valorPrecio) ? trim($valorPrecio) : '';
    $idPub = filter_input(INPUT_POST, 'id_pub', FILTER_VALIDATE_INT) ?: 0;

    if (preg_match('/\A.{1,150}\z/us', $titulo) !== 1) {
        $error = 'Escribe un título de entre 1 y 150 caracteres.';
    } elseif (preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $precio) !== 1) {
        $error = 'Escribe un precio válido con hasta dos decimales.';
    } elseif (!in_array($idPub, $idsPublicadores, true)) {
        $error = 'Selecciona una editorial válida.';
    } else {
        $tituloModel->update($id, $titulo, $precio, $idPub);

        header('Location: index.php', true, 303);
        exit;
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Editar título</h1>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger" role="alert"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="editar.php?id=<?= $id ?>">
    <div class="mb-3">
        <label for="titulo" class="form-label">Título del libro</label>
        <input type="text" id="titulo" name="titulo" class="form-control"
               maxlength="150" required
               value="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" id="precio" name="precio" class="form-control"
               min="0" max="99999999.99" step="0.01" required
               value="<?= htmlspecialchars($precio, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label for="id_pub" class="form-label">Editorial</label>
        <select id="id_pub" name="id_pub" class="form-select" required>
            <?php foreach ($publicadores as $publicador): ?>
                <?php $idEditorial = (int) $publicador['id_pub']; ?>
                <option value="<?= $idEditorial ?>" <?= $idEditorial === $idPub ? 'selected' : '' ?>>
                    <?= htmlspecialchars($publicador['nombre_pub'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar cambios</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php require __DIR__ . '/../../includes/footer.php'; ?>