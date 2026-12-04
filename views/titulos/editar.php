<?php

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

$tituloModel = new Titulo($database->connect());

$libro = $tituloModel->getById($id);
$publicadores = $tituloModel->getPublicadores();

if ($libro === null) {
    http_response_code(404);
    exit('El título no existe.');
}

$datos = [
    'titulo' => $libro['titulo'],
    'tipo' => $libro['tipo'],
    'id_pub' => $libro['id_pub'],
    'precio' => (string) ($libro['precio'] ?? ''),
    'avance' => (string) ($libro['avance'] ?? ''),
    'total_ventas' => (string) ($libro['total_ventas'] ?? ''),
    'notas' => $libro['notas'],
    'fecha_pub' => substr($libro['fecha_pub'], 0, 10),
    'contrato' => (string) $libro['contrato']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($datos as $campo => $valor) {
        $entrada = $_POST[$campo] ?? '';
        $datos[$campo] = is_string($entrada) ? trim($entrada) : '';
    }

    $idsPublicadores = array_column($publicadores, 'id_pub');

    $fecha = DateTime::createFromFormat('!Y-m-d', $datos['fecha_pub']);

    if (!preg_match('/\A.{1,60}\z/us', $datos['titulo'])) {
        $error = 'El título debe tener entre 1 y 60 caracteres.';

    } elseif (!preg_match('/\A.{1,15}\z/us', $datos['tipo'])) {
        $error = 'El tipo debe tener entre 1 y 15 caracteres.';

    } elseif (!in_array($datos['id_pub'], $idsPublicadores, true)) {
        $error = 'Selecciona una editorial válida.';

    } elseif ($datos['precio'] !== '' &&
        !preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $datos['precio'])) {
        $error = 'Introduce un precio válido.';

    } elseif ($datos['avance'] !== '' &&
        !preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $datos['avance'])) {
        $error = 'Introduce un avance válido.';

    } elseif ($datos['total_ventas'] !== '' &&
        filter_var($datos['total_ventas'], FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 0,
                'max_range' => 2147483647
            ]
        ]) === false) {
        $error = 'Introduce una cantidad de ventas válida.';

    } elseif (!preg_match('/\A.{0,255}\z/us', $datos['notas'])) {
        $error = 'Las notas no pueden superar los 255 caracteres.';

    } elseif (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_pub']) {
        $error = 'Introduce una fecha válida.';

    } elseif (!in_array($datos['contrato'], ['0', '1'], true)) {
        $error = 'Selecciona un contrato válido.';

    } else {

        $registro = $datos;

        foreach (['precio', 'avance', 'total_ventas'] as $campo) {
            if ($registro[$campo] === '') {
                $registro[$campo] = null;
            }
        }

        $registro['fecha_pub'] .= ' ' . substr($libro['fecha_pub'], 11, 8);

        try {
            $tituloModel->update($id, $registro);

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

<h1>Editar título</h1>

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
                    <label class="form-label">Código del título</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($libro['id_titulo']) ?>"
                           readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Título del libro</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60"
                           value="<?= htmlspecialchars($datos['titulo']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo o categoría</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15"
                           value="<?= htmlspecialchars($datos['tipo']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Editorial</label>

                    <select name="id_pub" class="form-select" required>

                        <?php foreach ($publicadores as $pub): ?>

                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= $pub['id_pub'] === $datos['id_pub'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($pub['nombre_pub']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio"
                           class="form-control" min="0" step="0.01"
                           value="<?= htmlspecialchars($datos['precio']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance"
                           class="form-control" min="0" step="0.01"
                           value="<?= htmlspecialchars($datos['avance']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas"
                           class="form-control" min="0" step="1"
                           value="<?= htmlspecialchars($datos['total_ventas']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['fecha_pub']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contrato</label>

                    <select name="contrato" class="form-select">

                        <option value="0" <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>
                            No
                        </option>

                        <option value="1" <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>
                            Sí
                        </option>

                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Notas o descripción</label>

                    <textarea name="notas" class="form-control"
                              rows="4" maxlength="255"><?= htmlspecialchars($datos['notas']) ?></textarea>
                </div>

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