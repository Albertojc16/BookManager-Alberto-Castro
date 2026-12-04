<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$config = require __DIR__ . '/../../config/local.php';

$database = new Database(
    $config['host'],
    $config['dbname'],
    $config['user'],
    $config['password']
);

$tituloModel = new Titulo($database->connect());
$publicadores = $tituloModel->getPublicadores();

$datos = [
    'id_titulo' => '',
    'titulo' => '',
    'tipo' => '',
    'id_pub' => '',
    'precio' => '',
    'avance' => '',
    'total_ventas' => '',
    'notas' => '',
    'fecha_pub' => date('Y-m-d'),
    'contrato' => '0'
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($datos as $campo => $valor) {
        $entrada = $_POST[$campo] ?? '';
        $datos[$campo] = is_string($entrada) ? trim($entrada) : '';
    }

    $datos['id_titulo'] = strtoupper($datos['id_titulo']);

    $idsPublicadores = array_column($publicadores, 'id_pub');

    $fecha = DateTime::createFromFormat('!Y-m-d', $datos['fecha_pub']);

    if (!preg_match('/\A[A-Z0-9]{6}\z/', $datos['id_titulo'])) {
        $error = 'El código debe contener seis letras o números.';

    } elseif ($tituloModel->getById($datos['id_titulo']) !== null) {
        $error = 'El código del título ya existe.';

    } elseif (!preg_match('/\A.{1,60}\z/us', $datos['titulo'])) {
        $error = 'El título debe tener entre 1 y 60 caracteres.';

    } elseif (!preg_match('/\A.{1,15}\z/us', $datos['tipo'])) {
        $error = 'El tipo debe tener entre 1 y 15 caracteres.';

    } elseif (!in_array($datos['id_pub'], $idsPublicadores, true)) {
        $error = 'Selecciona una editorial válida.';

    } elseif ($datos['precio'] !== '' &&
        !preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $datos['precio'])) {
        $error = 'El precio debe ser un número positivo o cero.';

    } elseif ($datos['avance'] !== '' &&
        !preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $datos['avance'])) {
        $error = 'El avance debe ser un número positivo o cero.';

    } elseif ($datos['total_ventas'] !== '' &&
        filter_var($datos['total_ventas'], FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 0,
                'max_range' => 2147483647
            ]
        ]) === false) {
        $error = 'El total de ventas debe ser un entero válido.';

    } elseif (!preg_match('/\A.{0,255}\z/us', $datos['notas'])) {
        $error = 'Las notas no pueden superar los 255 caracteres.';

    } elseif (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_pub']) {
        $error = 'Introduce una fecha de publicación válida.';

    } elseif (!in_array($datos['contrato'], ['0', '1'], true)) {
        $error = 'Selecciona un estado de contrato válido.';

    } else {

        $registro = $datos;

        foreach (['precio', 'avance', 'total_ventas'] as $campo) {
            if ($registro[$campo] === '') {
                $registro[$campo] = null;
            }
        }

        $registro['fecha_pub'] .= ' 00:00:00';

        try {
            $tituloModel->create($registro);

            header('Location: index.php', true, 303);
            exit;

        } catch (PDOException $e) {
            $error = 'No se pudo guardar el título.';
        }
    }
}

$rutaBase = '../../';
require __DIR__ . '/../../includes/header.php';
?>

<h1>Nuevo título</h1>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="post" action="crear.php">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Código del título</label>
                    <input type="text" name="id_titulo"
                           class="form-control" maxlength="6"
                           placeholder="Ej. RD0001"
                           value="<?= htmlspecialchars($datos['id_titulo']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Título del libro</label>
                    <input type="text" name="titulo"
                           class="form-control" maxlength="60"
                           value="<?= htmlspecialchars($datos['titulo']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo o categoría</label>
                    <input type="text" name="tipo"
                           class="form-control" maxlength="15"
                           value="<?= htmlspecialchars($datos['tipo']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Editorial</label>

                    <select name="id_pub" class="form-select" required>

                        <option value="">Selecciona una editorial</option>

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
                    Guardar título
                </button>

                <a href="index.php" class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>