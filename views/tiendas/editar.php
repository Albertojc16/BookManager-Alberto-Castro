<?php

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

$campos = [
    'nombre_tienda' => ['Nombre de la tienda', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad' => ['Ciudad', 15],
    'estado' => ['Estado', 2],
    'pais' => ['País', 3],
    'cod_postal' => ['Código postal', 5],
    'terminos' => ['Términos de pago', 6]
];

$datos = $tienda;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($campos as $campo => [$etiqueta, $limite]) {
        $valor = $_POST[$campo] ?? '';
        $datos[$campo] = is_string($valor) ? trim($valor) : '';

        if (
            $error === '' &&
            preg_match('/\A.{1,' . $limite . '}\z/us', $datos[$campo]) !== 1
        ) {
            $error = "El campo $etiqueta debe tener entre 1 y $limite caracteres.";
        }
    }

    if ($error === '') {
        try {
            $tiendaModel->update($id, $datos);

            header('Location: index.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudieron guardar los cambios.';
        }
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Editar tienda</h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="post" action="editar.php?id=<?= rawurlencode($id) ?>">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Código de tienda</label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($tienda['id_tienda']) ?>"
                        readonly
                    >
                </div>

                <?php foreach ($campos as $campo => [$etiqueta, $limite]): ?>

                    <div class="col-md-6">
                        <label for="<?= $campo ?>" class="form-label">
                            <?= $etiqueta ?>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="<?= $campo ?>"
                            name="<?= $campo ?>"
                            maxlength="<?= $limite ?>"
                            value="<?= htmlspecialchars($datos[$campo]) ?>"
                            required
                        >
                    </div>

                <?php endforeach; ?>

            </div>

            <div class="mt-4">

                <button type="submit" class="btn btn-nuevo">
                    Guardar cambios
                </button>

                <a href="index.php" class="btn btn-outline-secondary">
                    Cancelar
                </a>

            </div>
        </form>

    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>