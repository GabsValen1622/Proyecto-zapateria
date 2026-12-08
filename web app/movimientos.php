<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();
$pdo = db();

/* ---------------- Registrar movimiento ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $accion = (string) ($_POST['accion'] ?? '');

    if ($accion === 'registrar') {
        $productoId = (int) ($_POST['producto_id'] ?? 0);
        $tipo       = (string) ($_POST['tipo'] ?? 'entrada');
        $cantidad   = (int) ($_POST['cantidad'] ?? 0);
        $motivo     = trim((string) ($_POST['motivo'] ?? ''));
        $errores    = [];

        if ($productoId <= 0) {
            $errores[] = 'Selecciona un producto.';
        }
        if (!in_array($tipo, ['entrada', 'salida'], true)) {
            $errores[] = 'El tipo de movimiento no es válido.';
        }
        if ($cantidad <= 0) {
            $errores[] = 'La cantidad debe ser mayor a cero.';
        }
        if (mb_strlen($motivo) > 200) {
            $errores[] = 'El motivo no puede exceder 200 caracteres.';
        }

        if (!$errores) {
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare('SELECT id, nombre, stock FROM productos WHERE id = :id AND activo = TRUE FOR UPDATE');
                $stmt->execute(['id' => $productoId]);
                $producto = $stmt->fetch();

                if (!$producto) {
                    $pdo->rollBack();
                    flash('error', 'El producto seleccionado no existe o está inactivo.');
                    redirigir('movimientos.php');
                }

                $stockActual = (int) $producto['stock'];

                if ($tipo === 'salida' && $cantidad > $stockActual) {
                    $pdo->rollBack();
                    flash('error', 'No hay suficiente stock de «' . $producto['nombre'] . '». Disponible: ' . $stockActual . ' unidades.');
                    redirigir('movimientos.php');
                }

                $nuevoStock = $tipo === 'entrada' ? $stockActual + $cantidad : $stockActual - $cantidad;

                $stmt = $pdo->prepare('UPDATE productos SET stock = :stock, actualizado_en = now() WHERE id = :id');
                $stmt->execute(['stock' => $nuevoStock, 'id' => $productoId]);

                $stmt = $pdo->prepare(
                    'INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id)
                     VALUES (:producto, :tipo, :cantidad, :motivo, :usuario)'
                );
                $stmt->execute([
                    'producto' => $productoId,
                    'tipo'     => $tipo,
                    'cantidad' => $cantidad,
                    'motivo'   => $motivo !== '' ? $motivo : null,
                    'usuario'  => usuario()['id'],
                ]);

                $pdo->commit();

                flash(
                    'exito',
                    ucfirst($tipo) . ' de ' . $cantidad . ' unidad(es) registrada. Nuevo stock de «' . $producto['nombre'] . '»: ' . $nuevoStock . '.'
                );
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                flash('error', 'No se pudo registrar el movimiento: ' . $e->getMessage());
            }
        } else {
            flash('error', implode(' ', $errores));
        }

        redirigir('movimientos.php');
    }
}

/* ---------------- Filtros del historial ---------------- */
$tipo     = (string) ($_GET['tipo'] ?? 'todos');
$q        = trim((string) ($_GET['q'] ?? ''));
$pagina   = max(1, (int) ($_GET['pagina'] ?? 1));
$porPagina = 15;

if (!in_array($tipo, ['todos', 'entrada', 'salida'], true)) {
    $tipo = 'todos';
}

$where  = [];
$params = [];

if ($tipo !== 'todos') {
    $where[] = 'm.tipo = :tipo';
    $params['tipo'] = $tipo;
}
if ($q !== '') {
    $where[] = '(p.nombre ILIKE :q1 OR p.codigo ILIKE :q2)';
    $params['q1'] = '%' . $q . '%';
    $params['q2'] = '%' . $q . '%';
}

$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare('SELECT count(*) FROM movimientos m JOIN productos p ON p.id = m.producto_id' . $sqlWhere);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();

$paginas = max(1, (int) ceil($total / $porPagina));
$pagina  = min($pagina, $paginas);
$offset  = ($pagina - 1) * $porPagina;

