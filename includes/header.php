<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookManager</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-12 col-md-3 col-lg-2 bg-dark p-4">
            <p class="fs-5 fw-bold text-white mb-3">BookManager</p>
            <nav class="nav flex-column gap-2" aria-label="Menú principal">
               <a class="nav-link text-white" href="<?= $rutaBase ?? './' ?>index.php">Inicio</a>
<a class="nav-link text-white" href="<?= $rutaBase ?? './' ?>views/tiendas/index.php">Tiendas</a>
<a class="nav-link text-white" href="<?= $rutaBase ?? './' ?>views/titulos/index.php">Títulos</a>
            </nav>
        </aside>
        <main class="col-12 col-md-9 col-lg-10 p-4">