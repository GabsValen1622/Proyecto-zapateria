<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();
$pdo = db();

/* ---------------- Acciones (POST) ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $accion = (string) ($_POST['accion'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);

    if ($id > 0 && $accion === 'estado') {
        $stmt = $pdo->prepare('UPDATE productos SET activo = NOT activo, actualizado_en = now() WHERE id = :id RETURNING activo');
        $stmt->execute(['id' => $id]);
        $nuevo = $stmt->fetchColumn();
        if ($nuevo !== false) {
            flash('exito', $nuevo ? 'El producto se reactivó correctamente.' : 'El producto se desactivó del catálogo.');
        }
    } elseif ($id > 0 && $accion === 'eliminar') {
        $stmt = $pdo->prepare('SELECT count(*) FROM movimientos WHERE producto_id = :id');
        $stmt->execute(['id' => $id]);

        if ((int) $stmt->fetchColumn() > 0) {
            flash('error', 'No se puede eliminar: el producto tiene movimientos registrados. Desactívalo en su lugar.');
        } else {
            $stmt = $pdo->prepare('DELETE FROM productos WHERE id = :id');
            $stmt->execute(['id' => $id]);
            flash('exito', 'Producto eliminado definitivamente.');
        }
    }

    redirigir('productos.php');
}

/* ---------------- Filtros ---------------- */
$q       = trim((string) ($_GET['q'] ?? ''));
$cat     = (int) ($_GET['categoria'] ?? 0);
$estado  = (string) ($_GET['estado'] ?? 'todos');
$pagina  = max(1, (int) ($_GET['pagina'] ?? 1));
$porPagina = 12;

if (!in_array($estado, ['todos', 'activos', 'inactivos', 'bajo'], true)) {
    $estado = 'todos';
}

$where  = [];
$params = [];

if ($q !== '') {
    $where[] = '(p.nombre ILIKE :q1 OR p.codigo ILIKE :q2 OR p.marca ILIKE :q3 OR p.color ILIKE :q4)';
    $params['q1'] = '%' . $q . '%';
    $params['q2'] = '%' . $q . '%';
    $params['q3'] = '%' . $q . '%';
    $params['q4'] = '%' . $q . '%';
}
if ($cat > 0) {
    $where[] = 'p.categoria_id = :cat';
    $params['cat'] = $cat;
}
if ($estado === 'activos') {
    $where[] = 'p.activo = TRUE';
} elseif ($estado === 'inactivos') {
    $where[] = 'p.activo = FALSE';
} elseif ($estado === 'bajo') {
    $where[] = 'p.activo = TRUE AND p.stock <= p.stock_minimo';
}

$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare('SELECT count(*) FROM productos p' . $sqlWhere);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();

$paginas = max(1, (int) ceil($total / $porPagina));
$pagina  = min($pagina, $paginas);
$offset  = ($pagina - 1) * $porPagina;

