<?php
declare(strict_types=1);

/**
 * API JSON de la app móvil Piso Firme.
 *
 * Reutiliza la misma base de datos y la misma sesión PHP que la web.
 * Todas las peticiones que modifican datos exigen el token CSRF
 * enviado en la cabecera X-CSRF-Token.
 */

require_once __DIR__ . '/../web app/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ------------------------------------------------------------
   Utilidades
   ------------------------------------------------------------ */
function json_salida(array $datos, int $estado = 200): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function error_json(string $mensaje, int $estado = 400): never
{
    json_salida(['ok' => false, 'error' => $mensaje], $estado);
}

function cuerpo_json(): array
{
    $crudo = file_get_contents('php://input');
    if ($crudo === false || $crudo === '') {
        return [];
    }
    $datos = json_decode($crudo, true);
    return is_array($datos) ? $datos : [];
}

function a_entero(mixed $valor): int
{
    return (int) $valor;
}

function a_decimal(mixed $valor): float
{
    return round((float) $valor, 2);
}

function a_booleano(mixed $valor): bool
{
    return $valor === true || $valor === 1 || $valor === '1' || $valor === 't' || $valor === 'true';
}

function db_api(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            "pgsql:host=%s;port=%s;dbname=%s;options='--client_encoding=UTF8'",
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}

