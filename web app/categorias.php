<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

requiere_login();
$pdo = db();

$errores = [];
$editarId = (int) ($_GET['editar'] ?? 0);
$form = ['id' => 0, 'nombre' => '', 'descripcion' => ''];

if ($editarId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM categorias WHERE id = :id');
    $stmt->execute(['id' => $editarId]);
    $categoria = $stmt->fetch();
    if ($categoria) {
        $form = $categoria;
    } else {
        flash('error', 'La categoría solicitada no existe.');
        redirigir('categorias.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $accion = (string) ($_POST['accion'] ?? '');

    if ($accion === 'eliminar') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT count(*) FROM productos WHERE categoria_id = :id');
        $stmt->execute(['id' => $id]);

        if ((int) $stmt->fetchColumn() > 0) {
            flash('error', 'No se puede eliminar: la categoría tiene productos asignados.');
        } else {
            $stmt = $pdo->prepare('DELETE FROM categorias WHERE id = :id');
            $stmt->execute(['id' => $id]);
            flash('exito', 'Categoría eliminada.');
        }
        redirigir('categorias.php');
    }

    if ($accion === 'guardar') {
        $id          = (int) ($_POST['id'] ?? 0);
        $form['id']  = $id;
        $form['nombre']      = trim((string) ($_POST['nombre'] ?? ''));
        $form['descripcion'] = trim((string) ($_POST['descripcion'] ?? ''));

        if ($form['nombre'] === '') {
            $errores[] = 'El nombre de la categoría es obligatorio.';
        } elseif (mb_strlen($form['nombre']) > 80) {
            $errores[] = 'El nombre no puede exceder 80 caracteres.';
        }

        if (!$errores) {
            $stmt = $pdo->prepare('SELECT id FROM categorias WHERE lower(nombre) = lower(:nombre) AND id <> :id');
            $stmt->execute(['nombre' => $form['nombre'], 'id' => $id]);
            if ($stmt->fetch()) {
                $errores[] = 'Ya existe una categoría con ese nombre.';
            }
        }

        if (!$errores) {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id');
                $stmt->execute([
                    'nombre'      => $form['nombre'],
                    'descripcion' => $form['descripcion'] !== '' ? $form['descripcion'] : null,
                    'id'          => $id,
                ]);
                flash('exito', 'Categoría actualizada.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)');
                $stmt->execute([
                    'nombre'      => $form['nombre'],
                    'descripcion' => $form['descripcion'] !== '' ? $form['descripcion'] : null,
                ]);
                flash('exito', 'Categoría creada.');
            }
            redirigir('categorias.php');
        }
    }
}

$categorias = $pdo->query(
    'SELECT c.*, count(p.id) AS productos, COALESCE(sum(p.stock), 0) AS unidades
       FROM categorias c
       LEFT JOIN productos p ON p.categoria_id = c.id
      GROUP BY c.id
      ORDER BY c.nombre'
)->fetchAll();

$titulo    = 'Categorías';
$subtitulo = 'Organiza el catálogo por tipo de calzado.';
$activo    = 'categorias';

require __DIR__ . '/includes/header.php';
?>

<div class="grid-admin">
    <section class="tarjeta">
        <div class="tarjeta-cabecera">
            <span class="tarjeta-titulo"><?= icono($form['id'] > 0 ? 'editar' : 'mas', 18) ?></span>
            <h2><?= $form['id'] > 0 ? 'Editar categoría' : 'Nueva categoría' ?></h2>
        </div>
        <div class="tarjeta-cuerpo">
            <?php if ($errores): ?>
                <ul class="errores">
                    <?php foreach ($errores as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="categorias.php">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">

                <div class="campo" style="margin-bottom: 14px;">
                    <label for="nombre">Nombre <span class="req">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= e($form['nombre']) ?>" maxlength="80" required placeholder="Ej. Deportivo">
                </div>

                <div class="campo" style="margin-bottom: 18px;">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" maxlength="500" placeholder="Describe qué calzado incluye…"><?= e($form['descripcion']) ?></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primario btn-bloque">
                        <?= icono('check', 17) ?> <?= $form['id'] > 0 ? 'Guardar' : 'Crear' ?>
                    </button>
                    <?php if ($form['id'] > 0): ?>
                        <a class="btn btn-secundario" href="categorias.php">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <section class="tarjeta">
        <div class="tarjeta-cabecera">
            <span class="tarjeta-titulo"><?= icono('categoria', 18) ?></span>
            <h2>Categorías existentes</h2>
            <span class="badge badge-neutro"><?= count($categorias) ?></span>
        </div>

        <?php if (!$categorias): ?>
            <div class="vacio">
                <?= icono('categoria', 36) ?>
                <h3>Aún no hay categorías</h3>
                <p>Crea la primera con el formulario de la izquierda.</p>
            </div>
        <?php else: ?>
            <div class="lista-entidad">
                <?php foreach ($categorias as $c): ?>
                    <div class="fila-entidad">
                        <span class="mini-foto"><?= e(mb_strtoupper(mb_substr($c['nombre'], 0, 2))) ?></span>
                        <div class="entidad-info">
                            <strong><?= e($c['nombre']) ?></strong>
                            <span><?= e($c['descripcion'] ?: 'Sin descripción') ?></span>
                        </div>
                        <span class="entidad-conteo">
                            <?= (int) $c['productos'] ?> producto<?= (int) $c['productos'] === 1 ? '' : 's' ?>
                            · <?= (int) $c['unidades'] ?> uds.
                        </span>
                        <div class="acciones">
                            <a class="btn-tabla" href="categorias.php?editar=<?= (int) $c['id'] ?>" title="Editar"><?= icono('editar', 15) ?></a>
                            <form method="post" action="categorias.php" data-confirmar="¿Eliminar la categoría «<?= e($c['nombre']) ?>»?">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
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
