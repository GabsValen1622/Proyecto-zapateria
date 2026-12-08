<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();
$pdo = db();

$id        = (int) ($_GET['id'] ?? 0);
$esEdicion = $id > 0;
$errores   = [];

$datos = [
    'codigo'        => '',
    'nombre'        => '',
    'descripcion'   => '',
    'categoria_id'  => '',
    'proveedor_id'  => '',
    'marca'         => '',
    'talla'         => '',
    'color'         => '',
    'precio_compra' => '0.00',
    'precio_venta'  => '0.00',
    'stock'         => '0',
    'stock_minimo'  => '5',
    'activo'        => '1',
];

if ($esEdicion) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        flash('error', 'El producto solicitado no existe.');
        redirigir('productos.php');
    }

    $datos = array_merge($datos, $producto);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();

    $id        = (int) ($_POST['id'] ?? 0);
    $esEdicion = $id > 0;

    $datos = [
        'codigo'        => trim((string) ($_POST['codigo'] ?? '')),
        'nombre'        => trim((string) ($_POST['nombre'] ?? '')),
        'descripcion'   => trim((string) ($_POST['descripcion'] ?? '')),
        'categoria_id'  => (string) ($_POST['categoria_id'] ?? ''),
        'proveedor_id'  => (string) ($_POST['proveedor_id'] ?? ''),
        'marca'         => trim((string) ($_POST['marca'] ?? '')),
        'talla'         => trim((string) ($_POST['talla'] ?? '')),
        'color'         => trim((string) ($_POST['color'] ?? '')),
        'precio_compra' => (string) ($_POST['precio_compra'] ?? '0'),
        'precio_venta'  => (string) ($_POST['precio_venta'] ?? '0'),
        'stock'         => (string) ($_POST['stock'] ?? '0'),
        'stock_minimo'  => (string) ($_POST['stock_minimo'] ?? '5'),
        'activo'        => (string) ($_POST['activo'] ?? '1'),
    ];

    if ($datos['codigo'] === '') {
        $errores[] = 'El código del producto es obligatorio.';
    } elseif (mb_strlen($datos['codigo']) > 40) {
        $errores[] = 'El código no puede exceder 40 caracteres.';
    }

    if ($datos['nombre'] === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    }

    if (!is_numeric($datos['precio_compra']) || (float) $datos['precio_compra'] < 0) {
        $errores[] = 'El precio de compra debe ser un número mayor o igual a cero.';
    }
    if (!is_numeric($datos['precio_venta']) || (float) $datos['precio_venta'] < 0) {
        $errores[] = 'El precio de venta debe ser un número mayor o igual a cero.';
    }
    if (!ctype_digit($datos['stock_minimo']) && !is_numeric($datos['stock_minimo'])) {
        $errores[] = 'El stock mínimo debe ser un número entero.';
    } elseif ((int) $datos['stock_minimo'] < 0) {
        $errores[] = 'El stock mínimo no puede ser negativo.';
    }

    if (!$esEdicion) {
        if (!ctype_digit($datos['stock']) && !is_numeric($datos['stock'])) {
            $errores[] = 'El stock inicial debe ser un número entero.';
        } elseif ((int) $datos['stock'] < 0) {
            $errores[] = 'El stock inicial no puede ser negativo.';
        }
    }

    // Código único
    if (!$errores) {
        $stmt = $pdo->prepare('SELECT id FROM productos WHERE lower(codigo) = lower(:codigo) AND id <> :id');
        $stmt->execute(['codigo' => $datos['codigo'], 'id' => $id]);
        if ($stmt->fetch()) {
            $errores[] = 'Ya existe otro producto con el código "' . $datos['codigo'] . '".';
        }
    }

    if (!$errores) {
        try {
            $pdo->beginTransaction();

            $precioCompra = (float) $datos['precio_compra'];
            $precioVenta  = (float) $datos['precio_venta'];
            $stockMinimo  = (int) $datos['stock_minimo'];
            $activo       = $datos['activo'] === '1';
            $categoria    = $datos['categoria_id'] !== '' ? (int) $datos['categoria_id'] : null;
            $proveedor    = $datos['proveedor_id'] !== '' ? (int) $datos['proveedor_id'] : null;

            if ($esEdicion) {
                $stmt = $pdo->prepare(
                    'UPDATE productos SET
                        codigo = :codigo, nombre = :nombre, descripcion = :descripcion,
                        categoria_id = :categoria, proveedor_id = :proveedor,
                        marca = :marca, talla = :talla, color = :color,
                        precio_compra = :precio_compra, precio_venta = :precio_venta,
                        stock_minimo = :stock_minimo, activo = :activo,
                        actualizado_en = now()
                     WHERE id = :id'
                );
                $stmt->execute([
                    'codigo'        => $datos['codigo'],
                    'nombre'        => $datos['nombre'],
                    'descripcion'   => $datos['descripcion'] !== '' ? $datos['descripcion'] : null,
                    'categoria'     => $categoria,
                    'proveedor'     => $proveedor,
                    'marca'         => $datos['marca'] !== '' ? $datos['marca'] : null,
                    'talla'         => $datos['talla'] !== '' ? $datos['talla'] : null,
                    'color'         => $datos['color'] !== '' ? $datos['color'] : null,
                    'precio_compra' => $precioCompra,
                    'precio_venta'  => $precioVenta,
                    'stock_minimo'  => $stockMinimo,
                    'activo'        => $activo,
                    'id'            => $id,
                ]);
                $mensaje = 'El producto se actualizó correctamente.';
            } else {
                $stockInicial = (int) $datos['stock'];

                $stmt = $pdo->prepare(
                    'INSERT INTO productos
                        (codigo, nombre, descripcion, categoria_id, proveedor_id, marca, talla, color,
                         precio_compra, precio_venta, stock, stock_minimo, activo)
                     VALUES
                        (:codigo, :nombre, :descripcion, :categoria, :proveedor, :marca, :talla, :color,
                         :precio_compra, :precio_venta, :stock, :stock_minimo, :activo)
                     RETURNING id'
                );
                $stmt->execute([
                    'codigo'        => $datos['codigo'],
                    'nombre'        => $datos['nombre'],
                    'descripcion'   => $datos['descripcion'] !== '' ? $datos['descripcion'] : null,
                    'categoria'     => $categoria,
                    'proveedor'     => $proveedor,
                    'marca'         => $datos['marca'] !== '' ? $datos['marca'] : null,
                    'talla'         => $datos['talla'] !== '' ? $datos['talla'] : null,
                    'color'         => $datos['color'] !== '' ? $datos['color'] : null,
                    'precio_compra' => $precioCompra,
                    'precio_venta'  => $precioVenta,
                    'stock'         => $stockInicial,
                    'stock_minimo'  => $stockMinimo,
                    'activo'        => $activo,
                ]);
                $nuevoId = (int) $stmt->fetchColumn();
                $mensaje = 'El producto se registró correctamente.';

                if ($stockInicial > 0) {
                    $stmt = $pdo->prepare(
                        'INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id)
                         VALUES (:producto, \'entrada\', :cantidad, \'Inventario inicial\', :usuario)'
                    );
                    $stmt->execute([
                        'producto' => $nuevoId,
                        'cantidad' => $stockInicial,
                        'usuario'  => usuario()['id'],
                    ]);
                }
            }

            $pdo->commit();
            flash('exito', $mensaje);
            redirigir('productos.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() === '23505') {
                $errores[] = 'Ya existe otro producto con ese código.';
            } else {
                $errores[] = 'Ocurrió un error al guardar: ' . $e->getMessage();
            }
        }
    }
}

$categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
$proveedores = $pdo->query('SELECT id, nombre FROM proveedores ORDER BY nombre')->fetchAll();

$titulo    = $esEdicion ? 'Editar producto' : 'Nuevo producto';
$subtitulo = $esEdicion ? 'Actualiza la ficha de ' . ($datos['nombre'] ?: 'producto') . '.' : 'Registra un nuevo modelo en el catálogo.';
$activo    = 'productos';

require __DIR__ . '/includes/header.php';
?>

<div class="form-caja">
    <?php if ($errores): ?>
        <ul class="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="producto_form.php<?= $esEdicion ? '?id=' . $id : '' ?>" class="tarjeta">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= $esEdicion ? $id : 0 ?>">

        <div class="tarjeta-cabecera">
            <span class="tarjeta-titulo"><?= icono('producto', 19) ?><h2>Ficha del producto</h2></span>
        </div>

        <div class="tarjeta-cuerpo">
            <h3 class="titulo-seccion"><?= icono('categoria', 17) ?> Datos generales</h3>

            <div class="form-grid">
                <div class="campo">
                    <label for="codigo">Código <span class="req">*</span></label>
                    <input type="text" id="codigo" name="codigo" value="<?= e($datos['codigo']) ?>" maxlength="40" required placeholder="ZP-001">
                </div>

                <div class="campo">
                    <label for="nombre">Nombre del producto <span class="req">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="150" required placeholder="Nike Air Zoom Pegasus 40">
                </div>

                <div class="campo">
                    <label for="categoria_id">Categoría</label>
                    <select id="categoria_id" name="categoria_id">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= (string) $c['id'] === (string) $datos['categoria_id'] ? 'selected' : '' ?>>
                                <?= e($c['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="proveedor_id">Proveedor</label>
                    <select id="proveedor_id" name="proveedor_id">
                        <option value="">Sin proveedor</option>
                        <?php foreach ($proveedores as $pr): ?>
                            <option value="<?= (int) $pr['id'] ?>" <?= (string) $pr['id'] === (string) $datos['proveedor_id'] ? 'selected' : '' ?>>
                                <?= e($pr['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca" value="<?= e($datos['marca']) ?>" maxlength="80" placeholder="Nike">
                </div>

                <div class="campo">
                    <label for="color">Color</label>
                    <input type="text" id="color" name="color" value="<?= e($datos['color']) ?>" maxlength="40" placeholder="Negro">
                </div>

                <div class="campo">
                    <label for="talla">Talla</label>
                    <input type="text" id="talla" name="talla" value="<?= e($datos['talla']) ?>" maxlength="10" placeholder="27">
                </div>

                <div class="campo">
                    <label for="activo">Estado</label>
                    <select id="activo" name="activo">
                        <option value="1" <?= $datos['activo'] === '1' || $datos['activo'] === true || $datos['activo'] === 't' ? 'selected' : '' ?>>Activo (visible en catálogo)</option>
                        <option value="0" <?= $datos['activo'] === '0' || $datos['activo'] === false || $datos['activo'] === 'f' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>

                <div class="campo ancho">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" maxlength="1000" placeholder="Características, material, uso recomendado…"><?= e($datos['descripcion']) ?></textarea>
                </div>
            </div>

            <h3 class="titulo-seccion" style="margin-top: 26px;"><?= icono('dinero', 17) ?> Precios e inventario</h3>

            <div class="form-grid form-grid-3">
                <div class="campo">
                    <label for="precio_compra">Precio de compra</label>
                    <input type="number" id="precio_compra" name="precio_compra" value="<?= e($datos['precio_compra']) ?>" min="0" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="precio_venta">Precio de venta <span class="req">*</span></label>
                    <input type="number" id="precio_venta" name="precio_venta" value="<?= e($datos['precio_venta']) ?>" min="0" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="stock_minimo">Stock mínimo</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" value="<?= e($datos['stock_minimo']) ?>" min="0" step="1" required>
                </div>

                <div class="campo ancho">
                    <label for="stock"><?= $esEdicion ? 'Stock actual' : 'Stock inicial' ?></label>
                    <?php if ($esEdicion): ?>
                        <input type="number" id="stock" value="<?= (int) $datos['stock'] ?>" disabled>
                        <span class="pista">El stock se modifica desde <a href="movimientos.php">Movimientos</a> para conservar el historial.</span>
                    <?php else: ?>
                        <input type="number" id="stock" name="stock" value="<?= e($datos['stock']) ?>" min="0" step="1">
                        <span class="pista">Si es mayor a cero, se registrará una entrada por "Inventario inicial".</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-acciones">
                <a class="btn btn-secundario" href="productos.php">Cancelar</a>
                <button type="submit" class="btn btn-primario">
                    <?= icono('check', 17) ?> <?= $esEdicion ? 'Guardar cambios' : 'Registrar producto' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
