<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = $_GET['id'] ?? '';

if (!is_string($id) || !preg_match('/\A[A-Za-z0-9]{1,6}\z/', $id)) {
    http_response_code(400);
    exit('El código del título no es válido.');
}

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$db = $database->connect();
$tituloModel = new Titulo($db);
$libro = $tituloModel->getById($id);

if ($libro === null) {
    http_response_code(404);
    exit('El título no existe.');
}

$_SESSION['token_eliminar_titulo'] ??= bin2hex(random_bytes(32));

$token = $_SESSION['token_eliminar_titulo'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenRecibido = $_POST['token'] ?? '';

    if (!is_string($tokenRecibido) || !hash_equals($token, $tokenRecibido)) {
        http_response_code(403);
        exit('Confirmación inválida.');
    }

    $stmt = $db->prepare(
        'SELECT
            (SELECT COUNT(*) FROM derechos WHERE id_titulo = :derechos)
            + (SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :ventas)
            + (SELECT COUNT(*) FROM titulo_autor WHERE id_titulo = :autores)'
    );

    $stmt->execute([
        'derechos' => $id,
        'ventas' => $id,
        'autores' => $id
    ]);

    if ((int) $stmt->fetchColumn() > 0) {

        $error = 'Este título tiene registros relacionados y no puede eliminarse.';

    } else {

        try {
            $tituloModel->delete($id);

            header('Location: index.php', true, 303);
            exit;

        } catch (PDOException $e) {
            $error = 'No se pudo eliminar el título.';
        }
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar título</h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-danger">
    <div class="card-body">

        <h5 class="text-danger">Confirmar eliminación</h5>

        <p>¿Estás seguro de que deseas eliminar este libro?</p>

        <p>
            <strong>Código:</strong>
            <?= htmlspecialchars($libro['id_titulo']) ?>
        </p>

        <p>
            <strong>Título:</strong>
            <?= htmlspecialchars($libro['titulo']) ?>
        </p>

        <form method="post" action="eliminar.php?id=<?= rawurlencode($id) ?>">

            <input type="hidden" name="token"
                   value="<?= htmlspecialchars($token) ?>">

            <button type="submit" class="btn btn-danger">
                Confirmar eliminación
            </button>

            <a href="index.php" class="btn btn-outline-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>