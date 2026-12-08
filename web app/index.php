<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();

$pdo = db();

$totProductos = (int) $pdo->query('SELECT count(*) FROM productos WHERE activo')->fetchColumn();
$totUnidades  = (int) $pdo->query('SELECT COALESCE(SUM(stock), 0) FROM productos WHERE activo')->fetchColumn();
$valorInv     = (float) $pdo->query('SELECT COALESCE(SUM(stock * precio_venta), 0) FROM productos WHERE activo')->fetchColumn();
$alertas      = (int) $pdo->query('SELECT count(*) FROM productos WHERE activo AND stock <= stock_minimo')->fetchColumn();
$agotados     = (int) $pdo->query('SELECT count(*) FROM productos WHERE activo AND stock = 0')->fetchColumn();

$bajoStock = $pdo->query(
    'SELECT p.id, p.codigo, p.nombre, p.stock, p.stock_minimo, p.marca, c.nombre AS categoria
       FROM productos p
       LEFT JOIN categorias c ON c.id = p.categoria_id
      WHERE p.activo AND p.stock <= p.stock_minimo
      ORDER BY p.stock ASC, p.nombre ASC
      LIMIT 7'
)->fetchAll();

$recientes = $pdo->query(
    'SELECT m.id, m.tipo, m.cantidad, m.motivo, m.creado_en,
            p.nombre AS producto, p.codigo, u.nombre AS usuario
       FROM movimientos m
       JOIN productos p ON p.id = m.producto_id
       LEFT JOIN usuarios u ON u.id = m.usuario_id
      ORDER BY m.creado_en DESC
      LIMIT 8'
)->fetchAll();

$porCategoria = $pdo->query(
    'SELECT c.nombre, COALESCE(SUM(p.stock), 0) AS unidades
       FROM categorias c
       LEFT JOIN productos p ON p.categoria_id = c.id AND p.activo = TRUE
      GROUP BY c.id, c.nombre
      ORDER BY unidades DESC, c.nombre ASC'
)->fetchAll();

$maxCategoria = 1;
foreach ($porCategoria as $fila) {
    $maxCategoria = max($maxCategoria, (int) $fila['unidades']);
}

$nombreCorto = explode(' ', (string) (usuario()['nombre'] ?? ''))[0];

$titulo    = 'Panel de control';
$subtitulo = 'Hola, ' . $nombreCorto . '. Este es el resumen de tu inventario.';
$activo    = 'index';

require __DIR__ . '/includes/header.php';
?>

<section class="estadisticas">
    <article class="stat">
        <div class="stat-icono marca"><?= icono('producto', 24) ?></div>
        <div class="stat-info">
            <span class="stat-valor"><?= number_format($totProductos) ?></span>
            <span class="stat-etiqueta">Productos activos</span>
        </div>
    </article>

    <article class="stat">
        <div class="stat-icono verde"><?= icono('caja', 24) ?></div>
        <div class="stat-info">
            <span class="stat-valor"><?= number_format($totUnidades) ?></span>
            <span class="stat-etiqueta">Unidades en almacén</span>
        </div>
    </article>

    <article class="stat">
        <div class="stat-icono azul"><?= icono('dinero', 24) ?></div>
        <div class="stat-info">
            <span class="stat-valor"><?= dinero($valorInv) ?></span>
            <span class="stat-etiqueta">Valor del inventario</span>
        </div>
    </article>

    <article class="stat">
        <div class="stat-icono <?= $alertas > 0 ? 'ambar' : 'verde' ?>"><?= icono('alerta', 24) ?></div>
        <div class="stat-info">
            <span class="stat-valor"><?= number_format($alertas) ?></span>
            <span class="stat-etiqueta"><?= $agotados > 0 ? $agotados . ' agotado(s) · ' : '' ?>Requieren reposición</span>
        </div>
    </article>
</section>

