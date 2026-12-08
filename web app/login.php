<?php
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/db.php';

if (usuario()) {
    redirigir('index.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Escribe tu correo y contraseña.';
    } else {
        $stmt = db()->prepare('SELECT * FROM usuarios WHERE lower(email) = lower(:email) AND activo = TRUE LIMIT 1');
        $stmt->execute(['email' => $email]);
        $u = $stmt->fetch();

        if ($u && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id'     => (int) $u['id'],
                'nombre' => $u['nombre'],
                'email'  => $u['email'],
                'rol'    => $u['rol'],
            ];
            flash('exito', '¡Bienvenido de nuevo, ' . $u['nombre'] . '!');
            redirigir('index.php');
        }

        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · <?= e(TIENDA_NOMBRE) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="pagina-login">

<div class="login">
    <section class="login-marca">
        <div class="login-marca-contenido">
            <img class="login-logo" src="assets/img/logo-completo.png"
                 alt="<?= e(TIENDA_NOMBRE) ?> · Calzado" width="670" height="463">
            <p><?= e(TIENDA_LEMA) ?></p>

            <ul class="login-lista">
                <li><?= icono('check', 18) ?> Control de stock en tiempo real</li>
                <li><?= icono('check', 18) ?> Entradas y salidas con historial</li>
                <li><?= icono('check', 18) ?> Alertas de productos por agotarse</li>
            </ul>
        </div>

        <div class="login-suela" aria-hidden="true">
            <svg viewBox="0 0 200 120" fill="none">
                <path d="M14 78c0-8 6-13 14-13h12l28-32c6-7 16-6 21 1l12 16 26 7c15 4 24 10 24 22v5H16a2 2 0 0 1-2-2z" fill="currentColor"/>
                <path d="M61 54l15 7M67 46l15 7M73 38l15 7" stroke="#1e1813" stroke-width="3" stroke-linecap="round" opacity=".5"/>
                <path d="M10 96h180" stroke="currentColor" stroke-width="10" stroke-linecap="round"/>
            </svg>
        </div>
    </section>

    <section class="login-formulario">
        <div class="login-caja">
            <h2>Bienvenido</h2>
            <p class="login-sub">Ingresa con tu cuenta para administrar el inventario.</p>

            <?php if ($error !== ''): ?>
                <div class="alerta alerta-error">
                    <?= icono('alerta', 18) ?>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php foreach (flashes() as $flash): ?>
                <div class="alerta alerta-<?= e($flash['tipo']) ?>">
                    <span><?= e($flash['mensaje']) ?></span>
                </div>
            <?php endforeach; ?>

            <form method="post" class="formulario-login" novalidate>
                <?= csrf_campo() ?>

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>"
                           placeholder="admin@zapateria.com" autocomplete="username" required autofocus>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primario btn-bloque">
                    <?= icono('login', 18) ?> Entrar al panel
                </button>
            </form>

            <div class="login-demo">
                <p><strong>Cuentas de prueba</strong></p>
                <p>Admin: <code>admin@zapateria.com</code> · <code>admin123</code></p>
                <p>Vendedor: <code>vendedor@zapateria.com</code> · <code>vendedor123</code></p>
            </div>
        </div>
    </section>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
