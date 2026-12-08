<?php
/** @var string $titulo */
/** @var string $activo */
$activo     = $activo ?? '';
$subtitulo  = $subtitulo ?? '';
$usuario    = usuario();
$navItems   = [
    'index'       => ['index.php',       'Panel',        'panel'],
    'productos'   => ['productos.php',   'Productos',    'producto'],
    'movimientos' => ['movimientos.php', 'Movimientos',  'movimiento'],
    'categorias'  => ['categorias.php',  'Categorías',   'categoria'],
    'proveedores' => ['proveedores.php', 'Proveedores',  'proveedor'],
];

$dias  = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
$meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$hoy   = $dias[(int) date('w')] . ', ' . (int) date('j') . ' de ' . $meses[(int) date('n') - 1] . ' de ' . date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Panel') ?> · <?= e(TIENDA_NOMBRE) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
<div class="app">

    <aside class="sidebar" id="sidebar">
        <div class="marca">
            <img class="marca-logo-img" src="assets/img/logo-marca.png"
                 alt="<?= e(TIENDA_NOMBRE) ?>" width="284" height="284">
            <div class="marca-texto">
                <strong><?= e(TIENDA_NOMBRE) ?></strong>
                <span>Calzado &amp; inventario</span>
            </div>
        </div>

        <nav class="nav">
            <p class="nav-titulo">Gestión</p>
            <?php foreach ($navItems as $clave => [$url, $texto, $icono]): ?>
                <a class="nav-enlace <?= $activo === $clave ? 'activo' : '' ?>" href="<?= e($url) ?>">
                    <?= icono($icono, 19) ?>
                    <span><?= e($texto) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-pie">
            <div class="usuario-mini">
                <span class="avatar"><?= e(mb_strtoupper(mb_substr($usuario['nombre'] ?? '?', 0, 1))) ?></span>
                <div class="usuario-datos">
                    <strong><?= e($usuario['nombre'] ?? '') ?></strong>
                    <span><?= e(ucfirst($usuario['rol'] ?? '')) ?></span>
                </div>
                <form method="post" action="logout.php" class="form-salir">
                    <?= csrf_campo() ?>
                    <button type="submit" class="btn-icono" title="Cerrar sesión" aria-label="Cerrar sesión">
                        <?= icono('salir', 18) ?>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="contenedor">
        <header class="topbar">
            <button type="button" class="btn-menu" id="btnMenu" aria-label="Abrir menú">
                <?= icono('menu', 22) ?>
            </button>
            <div class="topbar-titulo">
                <h1><?= e($titulo ?? 'Panel') ?></h1>
                <?php if ($subtitulo !== ''): ?>
                    <p><?= e($subtitulo) ?></p>
                <?php endif; ?>
            </div>
            <div class="topbar-fecha"><?= e($hoy) ?></div>
        </header>

        <main class="contenido">
            <?php foreach (flashes() as $flash): ?>
                <div class="alerta alerta-<?= e($flash['tipo']) ?>">
                    <?= icono($flash['tipo'] === 'exito' ? 'check' : ($flash['tipo'] === 'error' ? 'alerta' : 'alerta'), 18) ?>
                    <span><?= e($flash['mensaje']) ?></span>
                </div>
            <?php endforeach; ?>