function usuario_api(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function csrf_api(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verificar_csrf_api(): void
{
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($enviado) || $enviado === '' || !hash_equals(csrf_api(), $enviado)) {
        error_json('La sesión expiró. Cierra y vuelve a abrir la app.', 419);
    }
}

function requiere_api_login(): array
{
    $usuario = usuario_api();
    if (!$usuario) {
        error_json('Inicia sesión para continuar.', 401);
    }
    return $usuario;
}

function normalizar_producto(array $p): array
{
    $p['id']            = a_entero($p['id'] ?? 0);
    $p['categoria_id']  = ($p['categoria_id'] ?? null) !== null ? a_entero($p['categoria_id']) : null;
    $p['proveedor_id']  = ($p['proveedor_id'] ?? null) !== null ? a_entero($p['proveedor_id']) : null;
    $p['precio_compra'] = a_decimal($p['precio_compra'] ?? 0);
    $p['precio_venta']  = a_decimal($p['precio_venta'] ?? 0);
    $p['stock']         = a_entero($p['stock'] ?? 0);
    $p['stock_minimo']  = a_entero($p['stock_minimo'] ?? 0);
    $p['activo']        = a_booleano($p['activo'] ?? false);
    return $p;
}

/* ------------------------------------------------------------
   Enrutamiento
   ------------------------------------------------------------ */
$ruta   = (string) ($_GET['ruta'] ?? 'sesion');
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $pdo = db_api();

    switch ($ruta) {

        /* ---------------- Sesión ---------------- */
        case 'sesion':
            json_salida([
                'ok'          => true,
                'autenticado' => usuario_api() !== null,
                'usuario'     => usuario_api(),
                'csrf'        => csrf_api(),
                'tienda'      => TIENDA_NOMBRE,
                'lema'        => TIENDA_LEMA,
            ]);

        case 'login':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            verificar_csrf_api();

            $datos    = cuerpo_json();
            $email    = trim((string) ($datos['email'] ?? ''));
            $password = (string) ($datos['password'] ?? '');

            if ($email === '' || $password === '') {
                error_json('Escribe tu correo y contraseña.', 422);
            }

            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE lower(email) = lower(:email) AND activo = TRUE LIMIT 1');
            $stmt->execute(['email' => $email]);
            $u = $stmt->fetch();

            if (!$u || !password_verify($password, (string) $u['password_hash'])) {
                error_json('Correo o contraseña incorrectos.', 401);
            }

            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id'     => a_entero($u['id']),
                'nombre' => (string) $u['nombre'],
                'email'  => (string) $u['email'],
                'rol'    => (string) $u['rol'],
            ];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));

            json_salida([
                'ok'      => true,
                'usuario' => $_SESSION['usuario'],
                'csrf'    => $_SESSION['csrf'],
                'mensaje' => '¡Bienvenido de nuevo, ' . $u['nombre'] . '!',
            ]);

        case 'logout':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            verificar_csrf_api();
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) ($params['secure'] ?? false), (bool) ($params['httponly'] ?? true));
            }
            session_destroy();
            json_salida(['ok' => true, 'mensaje' => 'Sesión cerrada.']);

        /* ---------------- Panel ---------------- */
        case 'panel':
            requiere_api_login();

            $stats = [
                'productos' => a_entero($pdo->query('SELECT count(*) FROM productos WHERE activo')->fetchColumn()),
                'unidades'  => a_entero($pdo->query('SELECT COALESCE(SUM(stock), 0) FROM productos WHERE activo')->fetchColumn()),
                'valor'     => a_decimal($pdo->query('SELECT COALESCE(SUM(stock * precio_venta), 0) FROM productos WHERE activo')->fetchColumn()),
                'alertas'   => a_entero($pdo->query('SELECT count(*) FROM productos WHERE activo AND stock <= stock_minimo')->fetchColumn()),
                'agotados'  => a_entero($pdo->query('SELECT count(*) FROM productos WHERE activo AND stock = 0')->fetchColumn()),
            ];

            $stmt = $pdo->query(
                'SELECT p.id, p.codigo, p.nombre, p.stock, p.stock_minimo, p.marca, c.nombre AS categoria
                   FROM productos p
                   LEFT JOIN categorias c ON c.id = p.categoria_id
                  WHERE p.activo AND p.stock <= p.stock_minimo
                  ORDER BY p.stock ASC, p.nombre ASC
                  LIMIT 6'
            );
            $bajoStock = array_map('normalizar_producto', $stmt->fetchAll());

            $recientes = $pdo->query(
                'SELECT m.id, m.tipo, m.cantidad, m.motivo, m.creado_en,
                        p.nombre AS producto, p.codigo, u.nombre AS usuario
                   FROM movimientos m
                   JOIN productos p ON p.id = m.producto_id
                   LEFT JOIN usuarios u ON u.id = m.usuario_id
                  ORDER BY m.creado_en DESC
                  LIMIT 6'
            )->fetchAll();
            foreach ($recientes as &$m) {
                $m['id']       = a_entero($m['id']);
                $m['cantidad'] = a_entero($m['cantidad']);
            }
            unset($m);

            $porCategoria = $pdo->query(
                'SELECT c.nombre, COALESCE(SUM(p.stock), 0) AS unidades
                   FROM categorias c
                   LEFT JOIN productos p ON p.categoria_id = c.id AND p.activo = TRUE
                  GROUP BY c.id, c.nombre
                  ORDER BY unidades DESC, c.nombre ASC'
            )->fetchAll();
            foreach ($porCategoria as &$categoria) {
                $categoria['unidades'] = a_entero($categoria['unidades']);
            }
            unset($categoria);

            json_salida([
                'ok'           => true,
                'stats'        => $stats,
                'bajo_stock'   => $bajoStock,
                'recientes'    => $recientes,
                'categorias'   => $porCategoria,
                'usuario'      => usuario_api(),
            ]);

        /* ---------------- Catálogos ---------------- */
        case 'catalogos':
            requiere_api_login();

            $categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
            $proveedores = $pdo->query('SELECT id, nombre FROM proveedores ORDER BY nombre')->fetchAll();
            $productos = $pdo->query('SELECT id, codigo, nombre, stock FROM productos WHERE activo = TRUE ORDER BY nombre')->fetchAll();

            foreach ($categorias as &$c) {
                $c['id'] = a_entero($c['id']);
            }
            unset($c);
            foreach ($proveedores as &$pr) {
                $pr['id'] = a_entero($pr['id']);
            }
            unset($pr);
            foreach ($productos as &$p) {
                $p['id']    = a_entero($p['id']);
                $p['stock'] = a_entero($p['stock']);
            }
            unset($p);

            json_salida([
                'ok'          => true,
                'categorias'  => $categorias,
                'proveedores' => $proveedores,
                'productos'   => $productos,
            ]);

        /* ---------------- Productos ---------------- */
        case 'productos':
            requiere_api_login();

            $q       = trim((string) ($_GET['q'] ?? ''));
            $cat     = a_entero($_GET['categoria'] ?? 0);
            $estado  = (string) ($_GET['estado'] ?? 'todos');
            $pagina  = max(1, a_entero($_GET['pagina'] ?? 1));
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
            $total = a_entero($stmt->fetchColumn());

            $paginas = max(1, (int) ceil($total / $porPagina));
            $pagina  = min($pagina, $paginas);
            $offset  = ($pagina - 1) * $porPagina;

            $stmt = $pdo->prepare(
                'SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
                   FROM productos p
                   LEFT JOIN categorias c ON c.id = p.categoria_id
                   LEFT JOIN proveedores pr ON pr.id = p.proveedor_id'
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

            $productos = array_map('normalizar_producto', $stmt->fetchAll());

            $categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
            foreach ($categorias as &$c) {
                $c['id'] = a_entero($c['id']);
            }
            unset($c);

            json_salida([
                'ok'         => true,
                'items'      => $productos,
                'total'      => $total,
                'pagina'     => $pagina,
                'paginas'    => $paginas,
                'categorias' => $categorias,
            ]);

        case 'producto':
            requiere_api_login();
            $id = a_entero($_GET['id'] ?? 0);
            if ($id <= 0) {
                error_json('Producto no válido.', 422);
            }

            $stmt = $pdo->prepare(
                'SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
                   FROM productos p
                   LEFT JOIN categorias c ON c.id = p.categoria_id
                   LEFT JOIN proveedores pr ON pr.id = p.proveedor_id
                  WHERE p.id = :id'
            );
            $stmt->execute(['id' => $id]);
            $producto = $stmt->fetch();

            if (!$producto) {
                error_json('El producto no existe.', 404);
            }

            json_salida(['ok' => true, 'producto' => normalizar_producto($producto)]);

        case 'producto-guardar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            $usuario = requiere_api_login();
            verificar_csrf_api();

            $datos = cuerpo_json();
            $id    = a_entero($datos['id'] ?? 0);
            $esEdicion = $id > 0;

            $codigo       = trim((string) ($datos['codigo'] ?? ''));
            $nombre       = trim((string) ($datos['nombre'] ?? ''));
            $descripcion  = trim((string) ($datos['descripcion'] ?? ''));
            $categoriaId  = a_entero($datos['categoria_id'] ?? 0);
            $proveedorId  = a_entero($datos['proveedor_id'] ?? 0);
            $marca        = trim((string) ($datos['marca'] ?? ''));
            $talla        = trim((string) ($datos['talla'] ?? ''));
            $color        = trim((string) ($datos['color'] ?? ''));
            $precioCompra = (string) ($datos['precio_compra'] ?? '0');
            $precioVenta  = (string) ($datos['precio_venta'] ?? '0');
            $stockMinimo  = (string) ($datos['stock_minimo'] ?? '5');
            $stockInicial = (string) ($datos['stock'] ?? '0');
            $activo       = a_booleano($datos['activo'] ?? true);

            $errores = [];

            if ($codigo === '') {
                $errores[] = 'El código es obligatorio.';
            } elseif (mb_strlen($codigo) > 40) {
                $errores[] = 'El código no puede exceder 40 caracteres.';
            }
            if ($nombre === '') {
                $errores[] = 'El nombre es obligatorio.';
            } elseif (mb_strlen($nombre) > 150) {
                $errores[] = 'El nombre no puede exceder 150 caracteres.';
            }
            if (!is_numeric($precioCompra) || (float) $precioCompra < 0) {
                $errores[] = 'El precio de compra debe ser mayor o igual a cero.';
            }
            if (!is_numeric($precioVenta) || (float) $precioVenta < 0) {
                $errores[] = 'El precio de venta debe ser mayor o igual a cero.';
            }
            if (!is_numeric($stockMinimo) || (int) $stockMinimo < 0) {
                $errores[] = 'El stock mínimo debe ser un entero mayor o igual a cero.';
            }
            if (!$esEdicion && (!is_numeric($stockInicial) || (int) $stockInicial < 0)) {
                $errores[] = 'El stock inicial debe ser un entero mayor o igual a cero.';
            }

            if (!$errores) {
                $stmt = $pdo->prepare('SELECT id FROM productos WHERE lower(codigo) = lower(:codigo) AND id <> :id');
                $stmt->execute(['codigo' => $codigo, 'id' => $id]);
                if ($stmt->fetch()) {
                    $errores[] = 'Ya existe otro producto con el código "' . $codigo . '".';
                }
            }

            if ($errores) {
                error_json(implode(' ', $errores), 422);
            }

            try {
                $pdo->beginTransaction();

                $valores = [
                    'codigo'        => $codigo,
                    'nombre'        => $nombre,
                    'descripcion'   => $descripcion !== '' ? $descripcion : null,
                    'categoria'     => $categoriaId > 0 ? $categoriaId : null,
                    'proveedor'     => $proveedorId > 0 ? $proveedorId : null,
                    'marca'         => $marca !== '' ? $marca : null,
                    'talla'         => $talla !== '' ? $talla : null,
                    'color'         => $color !== '' ? $color : null,
                    'precio_compra' => (float) $precioCompra,
                    'precio_venta'  => (float) $precioVenta,
                    'stock_minimo'  => (int) $stockMinimo,
                    'activo'        => $activo,
                ];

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
                    $stmt->execute($valores + ['id' => $id]);
                    $mensaje = 'Producto actualizado correctamente.';
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO productos
                            (codigo, nombre, descripcion, categoria_id, proveedor_id, marca, talla, color,
                             precio_compra, precio_venta, stock, stock_minimo, activo)
                         VALUES
                            (:codigo, :nombre, :descripcion, :categoria, :proveedor, :marca, :talla, :color,
                             :precio_compra, :precio_venta, :stock, :stock_minimo, :activo)
                         RETURNING id'
                    );
                    $stmt->execute($valores + ['stock' => (int) $stockInicial]);
                    $id = a_entero($stmt->fetchColumn());
                    $mensaje = 'Producto registrado correctamente.';

                    if ((int) $stockInicial > 0) {
                        $stmt = $pdo->prepare(
                            'INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id)
                             VALUES (:producto, \'entrada\', :cantidad, \'Inventario inicial\', :usuario)'
                        );
                        $stmt->execute([
                            'producto' => $id,
                            'cantidad' => (int) $stockInicial,
                            'usuario'  => $usuario['id'],
                        ]);
                    }
                }

                $pdo->commit();
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($e->getCode() === '23505') {
                    error_json('Ya existe otro producto con ese código.', 409);
                }
                throw $e;
            }

            json_salida(['ok' => true, 'id' => $id, 'mensaje' => $mensaje]);

        case 'producto-estado':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $id = a_entero(cuerpo_json()['id'] ?? 0);
            if ($id <= 0) {
                error_json('Producto no válido.', 422);
            }

            $stmt = $pdo->prepare('UPDATE productos SET activo = NOT activo, actualizado_en = now() WHERE id = :id RETURNING activo');
            $stmt->execute(['id' => $id]);
            $fila = $stmt->fetch();
            if (!$fila) {
                error_json('El producto no existe.', 404);
            }
            $nuevo = a_booleano($fila['activo']);

            json_salida([
                'ok'      => true,
                'activo'  => $nuevo,
                'mensaje' => $nuevo ? 'Producto reactivado.' : 'Producto desactivado.',
            ]);

        case 'producto-eliminar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $id = a_entero(cuerpo_json()['id'] ?? 0);
            if ($id <= 0) {
                error_json('Producto no válido.', 422);
            }

            $stmt = $pdo->prepare('SELECT count(*) FROM movimientos WHERE producto_id = :id');
            $stmt->execute(['id' => $id]);
            if (a_entero($stmt->fetchColumn()) > 0) {
                error_json('No se puede eliminar: el producto tiene movimientos registrados. Desactívalo en su lugar.', 409);
            }

            $stmt = $pdo->prepare('DELETE FROM productos WHERE id = :id');
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount() === 0) {
                error_json('El producto no existe.', 404);
            }

            json_salida(['ok' => true, 'mensaje' => 'Producto eliminado definitivamente.']);

        /* ---------------- Movimientos ---------------- */
        case 'movimientos':
            requiere_api_login();

            $tipo    = (string) ($_GET['tipo'] ?? 'todos');
            $q       = trim((string) ($_GET['q'] ?? ''));
            $pagina  = max(1, a_entero($_GET['pagina'] ?? 1));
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
            $total = a_entero($stmt->fetchColumn());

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
            foreach ($movimientos as &$m) {
                $m['id']          = a_entero($m['id']);
                $m['producto_id'] = a_entero($m['producto_id']);
                $m['cantidad']    = a_entero($m['cantidad']);
                $m['stock_actual'] = a_entero($m['stock_actual']);
            }
            unset($m);

            json_salida([
                'ok'       => true,
                'items'    => $movimientos,
                'total'    => $total,
                'pagina'   => $pagina,
                'paginas'  => $paginas,
            ]);

        case 'movimiento':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            $usuario = requiere_api_login();
            verificar_csrf_api();

            $datos      = cuerpo_json();
            $productoId = a_entero($datos['producto_id'] ?? 0);
            $tipo       = (string) ($datos['tipo'] ?? 'entrada');
            $cantidad   = a_entero($datos['cantidad'] ?? 0);
            $motivo     = trim((string) ($datos['motivo'] ?? ''));

            $errores = [];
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

            if ($errores) {
                error_json(implode(' ', $errores), 422);
            }

            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare('SELECT id, nombre, stock FROM productos WHERE id = :id AND activo = TRUE FOR UPDATE');
                $stmt->execute(['id' => $productoId]);
                $producto = $stmt->fetch();

                if (!$producto) {
                    $pdo->rollBack();
                    error_json('El producto no existe o está inactivo.', 404);
                }

                $stockActual = a_entero($producto['stock']);

                if ($tipo === 'salida' && $cantidad > $stockActual) {
                    $pdo->rollBack();
                    error_json('No hay suficiente stock de «' . $producto['nombre'] . '». Disponible: ' . $stockActual . ' unidades.', 409);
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
                    'usuario'  => $usuario['id'],
                ]);

                $pdo->commit();
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }

            json_salida([
                'ok'         => true,
                'stock'      => $nuevoStock,
                'mensaje'    => ucfirst($tipo) . ' de ' . $cantidad . ' unidad(es) registrada. Nuevo stock: ' . $nuevoStock . '.',
            ]);

        /* ---------------- Categorías ---------------- */
        case 'categorias':
            requiere_api_login();

            $categorias = $pdo->query(
                'SELECT c.*, count(p.id) AS productos, COALESCE(sum(p.stock), 0) AS unidades
                   FROM categorias c
                   LEFT JOIN productos p ON p.categoria_id = c.id
                  GROUP BY c.id
                  ORDER BY c.nombre'
            )->fetchAll();
            foreach ($categorias as &$c) {
                $c['id']        = a_entero($c['id']);
                $c['productos'] = a_entero($c['productos']);
                $c['unidades']  = a_entero($c['unidades']);
            }
            unset($c);

            json_salida(['ok' => true, 'items' => $categorias]);

        case 'categoria-guardar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $datos       = cuerpo_json();
            $id          = a_entero($datos['id'] ?? 0);
            $nombre      = trim((string) ($datos['nombre'] ?? ''));
            $descripcion = trim((string) ($datos['descripcion'] ?? ''));

            if ($nombre === '') {
                error_json('El nombre de la categoría es obligatorio.', 422);
            }
            if (mb_strlen($nombre) > 80) {
                error_json('El nombre no puede exceder 80 caracteres.', 422);
            }

            $stmt = $pdo->prepare('SELECT id FROM categorias WHERE lower(nombre) = lower(:nombre) AND id <> :id');
            $stmt->execute(['nombre' => $nombre, 'id' => $id]);
            if ($stmt->fetch()) {
                error_json('Ya existe una categoría con ese nombre.', 409);
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id');
                $stmt->execute([
                    'nombre'      => $nombre,
                    'descripcion' => $descripcion !== '' ? $descripcion : null,
                    'id'          => $id,
                ]);
                $mensaje = 'Categoría actualizada.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion) RETURNING id');
                $stmt->execute([
                    'nombre'      => $nombre,
                    'descripcion' => $descripcion !== '' ? $descripcion : null,
                ]);
                $id = a_entero($stmt->fetchColumn());
                $mensaje = 'Categoría creada.';
            }

            json_salida(['ok' => true, 'id' => $id, 'mensaje' => $mensaje]);

        case 'categoria-eliminar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $id = a_entero(cuerpo_json()['id'] ?? 0);
            if ($id <= 0) {
                error_json('Categoría no válida.', 422);
            }

            $stmt = $pdo->prepare('SELECT count(*) FROM productos WHERE categoria_id = :id');
            $stmt->execute(['id' => $id]);
            if (a_entero($stmt->fetchColumn()) > 0) {
                error_json('No se puede eliminar: la categoría tiene productos asignados.', 409);
            }

            $stmt = $pdo->prepare('DELETE FROM categorias WHERE id = :id');
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount() === 0) {
                error_json('La categoría no existe.', 404);
            }

            json_salida(['ok' => true, 'mensaje' => 'Categoría eliminada.']);

        /* ---------------- Proveedores ---------------- */
        case 'proveedores':
            requiere_api_login();

            $proveedores = $pdo->query(
                'SELECT pr.*, count(p.id) AS productos
                   FROM proveedores pr
                   LEFT JOIN productos p ON p.proveedor_id = pr.id
                  GROUP BY pr.id
                  ORDER BY pr.nombre'
            )->fetchAll();
            foreach ($proveedores as &$pr) {
                $pr['id']        = a_entero($pr['id']);
                $pr['productos'] = a_entero($pr['productos']);
            }
            unset($pr);

            json_salida(['ok' => true, 'items' => $proveedores]);

        case 'proveedor-guardar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $datos      = cuerpo_json();
            $id         = a_entero($datos['id'] ?? 0);
            $nombre     = trim((string) ($datos['nombre'] ?? ''));
            $contacto   = trim((string) ($datos['contacto'] ?? ''));
            $telefono   = trim((string) ($datos['telefono'] ?? ''));
            $email      = trim((string) ($datos['email'] ?? ''));
            $direccion  = trim((string) ($datos['direccion'] ?? ''));

            if ($nombre === '') {
                error_json('El nombre del proveedor es obligatorio.', 422);
            }
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                error_json('El correo electrónico no tiene un formato válido.', 422);
            }

            $valores = [
                'nombre'    => $nombre,
                'contacto'  => $contacto !== '' ? $contacto : null,
                'telefono'  => $telefono !== '' ? $telefono : null,
                'email'     => $email !== '' ? $email : null,
                'direccion' => $direccion !== '' ? $direccion : null,
            ];

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE proveedores
                        SET nombre = :nombre, contacto = :contacto, telefono = :telefono,
                            email = :email, direccion = :direccion
                      WHERE id = :id'
                );
                $stmt->execute($valores + ['id' => $id]);
                $mensaje = 'Proveedor actualizado.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO proveedores (nombre, contacto, telefono, email, direccion)
                     VALUES (:nombre, :contacto, :telefono, :email, :direccion)
                     RETURNING id'
                );
                $stmt->execute($valores);
                $id = a_entero($stmt->fetchColumn());
                $mensaje = 'Proveedor creado.';
            }

            json_salida(['ok' => true, 'id' => $id, 'mensaje' => $mensaje]);

        case 'proveedor-eliminar':
            if ($metodo !== 'POST') {
                error_json('Método no permitido.', 405);
            }
            requiere_api_login();
            verificar_csrf_api();

            $id = a_entero(cuerpo_json()['id'] ?? 0);
            if ($id <= 0) {
                error_json('Proveedor no válido.', 422);
            }

            $stmt = $pdo->prepare('SELECT count(*) FROM productos WHERE proveedor_id = :id');
            $stmt->execute(['id' => $id]);
            if (a_entero($stmt->fetchColumn()) > 0) {
                error_json('No se puede eliminar: el proveedor tiene productos asociados.', 409);
            }

            $stmt = $pdo->prepare('DELETE FROM proveedores WHERE id = :id');
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount() === 0) {
                error_json('El proveedor no existe.', 404);
            }

            json_salida(['ok' => true, 'mensaje' => 'Proveedor eliminado.']);

        default:
            error_json('Ruta no encontrada.', 404);
    }
} catch (PDOException $e) {
    error_log('API Piso Firme PDO: ' . $e->getMessage());
    error_json('No fue posible conectar con la base de datos. Revisa el servidor PostgreSQL.', 500);
} catch (Throwable $e) {
    error_log('API Piso Firme: ' . $e->getMessage());
    error_json('Ocurrió un error inesperado. Intenta de nuevo.', 500);
}
