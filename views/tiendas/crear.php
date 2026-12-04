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

$campos = [
    'id_tienda' => ['Código de tienda', 4],
    'nombre_tienda' => ['Nombre de la tienda', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad' => ['Ciudad', 15],
    'estado' => ['Estado', 2],
    'pais' => ['País', 3],
    'cod_postal' => ['Código postal', 5],
    'terminos' => ['Términos de pago', 6]
];

$datos = array_fill_keys(array_keys($campos), '');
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

    $datos['id_tienda'] = strtoupper($datos['id_tienda']);

    if ($error === '') {
        if (!preg_match('/\A[A-Z0-9]{4}\z/', $datos['id_tienda'])) {
            $error = 'El código debe contener cuatro letras o números.';
        } elseif ($tiendaModel->getById($datos['id_tienda']) !== null) {
            $error = 'El código de tienda ya existe.';
        } else {
            try {
                $tiendaModel->create($datos);

                header('Location: index.php', true, 303);
                exit;
            } catch (PDOException $e) {
                $error = 'No se pudo guardar la tienda. Verifica los datos.';
            }
        }
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Nueva tienda</h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="post" action="crear.php">

            <div class="row g-3">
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
                    Guardar tienda
                </button>

                <a href="index.php" class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>