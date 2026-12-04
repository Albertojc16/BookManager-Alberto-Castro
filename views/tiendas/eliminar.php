<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$id = $_GET['id'] ?? '';

if (!is_string($id) || !preg_match('/\A[A-Za-z0-9]{1,4}\z/', $id)) {
    http_response_code(400);
    exit('El código de la tienda no es válido.');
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

$_SESSION['token_eliminar_tienda'] ??= bin2hex(random_bytes(32));

$token = $_SESSION['token_eliminar_tienda'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenRecibido = $_POST['token'] ?? '';

    if (!is_string($tokenRecibido) || !hash_equals($token, $tokenRecibido)) {
        http_response_code(403);
        exit('Confirmación inválida.');
    }

    $db = $database->connect();

    $stmt = $db->prepare(
        'SELECT
            (SELECT COUNT(*) FROM ventas WHERE id_tienda = :venta)
            + (SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :detalle)
            + (SELECT COUNT(*) FROM descuento WHERE id_tienda = :descuento)'
    );

    $stmt->execute([
        'venta' => $id,
        'detalle' => $id,
        'descuento' => $id
    ]);

    if ((int) $stmt->fetchColumn() > 0) {
        $error = 'Esta tienda tiene registros relacionados y no puede eliminarse.';
    } else {
        try {
            $tiendaModel->delete($id);

            header('Location: index.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo eliminar la tienda.';
        }
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar tienda</h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-danger">
    <div class="card-body">

        <h5 class="text-danger">Confirmar eliminación</h5>

        <p>¿Estás seguro de que deseas eliminar esta tienda?</p>

        <p>
            <strong>Código:</strong>
            <?= htmlspecialchars($tienda['id_tienda']) ?>
        </p>

        <p>
            <strong>Nombre:</strong>
            <?= htmlspecialchars($tienda['nombre_tienda']) ?>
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