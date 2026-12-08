<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();
$pdo = db();

$errores = [];
$editarId = (int) ($_GET['editar'] ?? 0);
$form = ['id' => 0, 'nombre' => '', 'contacto' => '', 'telefono' => '', 'email' => '', 'direccion' => ''];

if ($editarId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM proveedores WHERE id = :id');
    $stmt->execute(['id' => $editarId]);
    $proveedor = $stmt->fetch();
    if ($proveedor) {
        $form = $proveedor;
    } else {
        flash('error', 'El proveedor solicitado no existe.');
        redirigir('proveedores.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $accion = (string) ($_POST['accion'] ?? '');

    if ($accion === 'eliminar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT count(*) FROM productos WHERE proveedor_id = :id');
        $stmt->execute(['id' => $id]);

        if ((int) $stmt->fetchColumn() > 0) {
            flash('error', 'No se puede eliminar: el proveedor tiene productos asociados.');
        } else {
            $stmt = $pdo->prepare('DELETE FROM proveedores WHERE id = :id');
            $stmt->execute(['id' => $id]);
            flash('exito', 'Proveedor eliminado.');
        }
        redirigir('proveedores.php');
    }

    if ($accion === 'guardar') {
        $id = (int) ($_POST['id'] ?? 0);

        $form = [
            'id'        => $id,
            'nombre'    => trim((string) ($_POST['nombre'] ?? '')),
            'contacto'  => trim((string) ($_POST['contacto'] ?? '')),
            'telefono'  => trim((string) ($_POST['telefono'] ?? '')),
            'email'     => trim((string) ($_POST['email'] ?? '')),
            'direccion' => trim((string) ($_POST['direccion'] ?? '')),
        ];

        if ($form['nombre'] === '') {
            $errores[] = 'El nombre del proveedor es obligatorio.';
        }
        if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no tiene un formato válido.';
        }

        if (!$errores) {
            $valores = [
                'nombre'    => $form['nombre'],
                'contacto'  => $form['contacto'] !== '' ? $form['contacto'] : null,
                'telefono'  => $form['telefono'] !== '' ? $form['telefono'] : null,
                'email'     => $form['email'] !== '' ? $form['email'] : null,
                'direccion' => $form['direccion'] !== '' ? $form['direccion'] : null,
            ];

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE proveedores
                        SET nombre = :nombre, contacto = :contacto, telefono = :telefono,
                            email = :email, direccion = :direccion
                      WHERE id = :id'
                );
                $stmt->execute($valores + ['id' => $id]);
                flash('exito', 'Proveedor actualizado.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO proveedores (nombre, contacto, telefono, email, direccion)
                     VALUES (:nombre, :contacto, :telefono, :email, :direccion)'
                );
                $stmt->execute($valores);
                flash('exito', 'Proveedor creado.');
            }
            redirigir('proveedores.php');
        }
    }
}

$proveedores = $pdo->query(
    'SELECT pr.*, count(p.id) AS productos
       FROM proveedores pr
       LEFT JOIN productos p ON p.proveedor_id = pr.id
      GROUP BY pr.id
      ORDER BY pr.nombre'
)->fetchAll();

$titulo    = 'Proveedores';
$subtitulo = 'Directorio de distribuidores y contactos de compra.';
$activo    = 'proveedores';

require __DIR__ . '/includes/header.php';
?>

<div class="grid-admin">
    <section class="tarjeta">
        <div class="tarjeta-cabecera">
            <span class="tarjeta-titulo"><?= icono($form['id'] > 0 ? 'editar' : 'mas', 18) ?></span>
            <h2><?= $form['id'] > 0 ? 'Editar proveedor' : 'Nuevo proveedor' ?></h2>
        </div>
        <div class="tarjeta-cuerpo">
            <?php if ($errores): ?>
                <ul class="errores">
                    <?php foreach ($errores as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="proveedores.php">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">

                <div class="campo" style="margin-bottom: 13px;">
                    <label for="nombre">Nombre o razón social <span class="req">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= e($form['nombre']) ?>" maxlength="150" required placeholder="Distribuidora…">
                </div>

                <div class="campo" style="margin-bottom: 13px;">
                    <label for="contacto">Persona de contacto</label>
                    <input type="text" id="contacto" name="contacto" value="<?= e($form['contacto']) ?>" maxlength="120" placeholder="Nombre del vendedor">
                </div>

                <div class="campo" style="margin-bottom: 13px;">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="<?= e($form['telefono']) ?>" maxlength="30" placeholder="818-000-0000">
                </div>

                <div class="campo" style="margin-bottom: 13px;">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="<?= e($form['email']) ?>" maxlength="150" placeholder="ventas@proveedor.com">
                </div>

                <div class="campo" style="margin-bottom: 18px;">
                    <label for="direccion">Dirección</label>
                    <textarea id="direccion" name="direccion" maxlength="500" placeholder="Calle, número, ciudad…"><?= e($form['direccion']) ?></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primario btn-bloque">
                        <?= icono('check', 17) ?> <?= $form['id'] > 0 ? 'Guardar' : 'Crear' ?>
                    </button>
                    <?php if ($form['id'] > 0): ?>
                        <a class="btn btn-secundario" href="proveedores.php">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <section class="tarjeta">
        <div class="tarjeta-cabecera">
            <span class="tarjeta-titulo"><?= icono('proveedor', 18) ?></span>
            <h2>Proveedores registrados</h2>
            <span class="badge badge-neutro"><?= count($proveedores) ?></span>
        </div>

        <?php if (!$proveedores): ?>
            <div class="vacio">
                <?= icono('proveedor', 36) ?>
                <h3>Aún no hay proveedores</h3>
                <p>Agrega el primero con el formulario de la izquierda.</p>
            </div>
        <?php else: ?>
            <div class="lista-entidad">
                <?php foreach ($proveedores as $pr): ?>
                    <div class="fila-entidad">
                        <span class="mini-foto"><?= e(mb_strtoupper(mb_substr($pr['nombre'], 0, 2))) ?></span>
                        <div class="entidad-info">
                            <strong><?= e($pr['nombre']) ?></strong>
                            <span>
                                <?= e($pr['contacto'] ?: 'Sin contacto') ?>
                                <?php if ($pr['telefono']): ?> · <?= e($pr['telefono']) ?><?php endif; ?>
                                <?php if ($pr['email']): ?> · <?= e($pr['email']) ?><?php endif; ?>
                            </span>
                        </div>
                        <span class="entidad-conteo"><?= (int) $pr['productos'] ?> producto<?= (int) $pr['productos'] === 1 ? '' : 's' ?></span>
                        <div class="acciones">
                            <a class="btn-tabla" href="proveedores.php?editar=<?= (int) $pr['id'] ?>" title="Editar"><?= icono('editar', 15) ?></a>
                            <form method="post" action="proveedores.php" data-confirmar="¿Eliminar el proveedor «<?= e($pr['nombre']) ?>»?">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= (int) $pr['id'] ?>">
                                <button type="submit" class="btn-tabla peligro" title="Eliminar"><?= icono('basura', 15) ?></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
