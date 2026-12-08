<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

/* ------------------------------------------------------------
   Sesión
   ------------------------------------------------------------ */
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
   Utilidades de texto y formato
   ------------------------------------------------------------ */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function dinero(mixed $valor): string
{
    return '$' . number_format((float) $valor, 2);
}

function redirigir(string $ruta): never
{
    header('Location: ' . $ruta);
    exit;
}

function fecha(?string $fecha, string $formato = 'd/m/Y H:i'): string
{
    if (!$fecha) {
        return '—';
    }
    return date($formato, strtotime($fecha));
}

/* ------------------------------------------------------------
   Protección CSRF
   ------------------------------------------------------------ */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verificar(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(csrf_token(), $enviado)) {
        http_response_code(419);
        exit('La sesión expiró o el formulario no es válido. Recarga la página.');
    }
}

/* ------------------------------------------------------------
   Mensajes flash
   ------------------------------------------------------------ */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flashes'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function flashes(): array
{
    $lista = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);
    return $lista;
}

/* ------------------------------------------------------------
   Autenticación
   ------------------------------------------------------------ */
function usuario(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function requiere_login(): void
{
    if (!usuario()) {
        flash('error', 'Inicia sesión para continuar.');
        redirigir('login.php');
    }
}

function requiere_admin(): void
{
    requiere_login();
    if ((usuario()['rol'] ?? '') !== 'admin') {
        flash('error', 'No tienes permisos para realizar esa acción.');
        redirigir('index.php');
    }
}

/* ------------------------------------------------------------
   Etiquetas de stock
   ------------------------------------------------------------ */
function clase_stock(int $stock, int $minimo): string
{
    if ($stock <= 0) {
        return 'agotado';
    }
    if ($stock <= $minimo) {
        return 'bajo';
    }
    return 'ok';
}

function texto_stock(int $stock, int $minimo): string
{
    if ($stock <= 0) {
        return 'Agotado';
    }
    if ($stock <= $minimo) {
        return 'Stock bajo';
    }
    return 'Disponible';
}

/* ------------------------------------------------------------
   Iconos SVG (estilo trazo)
   ------------------------------------------------------------ */
function icono(string $nombre, int $tam = 20): string
{
    $trazos = [
        'panel'       => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'producto'    => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
        'caja'        => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
        'movimiento'  => '<polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
        'categoria'   => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
        'proveedor'   => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'salir'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'menu'        => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'buscar'      => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'mas'         => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'editar'      => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'basura'      => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'ojo'         => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'alerta'      => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'dinero'      => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
        'persona'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'flecha-abajo'=> '<line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/>',
        'flecha-arriba'=> '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
        'check'       => '<polyline points="20 6 9 17 4 12"/>',
        'x'           => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'login'       => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>',
    ];

    $contenido = $trazos[$nombre] ?? $trazos['caja'];

    return '<svg class="icono" width="' . $tam . '" height="' . $tam . '" viewBox="0 0 24 24" fill="none" '
        . 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $contenido . '</svg>';
}

/* ------------------------------------------------------------
   Paginación
   ------------------------------------------------------------ */
function paginacion(int $pagina, int $total, int $porPagina, string $urlBase): string
{
    $paginas = (int) ceil($total / max(1, $porPagina));
    if ($paginas <= 1) {
        return '';
    }

    $html = '<nav class="paginacion" aria-label="Paginación">';

    for ($i = 1; $i <= $paginas; $i++) {
        if ($paginas > 9 && $i > 2 && $i < $paginas - 1 && abs($i - $pagina) > 1) {
            if ($i === 3) {
                $html .= '<span class="puntos">…</span>';
            }
            continue;
        }

        $clase = $i === $pagina ? 'pagina activa' : 'pagina';
        $separador = str_contains($urlBase, '?') ? '&' : '?';
        $html .= '<a class="' . $clase . '" href="' . e($urlBase . $separador . 'pagina=' . $i) . '">' . $i . '</a>';
    }

    $html .= '</nav>';
    return $html;
}