$stmt = $pdo->prepare(
    'SELECT m.*, p.nombre AS producto, p.codigo, p.stock AS stock_actual, u.nombre AS usuario
       FROM movimientos m
       JOIN productos p ON p.id = m.producto_id
       LEFT JOIN usuarios u ON u.id = m.usuario_id'
    . $sqlWhere .
    ' ORDER BY m.creado_en DESC
      LIMIT :limite OFFSET :offset'
);
foreach ($params as $clave => $valor) {
    $stmt->bindValue($clave, $valor);
}
$stmt->bindValue('limite', $porPagina, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$movimientos = $stmt->fetchAll();

$productos = $pdo->query(
    'SELECT id, codigo, nombre, stock FROM productos WHERE activo = TRUE ORDER BY nombre'
)->fetchAll();

$queryBase = $_GET;
unset($queryBase['pagina']);
$urlBase = 'movimientos.php' . ($queryBase ? '?' . http_build_query($queryBase) : '');

$hayFiltros = $tipo !== 'todos' || $q !== '';

$titulo    = 'Movimientos';
$subtitulo = 'Entradas y salidas de inventario con historial.';
$activo    = 'movimientos';

require __DIR__ . '/includes/header.php';
?>

<section class="panel" style="margin-bottom: 22px;">
    <div class="panel-cabecera">
        <span class="tarjeta-titulo"><?= icono('movimiento', 18) ?><h2>Registrar movimiento</h2></span>
    </div>
    <div class="panel-cuerpo">
        <form method="post" action="movimientos.php">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="registrar">

            <div class="form-mov">
                <div class="campo">
                    <label for="producto_id">Producto <span class="req">*</span></label>
                    <select id="producto_id" name="producto_id" required>
                        <option value="">Selecciona un producto…</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= (int) $p['id'] ?>">
                                <?= e($p['codigo'] . ' · ' . $p['nombre']) ?> (stock: <?= (int) $p['stock'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="tipo">Tipo <span class="req">*</span></label>
                    <select id="tipo" name="tipo" required>
                        <option value="entrada">Entrada (compra / reposición)</option>
                        <option value="salida">Salida (venta / ajuste)</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="cantidad">Cantidad <span class="req">*</span></label>
                    <input type="number" id="cantidad" name="cantidad" min="1" step="1" value="1" required>
                </div>

                <div class="campo campo-motivo">
                    <label for="motivo">Motivo</label>
                    <input type="text" id="motivo" name="motivo" maxlength="200" placeholder="Ej. Reposición de proveedor, venta mostrador, merma…">
                </div>
            </div>

            <div class="form-acciones" style="margin-top: 0; padding-top: 0; border-top: 0;">
                <button type="submit" class="btn btn-primario"><?= icono('check', 17) ?> Registrar movimiento</button>
            </div>
        </form>
    </div>
</section>

<div class="barra-superior">
    <span class="contador"><?= number_format($total) ?> movimiento<?= $total === 1 ? '' : 's' ?> en el historial</span>
</div>

<form class="filtros" method="get" action="movimientos.php">
    <div class="filtro-buscador">
        <?= icono('buscar', 18) ?>
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por producto o código…">
    </div>

    <select name="tipo" aria-label="Tipo de movimiento">
        <option value="todos"   <?= $tipo === 'todos' ? 'selected' : '' ?>>Todos</option>
        <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Solo entradas</option>
        <option value="salida"  <?= $tipo === 'salida' ? 'selected' : '' ?>>Solo salidas</option>
    </select>

    <button type="submit" class="btn btn-secundario"><?= icono('buscar', 16) ?> Filtrar</button>
    <?php if ($hayFiltros): ?>
        <a class="btn btn-fantasma" href="movimientos.php">Limpiar</a>
    <?php endif; ?>
</form>

<section class="panel">
    <div class="panel-cuerpo sin-padding">
        <?php if (!$movimientos): ?>
            <div class="vacio">
                <?= icono('movimiento', 38) ?>
                <h3>Sin movimientos registrados</h3>
                <p>Usa el formulario de arriba para registrar tu primera entrada o salida.</p>
            </div>
        <?php else: ?>
            <div class="tabla-envoltura">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th class="texto-centro">Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                            <th class="texto-centro">Stock actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $m): ?>
                            <tr>
                                <td class="ahora"><?= e(fecha($m['creado_en'])) ?></td>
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
                                <td class="texto-centro">
                                    <span class="cantidad-mov <?= e($m['tipo']) ?>"><?= $m['tipo'] === 'entrada' ? '+' : '−' ?><?= (int) $m['cantidad'] ?></span>
                                </td>
                                <td><?= e($m['motivo'] ?: '—') ?></td>
                                <td><?= e($m['usuario'] ?: 'Sistema') ?></td>
                                <td class="texto-centro"><span class="badge badge-neutro"><?= (int) $m['stock_actual'] ?> uds.</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= paginacion($pagina, $total, $porPagina, $urlBase) ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