<div class="grid-dos">
    <section class="panel">
        <div class="panel-cabecera">
            <span class="tarjeta-titulo"><?= icono('alerta', 18) ?><h2>Productos por reponer</h2></span>
            <a class="enlace-ver" href="productos.php?estado=bajo">Ver todos</a>
        </div>
        <div class="panel-cuerpo sin-padding">
            <?php if (!$bajoStock): ?>
                <div class="vacio">
                    <?= icono('check', 34) ?>
                    <h3>Todo en orden</h3>
                    <p>Ningún producto está por debajo de su stock mínimo.</p>
                </div>
            <?php else: ?>
                <div class="tabla-envoltura">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="texto-centro">Stock</th>
                                <th class="texto-centro">Mínimo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bajoStock as $p):
                                $clase  = clase_stock((int) $p['stock'], (int) $p['stock_minimo']);
                                $iniciales = mb_strtoupper(mb_substr($p['marca'] ?: $p['nombre'], 0, 2));
                            ?>
                                <tr>
                                    <td>
                                        <div class="producto-celda">
                                            <span class="mini-foto"><?= e($iniciales) ?></span>
                                            <div>
                                                <div class="producto-nombre"><?= e($p['nombre']) ?></div>
                                                <div class="producto-meta"><?= e($p['codigo']) ?> · <?= e($p['categoria'] ?? 'Sin categoría') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="texto-centro stock-num <?= e($clase) ?>"><?= (int) $p['stock'] ?></td>
                                    <td class="texto-centro"><?= (int) $p['stock_minimo'] ?></td>
                                    <td><span class="badge badge-<?= e($clase) ?>"><?= e(texto_stock((int) $p['stock'], (int) $p['stock_minimo'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="columna-paneles">
        <section class="panel">
            <div class="panel-cabecera">
                <span class="tarjeta-titulo"><?= icono('categoria', 18) ?><h2>Stock por categoría</h2></span>
            </div>
            <div class="panel-cuerpo">
                <div class="barras">
                    <?php foreach ($porCategoria as $fila):
                        $unidades = (int) $fila['unidades'];
                        $ancho = max(2, (int) round($unidades / $maxCategoria * 100));
                    ?>
                        <div class="barra-fila">
                            <span class="barra-etiqueta"><?= e($fila['nombre']) ?></span>
                            <div class="barra"><div class="barra-relleno" style="width: <?= $ancho ?>%"></div></div>
                            <span class="barra-valor"><?= $unidades ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-cabecera">
                <span class="tarjeta-titulo"><?= icono('mas', 18) ?><h2>Acciones rápidas</h2></span>
            </div>
            <div class="panel-cuerpo">
                <div class="acciones-rapidas">
                    <a class="accion-rapida" href="producto_form.php">
                        <?= icono('producto', 22) ?>
                        <div>
                            <strong>Nuevo producto</strong>
                            <span>Da de alta un modelo en el catálogo</span>
                        </div>
                    </a>
                    <a class="accion-rapida" href="movimientos.php">
                        <?= icono('movimiento', 22) ?>
                        <div>
                            <strong>Registrar movimiento</strong>
                            <span>Entrada de mercancía o salida por venta</span>
                        </div>
                    </a>
                    <a class="accion-rapida" href="categorias.php">
                        <?= icono('categoria', 22) ?>
                        <div>
                            <strong>Administrar categorías</strong>
                            <span>Organiza el catálogo por tipo de calzado</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>

<section class="panel">
    <div class="panel-cabecera">
        <span class="tarjeta-titulo"><?= icono('movimiento', 18) ?><h2>Últimos movimientos</h2></span>
        <a class="enlace-ver" href="movimientos.php">Ver historial</a>
    </div>
    <div class="panel-cuerpo sin-padding">
        <?php if (!$recientes): ?>
            <div class="vacio">
                <?= icono('movimiento', 34) ?>
                <h3>Sin movimientos</h3>
                <p>Registra tu primera entrada o salida de inventario.</p>
            </div>
        <?php else: ?>
            <div class="tabla-envoltura">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th class="texto-centro">Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                            <th class="texto-der">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recientes as $m): ?>
                            <tr>
                                <td>
                                    <div class="producto-nombre"><?= e($m['producto']) ?></div>
                                    <div class="producto-meta"><?= e($m['codigo']) ?></div>
                                </td>
                                <td>
                                    <span class="movimiento-tipo <?= e($m['tipo']) ?>">
                                        <?= icono($m['tipo'] === 'entrada' ? 'flecha-abajo' : 'flecha-arriba', 15) ?>
                                        <?= e(ucfirst($m['tipo'])) ?>
                                    </span>
                                </td>
                                <td class="texto-centro"><span class="cantidad-mov <?= e($m['tipo']) ?>"><?= $m['tipo'] === 'entrada' ? '+' : '−' ?><?= (int) $m['cantidad'] ?></span></td>
                                <td><?= e($m['motivo'] ?: '—') ?></td>
                                <td><?= e($m['usuario'] ?: 'Sistema') ?></td>
                                <td class="texto-der ahora"><?= e(fecha($m['creado_en'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