$stmt = $pdo->prepare(
    'SELECT p.*, c.nombre AS categoria
       FROM productos p
       LEFT JOIN categorias c ON c.id = p.categoria_id'
    . $sqlWhere .
    ' ORDER BY p.activo DESC, p.nombre ASC
      LIMIT :limite OFFSET :offset'
);
foreach ($params as $clave => $valor) {
    $stmt->bindValue($clave, $valor);
}
$stmt->bindValue('limite', $porPagina, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$productos = $stmt->fetchAll();

$categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();

$queryBase = $_GET;
unset($queryBase['pagina']);
$urlBase = 'productos.php' . ($queryBase ? '?' . http_build_query($queryBase) : '');

$hayFiltros = $q !== '' || $cat > 0 || $estado !== 'todos';

$titulo    = 'Productos';
$subtitulo = 'Catálogo de calzado y existencias en almacén.';
$activo    = 'productos';

require __DIR__ . '/includes/header.php';
?>

<div class="barra-superior">
    <span class="contador"><?= number_format($total) ?> producto<?= $total === 1 ? '' : 's' ?> encontrado<?= $total === 1 ? '' : 's' ?></span>
    <a class="btn btn-primario" href="producto_form.php"><?= icono('mas', 17) ?> Nuevo producto</a>
</div>

<form class="filtros" method="get" action="productos.php">
    <div class="filtro-buscador">
        <?= icono('buscar', 18) ?>
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, código, marca o color…">
    </div>

    <select name="categoria" aria-label="Categoría">
        <option value="0">Todas las categorías</option>
        <?php foreach ($categorias as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= $cat === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="estado" aria-label="Estado">
        <option value="todos"     <?= $estado === 'todos' ? 'selected' : '' ?>>Todos</option>
        <option value="activos"   <?= $estado === 'activos' ? 'selected' : '' ?>>Solo activos</option>
        <option value="inactivos" <?= $estado === 'inactivos' ? 'selected' : '' ?>>Solo inactivos</option>
        <option value="bajo"      <?= $estado === 'bajo' ? 'selected' : '' ?>>Stock bajo</option>
    </select>

    <button type="submit" class="btn btn-secundario"><?= icono('buscar', 16) ?> Filtrar</button>
    <?php if ($hayFiltros): ?>
        <a class="btn btn-fantasma" href="productos.php">Limpiar</a>
    <?php endif; ?>
</form>

<section class="panel">
    <div class="panel-cuerpo sin-padding">
        <?php if (!$productos): ?>
            <div class="vacio">
                <?= icono('producto', 38) ?>
                <h3>No hay productos que coincidan</h3>
                <p>Prueba con otros filtros o registra un nuevo producto.</p>
                <a class="btn btn-primario" href="producto_form.php"><?= icono('mas', 17) ?> Nuevo producto</a>
            </div>
        <?php else: ?>
            <div class="tabla-envoltura">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Código</th>
                            <th>Categoría</th>
                            <th class="texto-der">Precio venta</th>
                            <th class="texto-centro">Stock</th>
                            <th class="texto-centro">Estado</th>
                            <th class="texto-der">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p):
                            $stock   = (int) $p['stock'];
                            $minimo  = (int) $p['stock_minimo'];
                            $clase   = clase_stock($stock, $minimo);
                            $iniciales = mb_strtoupper(mb_substr($p['marca'] ?: $p['nombre'], 0, 2));
                        ?>
                            <tr>
                                <td>
                                    <div class="producto-celda">
                                        <span class="mini-foto"><?= e($iniciales) ?></span>
                                        <div>
                                            <div class="producto-nombre"><?= e($p['nombre']) ?></div>
                                            <div class="producto-meta">
                                                <?= e($p['marca'] ?: 'Sin marca') ?>
                                                <?php if ($p['talla']): ?> · Talla <?= e($p['talla']) ?><?php endif; ?>
                                                <?php if ($p['color']): ?> · <?= e($p['color']) ?><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="codigo"><?= e($p['codigo']) ?></span></td>
                                <td><?= e($p['categoria'] ?? 'Sin categoría') ?></td>
                                <td class="texto-der">
                                    <div class="precio"><?= dinero($p['precio_venta']) ?><small>Costo <?= dinero($p['precio_compra']) ?></small></div>
                                </td>
                                <td class="texto-centro">
                                    <div class="stock-num <?= e($clase) ?>"><?= $stock ?></div>
                                    <span class="producto-meta"><?= e(texto_stock($stock, $minimo)) ?></span>
                                </td>
                                <td class="texto-centro">
                                    <?php if ($p['activo']): ?>
                                        <span class="badge badge-ok">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-neutro">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="acciones">
                                        <a class="btn-tabla" href="producto_form.php?id=<?= (int) $p['id'] ?>" title="Editar producto">
                                            <?= icono('editar', 16) ?>
                                        </a>
                                        <form method="post" action="productos.php">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="accion" value="estado">
                                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                            <button type="submit" class="btn-tabla" title="<?= $p['activo'] ? 'Desactivar' : 'Reactivar' ?>">
                                                <?= icono($p['activo'] ? 'x' : 'check', 16) ?>
                                            </button>
                                        </form>
                                        <form method="post" action="productos.php"
                                              data-confirmar="¿Eliminar este producto definitivamente? Esta acción no se puede deshacer.">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                            <button type="submit" class="btn-tabla peligro" title="Eliminar">
                                                <?= icono('basura', 16) ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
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
