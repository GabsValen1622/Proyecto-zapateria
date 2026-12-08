/* ============================================================
   Piso Firme · App móvil (PWA)
   ============================================================ */
'use strict';

/* ------------------------------------------------------------
   Iconos SVG
   ------------------------------------------------------------ */
const ICONOS = {
    panel: '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
    producto: '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
    caja: '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
    movimiento: '<polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
    categoria: '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
    proveedor: '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
    salir: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    buscar: '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
    mas: '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
    editar: '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
    basura: '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
    alerta: '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
    dinero: '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    check: '<polyline points="20 6 9 17 4 12"/>',
    x: '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
    'flecha-abajo': '<line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/>',
    'flecha-arriba': '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
    actualizar: '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',
    instalar: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
    chevron: '<polyline points="9 18 15 12 9 6"/>',
    persona: '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    'bolsa': '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>'
};

function icono(nombre, tam = 20) {
    const contenido = ICONOS[nombre] || ICONOS.caja;
    return '<svg class="icono" width="' + tam + '" height="' + tam + '" viewBox="0 0 24 24" fill="none" '
        + 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" '
        + 'aria-hidden="true">' + contenido + '</svg>';
}

/* ------------------------------------------------------------
   Utilidades
   ------------------------------------------------------------ */
const esc = (valor) => String(valor ?? '').replace(/[&<>"']/g, (caracter) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
}[caracter]));

const formatoDinero = new Intl.NumberFormat('es-MX', {
    style: 'currency', currency: 'MXN', minimumFractionDigits: 2
});

const formatoNumero = new Intl.NumberFormat('es-MX');

function dinero(valor) {
    return formatoDinero.format(Number(valor) || 0);
}

function numero(valor) {
    return formatoNumero.format(Number(valor) || 0);
}

function parsearFecha(iso) {
    const texto = String(iso || '').trim();
    const partes = texto.match(
        /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?(?:\.(\d+))?(Z|[+-]\d{2}(?::?\d{2})?)?$/
    );
    if (!partes) return null;

    const [, anio, mes, dia, hora, minuto, segundo = '0', fraccion = '0', zona] = partes;
    const milisegundos = Number((fraccion + '000').slice(0, 3));

    let desfase = 0;
    if (zona && zona !== 'Z') {
        const signo = zona.charAt(0) === '-' ? -1 : 1;
        const digitos = zona.slice(1).replace(':', '');
        desfase = signo * (Number(digitos.slice(0, 2)) * 60 + Number(digitos.slice(2, 4)));
    }

    const utc = Date.UTC(
        Number(anio), Number(mes) - 1, Number(dia),
        Number(hora), Number(minuto), Number(segundo), milisegundos
    );

    return new Date(utc - desfase * 60000);
}

function fecha(iso) {
    if (!iso) return '—';
    const fechaObj = parsearFecha(iso);
    if (!fechaObj || Number.isNaN(fechaObj.getTime())) return String(iso);

    const hoy = new Date();
    const hora = fechaObj.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });

    if (fechaObj.toDateString() === hoy.toDateString()) return 'Hoy · ' + hora;

    const ayer = new Date(hoy);
    ayer.setDate(hoy.getDate() - 1);
    if (fechaObj.toDateString() === ayer.toDateString()) return 'Ayer · ' + hora;

    return fechaObj.toLocaleDateString('es-MX', { day: '2-digit', month: 'short' }) + ' · ' + hora;
}

function fechaLarga() {
    const texto = new Date().toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
    return texto.charAt(0).toUpperCase() + texto.slice(1);
}

function iniciales(texto, cuantas = 2) {
    return String(texto || '?')
        .trim()
        .split(/\s+/)
        .slice(0, cuantas)
        .map((parte) => parte.charAt(0))
        .join('')
        .toUpperCase() || '?';
}

function claseStock(stock, minimo) {
    if (Number(stock) <= 0) return 'agotado';
    if (Number(stock) <= Number(minimo)) return 'bajo';
    return 'ok';
}

function textoStock(stock, minimo) {
    if (Number(stock) <= 0) return 'Agotado';
    if (Number(stock) <= Number(minimo)) return 'Stock bajo';
    return 'Disponible';
}

function opciones(items, seleccionado, textoVacio) {
    const vacio = textoVacio !== undefined ? '<option value="0">' + esc(textoVacio) + '</option>' : '';
    return vacio + (items || []).map((item) => {
        const activo = Number(seleccionado) === Number(item.id) ? ' selected' : '';
        return '<option value="' + Number(item.id) + '"' + activo + '>' + esc(item.nombre) + '</option>';
    }).join('');
}

/* ------------------------------------------------------------
   Estado y referencias
   ------------------------------------------------------------ */
const estado = {
    usuario: null,
    csrf: null,
    tienda: 'Piso Firme',
    vista: 'panel',
    instalacion: null,
    catalogo: { categorias: [], proveedores: [], productos: [], cargado: false },
    productos: { q: '', estado: 'todos', categoria: 0, pagina: 1, total: 0, paginas: 1, items: [], peticion: 0 },
    movimientos: { q: '', tipo: 'todos', pagina: 1, total: 0, paginas: 1, items: [], peticion: 0 },
    categorias: [],
    proveedores: []
};

const dom = {};

const META_VISTAS = {
    panel: ['Panel', 'Resumen del inventario'],
    productos: ['Productos', 'Catálogo y existencias'],
    movimientos: ['Movimientos', 'Entradas y salidas'],
    mas: ['Más', 'Cuenta, catálogo y ajustes'],
    categorias: ['Categorías', 'Organiza el catálogo'],
    proveedores: ['Proveedores', 'Directorio de compras']
};

function cachearDom() {
    dom.login = document.getElementById('pantalla-login');
    dom.app = document.getElementById('pantalla-app');
    dom.contenido = document.getElementById('contenido');
    dom.cabeceraTitulo = document.getElementById('cabecera-titulo');
    dom.cabeceraSub = document.getElementById('cabecera-sub');
    dom.cabeceraLogo = document.getElementById('cabecera-logo');
    dom.btnVolver = document.getElementById('btn-volver');
    dom.btnPerfil = document.getElementById('btn-perfil');
    dom.btnPerfilIniciales = document.getElementById('btn-perfil-iniciales');
    dom.loginError = document.getElementById('login-error');
    dom.hojaFondo = document.getElementById('hoja-fondo');
    dom.hoja = document.getElementById('hoja');
    dom.toast = document.getElementById('toast');
    dom.sinConexion = document.getElementById('sin-conexion');
}

/* ------------------------------------------------------------
   API
   ------------------------------------------------------------ */
async function api(ruta, opciones = {}) {
    const metodo = opciones.method || 'GET';
    const cuerpo = opciones.body ?? null;
    const reintentado = opciones.reintentado === true;

    let url = 'api.php?ruta=' + encodeURIComponent(ruta);
    if (opciones.params) {
        Object.entries(opciones.params).forEach(([clave, valor]) => {
            if (valor !== undefined && valor !== null && valor !== '') {
                url += '&' + encodeURIComponent(clave) + '=' + encodeURIComponent(valor);
            }
        });
    }

    const cabeceras = { 'Accept': 'application/json' };
    if (cuerpo !== null) cabeceras['Content-Type'] = 'application/json';
    if (estado.csrf) cabeceras['X-CSRF-Token'] = estado.csrf;

    let respuesta;
    try {
        respuesta = await fetch(url, {
            method: metodo,
            headers: cabeceras,
            credentials: 'same-origin',
            cache: 'no-store',
            body: cuerpo !== null ? JSON.stringify(cuerpo) : undefined
        });
    } catch (error) {
        throw new Error('Sin conexión. Revisa tu red e intenta de nuevo.');
    }

    let datos = null;
    try {
        datos = await respuesta.json();
    } catch (error) {
        throw new Error('El servidor devolvió una respuesta no válida.');
    }

    if (datos && datos.csrf) estado.csrf = datos.csrf;

    if (respuesta.status === 419 && !reintentado) {
        try {
            const sesion = await api('sesion');
            estado.csrf = sesion.csrf;
        } catch (error) { /* sin conexión */ }
        return api(ruta, { ...opciones, reintentado: true });
    }

    if (!respuesta.ok || datos.ok === false) {
        if (respuesta.status === 401 && ruta !== 'login') {
            mostrarLogin();
        }
        const error = new Error((datos && datos.error) || ('Error ' + respuesta.status));
        error.status = respuesta.status;
        throw error;
    }

    return datos;
}

/* ------------------------------------------------------------
   Catálogo compartido
   ------------------------------------------------------------ */
async function asegurarCatalogo() {
    if (estado.catalogo.cargado) return estado.catalogo;

    const datos = await api('catalogos');
    estado.catalogo = {
        categorias: datos.categorias || [],
        proveedores: datos.proveedores || [],
        productos: datos.productos || [],
        cargado: true
    };

    return estado.catalogo;
}

/* ------------------------------------------------------------
   Arranque
   ------------------------------------------------------------ */
document.addEventListener('DOMContentLoaded', iniciar);

async function iniciar() {
    cachearDom();
    enlazarEventos();
    registrarServiceWorker();
    actualizarConexion();

    try {
        const sesion = await api('sesion');
        estado.csrf = sesion.csrf;
        estado.tienda = sesion.tienda || 'Piso Firme';

        if (sesion.autenticado) {
            estado.usuario = sesion.usuario;
            entrarApp();
        } else {
            mostrarLogin();
        }
    } catch (error) {
        mostrarLogin();
        mostrarErrorLogin('No se pudo conectar con el servidor. Verifica que PHP y PostgreSQL estén encendidos.');
    }
}

function enlazarEventos() {
    document.addEventListener('click', manejarClic);
    document.addEventListener('submit', manejarEnvio);
    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape' && !dom.hojaFondo.hidden) cerrarHoja();
    });

    dom.contenido.addEventListener('input', manejarEntradaTexto);
    dom.contenido.addEventListener('change', manejarCambio);

    window.addEventListener('online', actualizarConexion);
    window.addEventListener('offline', actualizarConexion);

    window.addEventListener('beforeinstallprompt', (evento) => {
        evento.preventDefault();
        estado.instalacion = evento;
        if (estado.vista === 'mas' && estado.usuario) renderMas();
    });

    window.addEventListener('appinstalled', () => {
        estado.instalacion = null;
        toast('Piso Firme se instaló en tu teléfono.', 'exito');
        if (estado.vista === 'mas' && estado.usuario) renderMas();
    });
}

/* ------------------------------------------------------------
   Sesión
   ------------------------------------------------------------ */
function entrarApp() {
    dom.login.hidden = true;
    dom.app.hidden = false;
    dom.btnPerfilIniciales.textContent = iniciales(estado.usuario && estado.usuario.nombre, 2);
    cambiarVista('panel');
}

function mostrarLogin() {
    estado.usuario = null;
    dom.login.hidden = false;
    dom.app.hidden = true;
    document.body.classList.remove('sin-scroll');
    cerrarHoja(true);
}

function mostrarErrorLogin(mensaje) {
    dom.loginError.textContent = mensaje;
    dom.loginError.hidden = false;
}

async function enviarLogin(formulario) {
    dom.loginError.hidden = true;

    const datos = new FormData(formulario);
    const email = String(datos.get('email') || '').trim();
    const password = String(datos.get('password') || '');

    if (email === '' || password === '') {
        throw new Error('Escribe tu correo y contraseña.');
    }

    if (!estado.csrf) {
        const sesion = await api('sesion');
        estado.csrf = sesion.csrf;
    }

    const respuesta = await api('login', {
        method: 'POST',
        body: { email: email, password: password }
    });

    estado.csrf = respuesta.csrf;
    estado.usuario = respuesta.usuario;
    formulario.reset();
    entrarApp();
    toast(respuesta.mensaje || 'Bienvenido a Piso Firme.', 'exito');
}

async function cerrarSesion() {
    if (!confirm('¿Cerrar tu sesión en Piso Firme?')) return;

    try {
        await api('logout', { method: 'POST' });
    } catch (error) { /* la sesión pudo haber expirado */ }

    estado.usuario = null;
    estado.csrf = null;
    estado.vista = 'panel';

    try {
        const sesion = await api('sesion');
        estado.csrf = sesion.csrf;
    } catch (error) { /* sin conexión */ }

    mostrarLogin();
    toast('Sesión cerrada.', 'exito');
}

/* ------------------------------------------------------------
   Navegación
   ------------------------------------------------------------ */
function cambiarVista(vista) {
    if (!META_VISTAS[vista]) vista = 'panel';

    estado.vista = vista;
    window.scrollTo({ top: 0, behavior: 'auto' });

    const meta = META_VISTAS[vista];
    dom.cabeceraTitulo.textContent = meta[0];
    dom.cabeceraSub.textContent = meta[1];

    const esSubvista = vista === 'categorias' || vista === 'proveedores';
    dom.btnVolver.hidden = !esSubvista;
    dom.cabeceraLogo.hidden = esSubvista;

    document.querySelectorAll('.tab').forEach((tab) => {
        const objetivo = tab.dataset.vista;
        const activo = objetivo === vista
            || (objetivo === 'mas' && (vista === 'categorias' || vista === 'proveedores'));
        tab.classList.toggle('activo', activo);
        if (activo) tab.setAttribute('aria-current', 'page');
        else tab.removeAttribute('aria-current');
    });

    renderVista();
}

function renderVista() {
    switch (estado.vista) {
        case 'productos':   renderProductos();   break;
        case 'movimientos': renderMovimientos(); break;
        case 'mas':         renderMas();         break;
        case 'categorias':  renderCategorias();  break;
        case 'proveedores': renderProveedores(); break;
        default:            renderPanel();       break;
    }
}

async function refrescarVista() {
    estado.catalogo.cargado = false;

    switch (estado.vista) {
        case 'productos':
            estado.productos.pagina = 1;
            await renderProductos();
            break;
        case 'movimientos':
            estado.movimientos.pagina = 1;
            await renderMovimientos();
            break;
        case 'categorias':
            await renderCategorias();
            break;
        case 'proveedores':
            await renderProveedores();
            break;
        case 'mas':
            await renderMas();
            break;
        default:
            await renderPanel();
    }
}

/* ------------------------------------------------------------
   Panel
   ------------------------------------------------------------ */
function esqueletoPanel() {
    return '<div class="saludo"><div><div class="esqueleto" style="width:150px;height:26px;margin-bottom:7px;"></div>'
        + '<div class="esqueleto" style="width:190px;height:13px;"></div></div></div>'
        + '<div class="stat-grid">'
        + '<div class="esqueleto esqueleto-stat"></div><div class="esqueleto esqueleto-stat"></div>'
        + '<div class="esqueleto esqueleto-stat"></div><div class="esqueleto esqueleto-stat"></div>'
        + '</div>'
        + '<div class="esqueleto" style="height:180px;margin-bottom:14px;"></div>'
        + '<div class="esqueleto" style="height:140px;"></div>';
}

async function renderPanel() {
    dom.contenido.innerHTML = esqueletoPanel();

    try {
        const datos = await api('panel');
        if (estado.vista !== 'panel') return;

        const usuario = datos.usuario || estado.usuario || {};
        const nombre = String(usuario.nombre || '').split(/\s+/)[0] || '';
        const stats = datos.stats || {};

        const filasBajo = (datos.bajo_stock || []).map((p) => {
            const clase = claseStock(p.stock, p.stock_minimo);
            return '<button type="button" class="fila fila-boton" data-accion="entrada" data-id="' + Number(p.id) + '">'
                + '<span class="mini-avatar ' + (clase === 'ok' ? 'verde' : clase === 'bajo' ? 'ambar' : '') + '">'
                + esc(iniciales(p.marca || p.nombre, 2)) + '</span>'
                + '<span class="fila-info"><span class="fila-nombre">' + esc(p.nombre) + '</span>'
                + '<span class="fila-meta">' + esc(p.codigo) + ' · ' + esc(p.categoria || 'Sin categoría') + '</span></span>'
                + '<span class="fila-der"><span class="badge badge-' + clase + '">' + Number(p.stock) + ' uds.</span></span>'
                + '</button>';
        }).join('');

        const filasRecientes = (datos.recientes || []).map((m) => {
            const entrada = m.tipo === 'entrada';
            return '<div class="movimiento">'
                + '<span class="movimiento-icono ' + esc(m.tipo) + '">' + icono(entrada ? 'flecha-abajo' : 'flecha-arriba', 17) + '</span>'
                + '<div class="fila-info"><div class="fila-nombre">' + esc(m.producto) + '</div>'
                + '<div class="fila-meta">' + (entrada ? 'Entrada' : 'Salida') + ' · ' + esc(m.usuario || 'Sistema') + ' · ' + esc(fecha(m.creado_en)) + '</div></div>'
                + '<div class="fila-der"><div class="fila-cantidad ' + esc(m.tipo) + '">' + (entrada ? '+' : '−') + Number(m.cantidad) + '</div></div>'
                + '</div>';
        }).join('');

        const categorias = datos.categorias || [];
        const maximo = Math.max(1, ...categorias.map((c) => Number(c.unidades) || 0));
        const barras = categorias.map((c) => {
            const ancho = Math.max(3, Math.round((Number(c.unidades) || 0) / maximo * 100));
            return '<div class="barra-fila"><span class="barra-etiqueta">' + esc(c.nombre) + '</span>'
                + '<span class="barra"><span class="barra-relleno" style="width:' + ancho + '%"></span></span>'
                + '<span class="barra-valor">' + numero(c.unidades) + '</span></div>';
        }).join('');

        dom.contenido.innerHTML =
            '<div class="saludo">'
            + '<div><h1>Hola, ' + esc(nombre) + '</h1><p>' + esc(fechaLarga()) + '</p></div>'
            + '<button type="button" class="btn-refrescar" data-accion="actualizar-panel" aria-label="Actualizar panel">'
            + icono('actualizar', 17) + '</button>'
            + '</div>'

            + '<div class="stat-grid">'
            + '<div class="stat"><span class="stat-icono marca">' + icono('producto', 20) + '</span>'
            + '<span class="stat-info"><span class="stat-valor">' + numero(stats.productos) + '</span>'
            + '<span class="stat-etiqueta">Productos activos</span></span></div>'

            + '<div class="stat"><span class="stat-icono verde">' + icono('caja', 20) + '</span>'
            + '<span class="stat-info"><span class="stat-valor">' + numero(stats.unidades) + '</span>'
            + '<span class="stat-etiqueta">Unidades en almacén</span></span></div>'

            + '<div class="stat"><span class="stat-icono azul">' + icono('dinero', 20) + '</span>'
            + '<span class="stat-info"><span class="stat-valor">' + esc(dinero(stats.valor)) + '</span>'
            + '<span class="stat-etiqueta">Valor del inventario</span></span></div>'

            + '<div class="stat"><span class="stat-icono ' + (Number(stats.alertas) > 0 ? 'ambar' : 'verde') + '">' + icono('alerta', 20) + '</span>'
            + '<span class="stat-info"><span class="stat-valor">' + numero(stats.alertas) + '</span>'
            + '<span class="stat-etiqueta">' + (Number(stats.agotados) > 0 ? Number(stats.agotados) + ' agotado(s) · ' : '') + 'Por reponer</span></span></div>'
            + '</div>'

            + '<div class="acciones-grid">'
            + '<button type="button" class="accion-rapida" data-accion="nuevo-producto">' + icono('producto', 19) + '<span>Nuevo producto</span></button>'
            + '<button type="button" class="accion-rapida" data-accion="nueva-entrada">' + icono('flecha-abajo', 19) + '<span>Registrar entrada</span></button>'
            + '</div>'

            + '<section class="panel" style="margin-top:15px;">'
            + '<div class="panel-cabecera"><span class="panel-titulo">' + icono('alerta', 16) + ' Productos por reponer</span>'
            + '<button type="button" class="panel-accion" data-accion="ver-productos-bajo">Ver todos</button></div>'
            + '<div class="panel-cuerpo">'
            + (filasBajo
                ? '<div class="lista">' + filasBajo + '</div>'
                : '<div class="vacio" style="padding:18px 8px;"><span class="stat-icono verde">' + icono('check', 20) + '</span><h3>Todo en orden</h3><p>Ningún producto está por debajo de su stock mínimo.</p></div>')
            + '</div></section>'

            + '<section class="panel">'
            + '<div class="panel-cabecera"><span class="panel-titulo">' + icono('categoria', 16) + ' Stock por categoría</span></div>'
            + '<div class="panel-cuerpo"><div class="barras">' + (barras || '<p class="campo-ayuda">Sin categorías registradas.</p>') + '</div></div>'
            + '</section>'

            + '<section class="panel">'
            + '<div class="panel-cabecera"><span class="panel-titulo">' + icono('movimiento', 16) + ' Últimos movimientos</span>'
            + '<button type="button" class="panel-accion" data-accion="ver-todos-movimientos">Ver historial</button></div>'
            + '<div class="panel-cuerpo">'
            + (filasRecientes || '<div class="vacio" style="padding:18px 8px;"><h3>Sin movimientos</h3><p>Registra tu primera entrada o salida.</p></div>')
            + '</div></section>';

    } catch (error) {
        if (estado.vista !== 'panel') return;
        dom.contenido.innerHTML = bloqueError(error.message);
    }
}

/* ------------------------------------------------------------
   Productos
   ------------------------------------------------------------ */
function renderProductos() {
    const p = estado.productos;

    dom.contenido.innerHTML =
        '<div class="buscador">' + icono('buscar', 18)
        + '<input id="buscar-productos" type="search" inputmode="search" autocomplete="off" '
        + 'placeholder="Buscar nombre, código, marca o color…" value="' + esc(p.q) + '"></div>'

        + '<div class="chips" id="chips-productos">'
        + chipProducto('todos', 'Todos')
        + chipProducto('activos', 'Activos')
        + chipProducto('bajo', 'Stock bajo')
        + chipProducto('inactivos', 'Inactivos')
        + '</div>'

        + '<div class="fila-filtro">'
        + '<select id="filtro-categoria" class="select-compacto" aria-label="Filtrar por categoría">'
        + '<option value="0">Todas las categorías</option></select>'
        + '<span class="contador" id="conteo-productos">Cargando…</span></div>'

        + '<div id="lista-productos">' + esqueletoLista(4) + '</div>'

        + '<button type="button" class="fab" data-accion="nuevo-producto" aria-label="Nuevo producto">'
        + icono('mas', 24) + '</button>';

    if (estado.catalogo.categorias.length) {
        actualizarSelectCategorias(estado.catalogo.categorias);
    }

    cargarProductos(false);
}

function chipProducto(valor, texto) {
    return '<button type="button" class="chip' + (estado.productos.estado === valor ? ' activo' : '')
        + '" data-accion="filtrar-productos" data-estado="' + valor + '">' + esc(texto) + '</button>';
}

async function cargarProductos(anexar = false) {
    const p = estado.productos;
    const miPeticion = ++p.peticion;
    const lista = document.getElementById('lista-productos');

    if (lista && !anexar) lista.innerHTML = esqueletoLista(4);

    try {
        const datos = await api('productos', {
            params: { q: p.q, categoria: p.categoria, estado: p.estado, pagina: p.pagina }
        });

        if (miPeticion !== p.peticion || estado.vista !== 'productos') return;

        p.total = datos.total;
        p.paginas = datos.paginas;
        p.pagina = datos.pagina;
        p.items = anexar ? p.items.concat(datos.items) : datos.items;

        actualizarSelectCategorias(datos.categorias || []);

        const contador = document.getElementById('conteo-productos');
        if (contador) contador.textContent = numero(p.total) + ' producto' + (p.total === 1 ? '' : 's');

        pintarProductos();
    } catch (error) {
        if (miPeticion === p.peticion && estado.vista === 'productos' && lista) {
            lista.innerHTML = bloqueError(error.message);
        }
    }
}

function actualizarSelectCategorias(categorias) {
    const select = document.getElementById('filtro-categoria');
    if (!select) return;

    const seleccionada = Number(estado.productos.categoria) || 0;
    select.innerHTML = '<option value="0">Todas las categorías</option>'
        + (categorias || []).map((c) => '<option value="' + Number(c.id) + '">' + esc(c.nombre) + '</option>').join('');
    select.value = String(seleccionada);

    if (categorias && categorias.length) {
        estado.catalogo.categorias = categorias;
    }
}

function pintarProductos() {
    const lista = document.getElementById('lista-productos');
    if (!lista) return;

    const p = estado.productos;

    if (!p.items.length) {
        lista.innerHTML = '<div class="vacio">' + icono('producto', 38)
            + '<h3>No hay productos que coincidan</h3>'
            + '<p>Prueba con otros filtros o registra un nuevo producto.</p>'
            + '<button type="button" class="btn btn-primario" data-accion="nuevo-producto">'
            + icono('mas', 17) + ' Nuevo producto</button></div>';
        return;
    }

    lista.innerHTML = p.items.map(plantillaProducto).join('')
        + (p.pagina < p.paginas
            ? '<button type="button" class="cargar-mas" data-accion="mas-productos">Cargar más ('
              + numero(p.total - p.items.length) + ' restantes)</button>'
            : '');
}

function plantillaProducto(p) {
    const clase = claseStock(p.stock, p.stock_minimo);
    const meta = [p.codigo, p.marca || 'Sin marca'];
    if (p.talla) meta.push('Talla ' + p.talla);
    if (p.color) meta.push(p.color);

    return '<button type="button" class="producto" data-accion="ver-producto" data-id="' + Number(p.id) + '">'
        + '<span class="producto-avatar">' + esc(iniciales(p.marca || p.nombre, 2)) + '</span>'
        + '<span class="producto-info">'
        + '<span class="producto-nombre">' + esc(p.nombre) + '</span>'
        + '<span class="producto-meta">' + esc(meta.join(' · ')) + '</span>'
        + '<span class="producto-precio">' + esc(dinero(p.precio_venta))
        + '<span class="badge badge-' + clase + '">' + Number(p.stock) + ' uds.</span>'
        + (p.activo ? '' : '<span class="badge badge-neutro">Inactivo</span>')
        + '</span></span>'
        + '<span class="chevron">' + icono('chevron', 17) + '</span>'
        + '</button>';
}

async function abrirProducto(id) {
    abrirHoja('<div class="hoja-agarre"></div><div class="cargando"><span class="spinner"></span> Cargando producto…</div>');

    try {
        const datos = await api('producto', { params: { id: id } });
        const p = datos.producto;
        const clase = claseStock(p.stock, p.stock_minimo);
        const referencia = [p.codigo, p.marca || 'Sin marca'];
        if (p.talla) referencia.push('Talla ' + p.talla);
        if (p.color) referencia.push(p.color);

        const descripcion = p.descripcion
            ? '<p class="detalle-descripcion">' + esc(p.descripcion) + '</p>'
            : '';

        const datosExtra = [];
        if (p.categoria) datosExtra.push(['Categoría', p.categoria]);
        if (p.proveedor) datosExtra.push(['Proveedor', p.proveedor]);

        dom.hoja.innerHTML = cabeceraHoja('Detalle del producto')
            + '<div class="hoja-cuerpo">'
            + '<div class="detalle-cabecera">'
            + '<span class="detalle-avatar">' + esc(iniciales(p.marca || p.nombre, 2)) + '</span>'
            + '<div class="detalle-titulo"><h3>' + esc(p.nombre) + '</h3>'
            + '<p>' + esc(referencia.join(' · ')) + '</p>'
            + '<div class="detalle-badges"><span class="badge badge-' + clase + '">'
            + Number(p.stock) + ' uds. · ' + esc(textoStock(p.stock, p.stock_minimo)) + '</span>'
            + (p.activo ? '<span class="badge badge-neutro">Activo</span>' : '<span class="badge badge-neutro">Inactivo</span>')
            + '</div></div></div>'

            + '<div class="detalle-grid">'
            + '<div class="dato"><span>Precio de venta</span><strong class="verde">' + esc(dinero(p.precio_venta)) + '</strong></div>'
            + '<div class="dato"><span>Precio de compra</span><strong>' + esc(dinero(p.precio_compra)) + '</strong></div>'
            + '<div class="dato"><span>Stock actual</span><strong class="' + (clase === 'bajo' ? 'ambar' : clase === 'agotado' ? 'rojo' : 'verde') + '">' + Number(p.stock) + ' uds.</strong></div>'
            + '<div class="dato"><span>Stock mínimo</span><strong>' + Number(p.stock_minimo) + ' uds.</strong></div>'
            + datosExtra.map(([etiqueta, valor]) => '<div class="dato"><span>' + esc(etiqueta) + '</span><strong>' + esc(valor) + '</strong></div>').join('')
            + '</div>'

            + descripcion

            + '<div class="detalle-acciones">'
            + '<button type="button" class="btn btn-verde" data-accion="entrada" data-id="' + Number(p.id) + '">'
            + icono('flecha-abajo', 17) + ' Entrada</button>'
            + '<button type="button" class="btn btn-rojo" data-accion="salida" data-id="' + Number(p.id) + '">'
            + icono('flecha-arriba', 17) + ' Salida</button>'
            + '<button type="button" class="btn btn-secundario" data-accion="editar-producto" data-id="' + Number(p.id) + '">'
            + icono('editar', 16) + ' Editar</button>'
            + '<button type="button" class="btn btn-secundario" data-accion="estado-producto" data-id="' + Number(p.id) + '">'
            + icono(p.activo ? 'x' : 'check', 16) + ' ' + (p.activo ? 'Desactivar' : 'Reactivar') + '</button>'
            + '<button type="button" class="btn btn-secundario ancho" data-accion="eliminar-producto" data-id="' + Number(p.id) + '">'
            + icono('basura', 16) + ' Eliminar definitivamente</button>'
            + '</div></div>';
    } catch (error) {
        dom.hoja.innerHTML = cabeceraHoja('Producto')
            + '<div class="hoja-cuerpo">' + bloqueError(error.message, false) + '</div>';
    }
}

async function abrirProductoForm(id = 0) {
    abrirHoja('<div class="hoja-agarre"></div><div class="cargando"><span class="spinner"></span> Preparando formulario…</div>');

    try {
        const catalogo = await asegurarCatalogo();
        let producto = null;
        if (id > 0) {
            const datos = await api('producto', { params: { id: id } });
            producto = datos.producto;
        }

        dom.hoja.innerHTML = cabeceraHoja(
            id > 0 ? 'Editar producto' : 'Nuevo producto',
            id > 0 ? 'Modifica la ficha y guarda los cambios.' : 'Completa la ficha para agregarlo al catálogo.'
        ) + '<div class="hoja-cuerpo">' + plantillaProductoForm(producto, catalogo) + '</div>';
    } catch (error) {
        dom.hoja.innerHTML = cabeceraHoja('Producto')
            + '<div class="hoja-cuerpo">' + bloqueError(error.message, false) + '</div>';
    }
}

function plantillaProductoForm(p, catalogo) {
    const edicion = !!p;
    const activo = !p || p.activo;

    const stockCampo = edicion
        ? '<div class="campo"><label>Stock actual</label>'
          + '<div class="dato"><span>Se modifica con movimientos</span><strong>' + Number(p.stock) + ' unidades</strong></div>'
          + '<p class="campo-ayuda">Registra entradas o salidas desde la pestaña Movimientos.</p></div>'
        : '<div class="campo"><label for="pf-stock">Stock inicial</label>'
          + '<input id="pf-stock" name="stock" type="number" min="0" step="1" inputmode="numeric" value="0">'
          + '<p class="campo-ayuda">Si es mayor a cero se registrará una entrada por “Inventario inicial”.</p></div>';

    return '<form data-form="producto" data-id="' + (edicion ? Number(p.id) : 0) + '" novalidate>'

        + '<div class="campo"><label for="pf-codigo">Código *</label>'
        + '<input id="pf-codigo" name="codigo" required maxlength="40" autocomplete="off" '
        + 'placeholder="ZP-026" value="' + esc(p ? p.codigo : '') + '"></div>'

        + '<div class="campo"><label for="pf-nombre">Nombre del producto *</label>'
        + '<input id="pf-nombre" name="nombre" required maxlength="150" autocomplete="off" '
        + 'placeholder="Nike Air Zoom Pegasus" value="' + esc(p ? p.nombre : '') + '"></div>'

        + '<div class="fila-2">'
        + '<div class="campo"><label for="pf-categoria">Categoría</label>'
        + '<select id="pf-categoria" name="categoria_id">'
        + opciones(catalogo.categorias, p ? p.categoria_id : 0, 'Sin categoría') + '</select></div>'
        + '<div class="campo"><label for="pf-proveedor">Proveedor</label>'
        + '<select id="pf-proveedor" name="proveedor_id">'
        + opciones(catalogo.proveedores, p ? p.proveedor_id : 0, 'Sin proveedor') + '</select></div>'
        + '</div>'

        + '<div class="fila-3">'
        + '<div class="campo"><label for="pf-marca">Marca</label>'
        + '<input id="pf-marca" name="marca" maxlength="80" placeholder="Nike" value="' + esc(p ? (p.marca || '') : '') + '"></div>'
        + '<div class="campo"><label for="pf-color">Color</label>'
        + '<input id="pf-color" name="color" maxlength="40" placeholder="Negro" value="' + esc(p ? (p.color || '') : '') + '"></div>'
        + '<div class="campo"><label for="pf-talla">Talla</label>'
        + '<input id="pf-talla" name="talla" maxlength="10" placeholder="27" value="' + esc(p ? (p.talla || '') : '') + '"></div>'
        + '</div>'

        + '<div class="fila-2">'
        + '<div class="campo"><label for="pf-compra">Precio compra</label>'
        + '<input id="pf-compra" name="precio_compra" type="number" min="0" step="0.01" inputmode="decimal" '
        + 'value="' + Number(p ? p.precio_compra : 0).toFixed(2) + '"></div>'
        + '<div class="campo"><label for="pf-venta">Precio venta *</label>'
        + '<input id="pf-venta" name="precio_venta" type="number" min="0" step="0.01" inputmode="decimal" required '
        + 'value="' + Number(p ? p.precio_venta : 0).toFixed(2) + '"></div>'
        + '</div>'

        + '<div class="fila-2">'
        + '<div class="campo"><label for="pf-minimo">Stock mínimo</label>'
        + '<input id="pf-minimo" name="stock_minimo" type="number" min="0" step="1" inputmode="numeric" required '
        + 'value="' + Number(p ? p.stock_minimo : 5) + '"></div>'
        + stockCampo
        + '</div>'

        + '<div class="switch-fila"><div class="switch-texto"><strong>Producto activo</strong>'
        + '<span>Visible en el catálogo y en movimientos</span></div>'
        + '<label class="switch"><input type="checkbox" name="activo"' + (activo ? ' checked' : '') + '>'
        + '<span></span></label></div>'

        + '<div class="campo"><label for="pf-descripcion">Descripción</label>'
        + '<textarea id="pf-descripcion" name="descripcion" maxlength="1000" '
        + 'placeholder="Material, uso recomendado, características…">' + esc(p ? (p.descripcion || '') : '') + '</textarea></div>'

        + '<button type="submit" class="btn btn-primario btn-bloque">'
        + icono('check', 18) + ' ' + (edicion ? 'Guardar cambios' : 'Registrar producto') + '</button>'
        + '</form>';
}

/* ------------------------------------------------------------
   Movimientos
   ------------------------------------------------------------ */
function renderMovimientos() {
    const m = estado.movimientos;

    dom.contenido.innerHTML =
        '<div class="acciones-movimiento">'
        + '<button type="button" class="btn-movimiento entrada" data-accion="nueva-entrada">'
        + icono('flecha-abajo', 20) + 'Entrada<span>Compra o reposición</span></button>'
        + '<button type="button" class="btn-movimiento salida" data-accion="nueva-salida">'
        + icono('flecha-arriba', 20) + 'Salida<span>Venta o ajuste</span></button>'
        + '</div>'

        + '<div class="buscador">' + icono('buscar', 18)
        + '<input id="buscar-movimientos" type="search" inputmode="search" autocomplete="off" '
        + 'placeholder="Buscar producto o código…" value="' + esc(m.q) + '"></div>'

        + '<div class="chips" id="chips-movimientos">'
        + chipMovimiento('todos', 'Todos')
        + chipMovimiento('entrada', 'Entradas')
        + chipMovimiento('salida', 'Salidas')
        + '</div>'

        + '<div class="fila-filtro"><span class="contador" id="conteo-movimientos">Cargando…</span></div>'

        + '<div id="lista-movimientos">' + esqueletoLista(5) + '</div>';

    cargarMovimientos(false);
}

function chipMovimiento(valor, texto) {
    return '<button type="button" class="chip' + (estado.movimientos.tipo === valor ? ' activo' : '')
        + '" data-accion="filtrar-movimientos" data-tipo-filtro="' + valor + '">' + esc(texto) + '</button>';
}

async function cargarMovimientos(anexar = false) {
    const m = estado.movimientos;
    const miPeticion = ++m.peticion;
    const lista = document.getElementById('lista-movimientos');

    if (lista && !anexar) lista.innerHTML = esqueletoLista(5);

    try {
        const datos = await api('movimientos', {
            params: { q: m.q, tipo: m.tipo, pagina: m.pagina }
        });

        if (miPeticion !== m.peticion || estado.vista !== 'movimientos') return;

        m.total = datos.total;
        m.paginas = datos.paginas;
        m.pagina = datos.pagina;
        m.items = anexar ? m.items.concat(datos.items) : datos.items;

        const contador = document.getElementById('conteo-movimientos');
        if (contador) contador.textContent = numero(m.total) + ' movimiento' + (m.total === 1 ? '' : 's');

        pintarMovimientos();
    } catch (error) {
        if (miPeticion === m.peticion && estado.vista === 'movimientos' && lista) {
            lista.innerHTML = bloqueError(error.message);
        }
    }
}

function pintarMovimientos() {
    const lista = document.getElementById('lista-movimientos');
    if (!lista) return;

    const m = estado.movimientos;

    if (!m.items.length) {
        lista.innerHTML = '<div class="vacio">' + icono('movimiento', 38)
            + '<h3>Sin movimientos registrados</h3>'
            + '<p>Registra una entrada o salida para comenzar el historial.</p>'
            + '<button type="button" class="btn btn-primario" data-accion="nueva-entrada">'
            + icono('flecha-abajo', 17) + ' Registrar entrada</button></div>';
        return;
    }

    lista.innerHTML = '<section class="panel"><div class="panel-cuerpo" style="padding-top:4px;">'
        + m.items.map((mov) => {
            const entrada = mov.tipo === 'entrada';
            return '<div class="movimiento">'
                + '<span class="movimiento-icono ' + esc(mov.tipo) + '">'
                + icono(entrada ? 'flecha-abajo' : 'flecha-arriba', 17) + '</span>'
                + '<div class="fila-info"><div class="fila-nombre">' + esc(mov.producto) + '</div>'
                + '<div class="fila-meta">' + esc(mov.codigo) + ' · ' + esc(mov.motivo || 'Sin motivo')
                + ' · ' + esc(mov.usuario || 'Sistema') + '</div>'
                + '<div class="fila-fecha">' + esc(fecha(mov.creado_en)) + '</div></div>'
                + '<div class="fila-der"><div class="fila-cantidad ' + esc(mov.tipo) + '">'
                + (entrada ? '+' : '−') + Number(mov.cantidad) + '</div>'
                + '<div class="fila-fecha">' + Number(mov.stock_actual) + ' en stock</div></div>'
                + '</div>';
        }).join('')
        + '</div></section>'
        + (m.pagina < m.paginas
            ? '<button type="button" class="cargar-mas" data-accion="mas-movimientos">Cargar más ('
              + numero(m.total - m.items.length) + ' restantes)</button>'
            : '');
}

async function abrirMovimientoForm(productoId = 0, tipo = 'entrada') {
    abrirHoja('<div class="hoja-agarre"></div><div class="cargando"><span class="spinner"></span> Preparando movimiento…</div>');

    try {
        const catalogo = await asegurarCatalogo();
        const productos = catalogo.productos || [];

        if (!productos.length) {
            dom.hoja.innerHTML = cabeceraHoja('Movimiento')
                + '<div class="hoja-cuerpo"><div class="vacio">' + icono('producto', 36)
                + '<h3>No hay productos activos</h3><p>Registra un producto antes de mover inventario.</p>'
                + '<button type="button" class="btn btn-primario" data-accion="nuevo-producto">'
                + icono('mas', 17) + ' Nuevo producto</button></div></div>';
            return;
        }

        const seleccionado = productoId > 0 ? productoId : productos[0].id;

        dom.hoja.innerHTML = cabeceraHoja(
            tipo === 'entrada' ? 'Registrar entrada' : 'Registrar salida',
            tipo === 'entrada' ? 'Suma unidades al inventario.' : 'Resta unidades del inventario.'
        ) + '<div class="hoja-cuerpo">' + plantillaMovimientoForm(productos, seleccionado, tipo) + '</div>';

        actualizarPistaStock();
    } catch (error) {
        dom.hoja.innerHTML = cabeceraHoja('Movimiento')
            + '<div class="hoja-cuerpo">' + bloqueError(error.message, false) + '</div>';
    }
}

function plantillaMovimientoForm(productos, productoId, tipo) {
    const opcionesProducto = productos.map((p) => {
        const activo = Number(p.id) === Number(productoId) ? ' selected' : '';
        return '<option value="' + Number(p.id) + '"' + activo + '>'
            + esc(p.codigo + ' · ' + p.nombre) + ' (stock: ' + Number(p.stock) + ')</option>';
    }).join('');

    return '<form data-form="movimiento" novalidate>'
        + '<div class="campo"><label for="mov-producto">Producto *</label>'
        + '<select id="mov-producto" name="producto_id" required>' + opcionesProducto + '</select>'
        + '<p class="campo-ayuda" id="mov-stock"></p></div>'

        + '<div class="segmento" data-tipo="' + esc(tipo) + '">'
        + '<button type="button" data-tipo="entrada" class="' + (tipo === 'entrada' ? 'activo' : '') + '">Entrada</button>'
        + '<button type="button" data-tipo="salida" class="' + (tipo === 'salida' ? 'activo' : '') + '">Salida</button>'
        + '<input type="hidden" name="tipo" value="' + esc(tipo) + '"></div>'

        + '<div class="campo"><label for="mov-cantidad">Cantidad *</label>'
        + '<div class="stepper">'
        + '<button type="button" data-paso="-1" aria-label="Restar una unidad">−</button>'
        + '<input id="mov-cantidad" name="cantidad" type="number" min="1" step="1" inputmode="numeric" value="1" required>'
        + '<button type="button" data-paso="1" aria-label="Sumar una unidad">+</button>'
        + '</div></div>'

        + '<div class="campo"><label for="mov-motivo">Motivo</label>'
        + '<input id="mov-motivo" name="motivo" maxlength="200" autocomplete="off" '
        + 'placeholder="Venta mostrador, reposición de proveedor…"></div>'

        + '<button type="submit" class="btn btn-primario btn-bloque">'
        + icono('check', 18) + ' Registrar movimiento</button>'
        + '</form>';
}

function actualizarPistaStock() {
    const select = document.getElementById('mov-producto');
    const pista = document.getElementById('mov-stock');
    if (!select || !pista) return;

    const producto = (estado.catalogo.productos || []).find((p) => Number(p.id) === Number(select.value));
    if (!producto) {
        pista.textContent = '';
        return;
    }

    const clase = claseStock(producto.stock, 0);
    pista.innerHTML = 'Stock actual: <strong class="' + (clase === 'agotado' ? 'rojo' : '') + '">'
        + Number(producto.stock) + ' unidades</strong>';
}

/* ------------------------------------------------------------
   Categorías y proveedores
   ------------------------------------------------------------ */
async function renderCategorias() {
    dom.contenido.innerHTML = '<div class="barra-acciones"><span class="contador">Organiza el catálogo por tipo de calzado.</span>'
        + '<button type="button" class="btn btn-primario" data-accion="nueva-categoria">'
        + icono('mas', 16) + ' Nueva</button></div>'
        + '<div id="lista-categorias">' + esqueletoLista(4) + '</div>';

    try {
        const datos = await api('categorias');
        if (estado.vista !== 'categorias') return;

        estado.categorias = datos.items || [];
        const lista = document.getElementById('lista-categorias');
        if (!lista) return;

        if (!estado.categorias.length) {
            lista.innerHTML = '<div class="vacio">' + icono('categoria', 38)
                + '<h3>Aún no hay categorías</h3><p>Crea la primera para organizar tu catálogo.</p>'
                + '<button type="button" class="btn btn-primario" data-accion="nueva-categoria">'
                + icono('mas', 17) + ' Nueva categoría</button></div>';
            return;
        }

        lista.innerHTML = estado.categorias.map((c) =>
            '<div class="entidad">'
            + '<span class="mini-avatar">' + esc(iniciales(c.nombre, 2)) + '</span>'
            + '<div class="entidad-info"><strong>' + esc(c.nombre) + '</strong>'
            + '<span>' + esc(c.descripcion || 'Sin descripción') + ' · ' + Number(c.productos)
            + ' producto' + (Number(c.productos) === 1 ? '' : 's') + ' · ' + Number(c.unidades) + ' uds.</span></div>'
            + '<div class="entidad-acciones">'
            + '<button type="button" class="btn-mini" data-accion="editar-categoria" data-id="' + Number(c.id) + '" aria-label="Editar categoría">' + icono('editar', 15) + '</button>'
            + '<button type="button" class="btn-mini peligro" data-accion="eliminar-categoria" data-id="' + Number(c.id) + '" aria-label="Eliminar categoría">' + icono('basura', 15) + '</button>'
            + '</div></div>'
        ).join('');
    } catch (error) {
        const lista = document.getElementById('lista-categorias');
        if (lista) lista.innerHTML = bloqueError(error.message);
    }
}

async function abrirCategoriaForm(id = 0) {
    let categoria = null;

    if (id > 0) {
        categoria = estado.categorias.find((c) => Number(c.id) === Number(id)) || null;
        if (!categoria) {
            try {
                const datos = await api('categorias');
                estado.categorias = datos.items || [];
                categoria = estado.categorias.find((c) => Number(c.id) === Number(id)) || null;
            } catch (error) { /* se muestra el formulario vacío */ }
        }
    }

    abrirHoja(cabeceraHoja(
        id > 0 ? 'Editar categoría' : 'Nueva categoría',
        'Las categorías agrupan el calzado por tipo.'
    ) + '<div class="hoja-cuerpo">'
        + '<form data-form="categoria" data-id="' + (id > 0 ? Number(id) : 0) + '" novalidate>'
        + '<div class="campo"><label for="cat-nombre">Nombre *</label>'
        + '<input id="cat-nombre" name="nombre" required maxlength="80" autocomplete="off" '
        + 'placeholder="Ej. Deportivo" value="' + esc(categoria ? categoria.nombre : '') + '"></div>'
        + '<div class="campo"><label for="cat-descripcion">Descripción</label>'
        + '<textarea id="cat-descripcion" name="descripcion" maxlength="500" '
        + 'placeholder="¿Qué calzado incluye?">' + esc(categoria ? (categoria.descripcion || '') : '') + '</textarea></div>'
        + '<button type="submit" class="btn btn-primario btn-bloque">'
        + icono('check', 18) + ' ' + (id > 0 ? 'Guardar cambios' : 'Crear categoría') + '</button>'
        + '</form></div>');
}

async function renderProveedores() {
    dom.contenido.innerHTML = '<div class="barra-acciones"><span class="contador">Distribuidores y contactos de compra.</span>'
        + '<button type="button" class="btn btn-primario" data-accion="nuevo-proveedor">'
        + icono('mas', 16) + ' Nuevo</button></div>'
        + '<div id="lista-proveedores">' + esqueletoLista(4) + '</div>';

    try {
        const datos = await api('proveedores');
        if (estado.vista !== 'proveedores') return;

        estado.proveedores = datos.items || [];
        const lista = document.getElementById('lista-proveedores');
        if (!lista) return;

        if (!estado.proveedores.length) {
            lista.innerHTML = '<div class="vacio">' + icono('proveedor', 38)
                + '<h3>Aún no hay proveedores</h3><p>Agrega el primero para tener sus datos de contacto a mano.</p>'
                + '<button type="button" class="btn btn-primario" data-accion="nuevo-proveedor">'
                + icono('mas', 17) + ' Nuevo proveedor</button></div>';
            return;
        }

        lista.innerHTML = estado.proveedores.map((pr) => {
            const detalles = [pr.contacto || 'Sin contacto'];
            if (pr.telefono) detalles.push(pr.telefono);
            if (pr.email) detalles.push(pr.email);

            return '<div class="entidad">'
                + '<span class="mini-avatar azul">' + esc(iniciales(pr.nombre, 2)) + '</span>'
                + '<div class="entidad-info"><strong>' + esc(pr.nombre) + '</strong>'
                + '<span>' + esc(detalles.join(' · ')) + ' · ' + Number(pr.productos)
                + ' producto' + (Number(pr.productos) === 1 ? '' : 's') + '</span></div>'
                + '<div class="entidad-acciones">'
                + '<button type="button" class="btn-mini" data-accion="editar-proveedor" data-id="' + Number(pr.id) + '" aria-label="Editar proveedor">' + icono('editar', 15) + '</button>'
                + '<button type="button" class="btn-mini peligro" data-accion="eliminar-proveedor" data-id="' + Number(pr.id) + '" aria-label="Eliminar proveedor">' + icono('basura', 15) + '</button>'
                + '</div></div>';
        }).join('');
    } catch (error) {
        const lista = document.getElementById('lista-proveedores');
        if (lista) lista.innerHTML = bloqueError(error.message);
    }
}

async function abrirProveedorForm(id = 0) {
    let proveedor = null;

    if (id > 0) {
        proveedor = estado.proveedores.find((p) => Number(p.id) === Number(id)) || null;
        if (!proveedor) {
            try {
                const datos = await api('proveedores');
                estado.proveedores = datos.items || [];
                proveedor = estado.proveedores.find((p) => Number(p.id) === Number(id)) || null;
            } catch (error) { /* formulario vacío */ }
        }
    }

    abrirHoja(cabeceraHoja(
        id > 0 ? 'Editar proveedor' : 'Nuevo proveedor',
        'Datos del distribuidor o contacto de compra.'
    ) + '<div class="hoja-cuerpo">'
        + '<form data-form="proveedor" data-id="' + (id > 0 ? Number(id) : 0) + '" novalidate>'
        + '<div class="campo"><label for="pr-nombre">Nombre o razón social *</label>'
        + '<input id="pr-nombre" name="nombre" required maxlength="150" autocomplete="off" '
        + 'placeholder="Distribuidora…" value="' + esc(proveedor ? proveedor.nombre : '') + '"></div>'
        + '<div class="campo"><label for="pr-contacto">Persona de contacto</label>'
        + '<input id="pr-contacto" name="contacto" maxlength="120" autocomplete="off" '
        + 'placeholder="Nombre del vendedor" value="' + esc(proveedor ? (proveedor.contacto || '') : '') + '"></div>'
        + '<div class="fila-2">'
        + '<div class="campo"><label for="pr-telefono">Teléfono</label>'
        + '<input id="pr-telefono" name="telefono" type="tel" maxlength="30" autocomplete="off" '
        + 'placeholder="818-000-0000" value="' + esc(proveedor ? (proveedor.telefono || '') : '') + '"></div>'
        + '<div class="campo"><label for="pr-email">Correo</label>'
        + '<input id="pr-email" name="email" type="email" maxlength="150" autocomplete="off" '
        + 'placeholder="ventas@proveedor.com" value="' + esc(proveedor ? (proveedor.email || '') : '') + '"></div>'
        + '</div>'
        + '<div class="campo"><label for="pr-direccion">Dirección</label>'
        + '<textarea id="pr-direccion" name="direccion" maxlength="500" '
        + 'placeholder="Calle, número, ciudad…">' + esc(proveedor ? (proveedor.direccion || '') : '') + '</textarea></div>'
        + '<button type="submit" class="btn btn-primario btn-bloque">'
        + icono('check', 18) + ' ' + (id > 0 ? 'Guardar cambios' : 'Crear proveedor') + '</button>'
        + '</form></div>');
}

/* ------------------------------------------------------------
   Más / cuenta
   ------------------------------------------------------------ */
async function renderMas() {
    const usuario = estado.usuario || {};
    const rol = usuario.rol === 'admin' ? 'Administrador' : 'Vendedor';
    const instalada = window.matchMedia('(display-mode: standalone)').matches
        || window.navigator.standalone === true;

    dom.contenido.innerHTML =
        '<div class="usuario-card">'
        + '<span class="usuario-avatar">' + esc(iniciales(usuario.nombre, 2)) + '</span>'
        + '<div class="usuario-datos"><strong>' + esc(usuario.nombre || 'Usuario') + '</strong>'
        + '<span>' + esc(usuario.email || '') + '</span><small>' + esc(rol) + '</small></div>'
        + '</div>'

        + '<p class="seccion-titulo">Catálogo</p>'
        + '<div class="menu-lista">'
        + '<button type="button" class="menu-item" data-vista="categorias">'
        + '<span class="menu-icono">' + icono('categoria', 19) + '</span>'
        + '<span class="menu-texto">Categorías<small id="mas-categorias">Organiza el calzado por tipo</small></span>'
        + '<span class="chevron">' + icono('chevron', 16) + '</span></button>'
        + '<button type="button" class="menu-item" data-vista="proveedores">'
        + '<span class="menu-icono">' + icono('proveedor', 19) + '</span>'
        + '<span class="menu-texto">Proveedores<small id="mas-proveedores">Directorio de compras</small></span>'
        + '<span class="chevron">' + icono('chevron', 16) + '</span></button>'
        + '</div>'

        + '<p class="seccion-titulo">Aplicación</p>'
        + '<div class="menu-lista">'
        + (!instalada
            ? '<button type="button" class="menu-item" data-accion="instalar">'
              + '<span class="menu-icono">' + icono('instalar', 19) + '</span>'
              + '<span class="menu-texto">Instalar en el teléfono<small>Acceso directo sin navegador</small></span>'
              + '<span class="chevron">' + icono('chevron', 16) + '</span></button>'
            : '<div class="menu-item"><span class="menu-icono">' + icono('check', 19) + '</span>'
              + '<span class="menu-texto">App instalada<small>Se abre como aplicación nativa</small></span></div>')
        + '<button type="button" class="menu-item" data-accion="instalar-ayuda">'
        + '<span class="menu-icono">' + icono('alerta', 19) + '</span>'
        + '<span class="menu-texto">¿Cómo instalar?<small>Pasos para Android e iPhone</small></span>'
        + '<span class="chevron">' + icono('chevron', 16) + '</span></button>'
        + '</div>'

        + '<p class="seccion-titulo">Sesión</p>'
        + '<div class="menu-lista">'
        + '<button type="button" class="menu-item" data-accion="cerrar-sesion">'
        + '<span class="menu-icono" style="background:var(--rojo-suave);color:var(--rojo);">' + icono('salir', 19) + '</span>'
        + '<span class="menu-texto">Cerrar sesión<small>Salir de este dispositivo</small></span>'
        + '<span class="chevron">' + icono('chevron', 16) + '</span></button>'
        + '</div>'

        + '<p class="login-pie">Piso Firme · v1.0<br>Inventario compartido con la versión web</p>';

    try {
        const [categorias, proveedores] = await Promise.all([
            api('categorias'),
            api('proveedores')
        ]);

        if (estado.vista !== 'mas') return;

        estado.categorias = categorias.items || [];
        estado.proveedores = proveedores.items || [];

        const textoCategorias = document.getElementById('mas-categorias');
        const textoProveedores = document.getElementById('mas-proveedores');

        if (textoCategorias) {
            textoCategorias.textContent = estado.categorias.length + ' categoría'
                + (estado.categorias.length === 1 ? '' : 's') + ' registrada'
                + (estado.categorias.length === 1 ? '' : 's');
        }
        if (textoProveedores) {
            textoProveedores.textContent = estado.proveedores.length + ' proveedor'
                + (estado.proveedores.length === 1 ? '' : 'es') + ' registrado'
                + (estado.proveedores.length === 1 ? '' : 's');
        }
    } catch (error) {
        /* los contadores quedan con el texto por defecto */
    }
}

function instalarApp() {
    if (estado.instalacion) {
        estado.instalacion.prompt();
        estado.instalacion.userChoice.then((eleccion) => {
            if (eleccion.outcome === 'accepted') {
                toast('Instalando Piso Firme…', 'exito');
            }
            estado.instalacion = null;
        });
        return;
    }

    mostrarInstruccionesInstalacion();
}

function mostrarInstruccionesInstalacion() {
    const esIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);

    const pasos = esIOS
        ? '<p>1. Abre esta página en <strong>Safari</strong>.</p>'
          + '<p>2. Toca el botón <strong>Compartir</strong> (cuadrado con flecha).</p>'
          + '<p>3. Elige <strong>Añadir a pantalla de inicio</strong>.</p>'
          + '<p>4. Confirma con <strong>Añadir</strong>.</p>'
        : '<p>1. Abre esta página en <strong>Chrome</strong>.</p>'
          + '<p>2. Toca el menú <strong>⋮</strong> de la esquina superior.</p>'
          + '<p>3. Elige <strong>Instalar aplicación</strong> o <strong>Añadir a pantalla de inicio</strong>.</p>'
          + '<p>4. Confirma con <strong>Instalar</strong>.</p>';

    abrirHoja(cabeceraHoja('Instalar la app', 'Piso Firme se abre como una app, sin barra del navegador.')
        + '<div class="hoja-cuerpo">'
        + '<div class="detalle-descripcion" style="line-height:1.7;">' + pasos + '</div>'
        + '<p class="campo-ayuda">La instalación completa requiere <strong>HTTPS</strong> o abrir la app en <strong>localhost</strong>. '
        + 'Si entras por la red local con <code>http://</code>, Chrome puede ofrecer solo «Añadir a pantalla de inicio»: '
        + 'la app funcionará igual, pero como acceso directo.</p>'
        + '<p class="campo-ayuda">El inventario se consulta en línea, así que el teléfono debe tener conexión al servidor.</p>'
        + '<button type="button" class="btn btn-secundario btn-bloque" data-accion="cerrar-hoja">Entendido</button>'
        + '</div>');
}

/* ------------------------------------------------------------
   Acciones de datos
   ------------------------------------------------------------ */
async function guardarProducto(formulario) {
    const datos = new FormData(formulario);
    const id = Number(formulario.dataset.id || 0);
    const checkActivo = formulario.querySelector('[name="activo"]');

    const cuerpo = {
        id: id,
        codigo: String(datos.get('codigo') || '').trim(),
        nombre: String(datos.get('nombre') || '').trim(),
        descripcion: String(datos.get('descripcion') || '').trim(),
        categoria_id: Number(datos.get('categoria_id') || 0),
        proveedor_id: Number(datos.get('proveedor_id') || 0),
        marca: String(datos.get('marca') || '').trim(),
        talla: String(datos.get('talla') || '').trim(),
        color: String(datos.get('color') || '').trim(),
        precio_compra: String(datos.get('precio_compra') || '0'),
        precio_venta: String(datos.get('precio_venta') || '0'),
        stock_minimo: String(datos.get('stock_minimo') || '0'),
        stock: String(datos.get('stock') || '0'),
        activo: checkActivo ? checkActivo.checked : true
    };

    const respuesta = await api('producto-guardar', { method: 'POST', body: cuerpo });
    cerrarHoja(true);
    toast(respuesta.mensaje || 'Producto guardado.', 'exito');
    await refrescarVista();
}

async function guardarMovimiento(formulario) {
    const datos = new FormData(formulario);

    const cuerpo = {
        producto_id: Number(datos.get('producto_id') || 0),
        tipo: String(datos.get('tipo') || 'entrada'),
        cantidad: Number(datos.get('cantidad') || 0),
        motivo: String(datos.get('motivo') || '').trim()
    };

    const respuesta = await api('movimiento', { method: 'POST', body: cuerpo });
    cerrarHoja(true);
    toast(respuesta.mensaje || 'Movimiento registrado.', 'exito');
    await refrescarVista();
}

async function guardarCategoria(formulario) {
    const datos = new FormData(formulario);
    const id = Number(formulario.dataset.id || 0);

    const respuesta = await api('categoria-guardar', {
        method: 'POST',
        body: {
            id: id,
            nombre: String(datos.get('nombre') || '').trim(),
            descripcion: String(datos.get('descripcion') || '').trim()
        }
    });

    cerrarHoja(true);
    toast(respuesta.mensaje || 'Categoría guardada.', 'exito');

    if (estado.vista === 'categorias') await renderCategorias();
    else await refrescarVista();
}

async function guardarProveedor(formulario) {
    const datos = new FormData(formulario);
    const id = Number(formulario.dataset.id || 0);

    const respuesta = await api('proveedor-guardar', {
        method: 'POST',
        body: {
            id: id,
            nombre: String(datos.get('nombre') || '').trim(),
            contacto: String(datos.get('contacto') || '').trim(),
            telefono: String(datos.get('telefono') || '').trim(),
            email: String(datos.get('email') || '').trim(),
            direccion: String(datos.get('direccion') || '').trim()
        }
    });

    cerrarHoja(true);
    toast(respuesta.mensaje || 'Proveedor guardado.', 'exito');

    if (estado.vista === 'proveedores') await renderProveedores();
    else await refrescarVista();
}

async function cambiarEstadoProducto(id) {
    try {
        const respuesta = await api('producto-estado', { method: 'POST', body: { id: id } });
        cerrarHoja(true);
        toast(respuesta.mensaje || 'Estado actualizado.', 'exito');
        await refrescarVista();
    } catch (error) {
        toast(error.message, 'error');
    }
}

async function eliminarProducto(id) {
    const producto = estado.productos.items.find((p) => Number(p.id) === Number(id));
    const nombre = producto ? producto.nombre : 'este producto';

    if (!confirm('¿Eliminar «' + nombre + '» definitivamente? Esta acción no se puede deshacer.')) return;

    try {
        const respuesta = await api('producto-eliminar', { method: 'POST', body: { id: id } });
        cerrarHoja(true);
        toast(respuesta.mensaje || 'Producto eliminado.', 'exito');
        await refrescarVista();
    } catch (error) {
        toast(error.message, 'error');
    }
}

async function eliminarCategoria(id) {
    const categoria = estado.categorias.find((c) => Number(c.id) === Number(id));
    const nombre = categoria ? categoria.nombre : 'esta categoría';

    if (!confirm('¿Eliminar la categoría «' + nombre + '»?')) return;

    try {
        const respuesta = await api('categoria-eliminar', { method: 'POST', body: { id: id } });
        toast(respuesta.mensaje || 'Categoría eliminada.', 'exito');
        await renderCategorias();
    } catch (error) {
        toast(error.message, 'error');
    }
}

async function eliminarProveedor(id) {
    const proveedor = estado.proveedores.find((p) => Number(p.id) === Number(id));
    const nombre = proveedor ? proveedor.nombre : 'este proveedor';

    if (!confirm('¿Eliminar el proveedor «' + nombre + '»?')) return;

    try {
        const respuesta = await api('proveedor-eliminar', { method: 'POST', body: { id: id } });
        toast(respuesta.mensaje || 'Proveedor eliminado.', 'exito');
        await renderProveedores();
    } catch (error) {
        toast(error.message, 'error');
    }
}

/* ------------------------------------------------------------
   Eventos
   ------------------------------------------------------------ */
function manejarClic(evento) {
    if (evento.target === dom.hojaFondo) {
        cerrarHoja();
        return;
    }

    const botonVista = evento.target.closest('[data-vista]');
    if (botonVista && !botonVista.closest('#hoja')) {
        evento.preventDefault();
        cambiarVista(botonVista.dataset.vista);
        return;
    }

    const demo = evento.target.closest('[data-demo]');
    if (demo) {
        const cuentas = {
            admin: ['admin@zapateria.com', 'admin123'],
            vendedor: ['vendedor@zapateria.com', 'vendedor123']
        };
        const cuenta = cuentas[demo.dataset.demo];
        if (cuenta) {
            document.getElementById('login-email').value = cuenta[0];
            document.getElementById('login-password').value = cuenta[1];
            dom.loginError.hidden = true;
        }
        return;
    }

    const botonTipo = evento.target.closest('.segmento button[data-tipo]');
    if (botonTipo) {
        const segmento = botonTipo.closest('.segmento');
        const tipo = botonTipo.dataset.tipo;

        segmento.querySelectorAll('button[data-tipo]').forEach((boton) => {
            boton.classList.toggle('activo', boton === botonTipo);
        });
        segmento.dataset.tipo = tipo;

        const oculto = segmento.querySelector('input[name="tipo"]');
        if (oculto) oculto.value = tipo;
        return;
    }

    const botonPaso = evento.target.closest('[data-paso]');
    if (botonPaso) {
        const entrada = document.getElementById('mov-cantidad');
        if (entrada) {
            const actual = Math.max(1, Number(entrada.value) || 1);
            entrada.value = String(Math.max(1, actual + Number(botonPaso.dataset.paso)));
        }
        return;
    }

    const accionEl = evento.target.closest('[data-accion]');
    if (!accionEl) return;

    const accion = accionEl.dataset.accion;
    const id = Number(accionEl.dataset.id || 0);

    switch (accion) {
        case 'ver-password': {
            const entrada = document.getElementById('login-password');
            if (entrada) {
                const visible = entrada.type === 'text';
                entrada.type = visible ? 'password' : 'text';
                accionEl.setAttribute('aria-pressed', String(!visible));
            }
            break;
        }
        case 'cerrar-hoja':
            cerrarHoja();
            break;
        case 'volver':
            cambiarVista('mas');
            break;
        case 'actualizar-panel':
            renderPanel();
            break;
        case 'ver-productos-bajo':
            estado.productos.estado = 'bajo';
            estado.productos.pagina = 1;
            cambiarVista('productos');
            break;
        case 'ver-todos-movimientos':
        case 'ver-movimientos':
            cambiarVista('movimientos');
            break;
        case 'ver-categorias':
            cambiarVista('categorias');
            break;
        case 'ver-proveedores':
            cambiarVista('proveedores');
            break;
        case 'nuevo-producto':
            abrirProductoForm(0);
            break;
        case 'ver-producto':
            abrirProducto(id);
            break;
        case 'editar-producto':
            abrirProductoForm(id);
            break;
        case 'entrada':
            abrirMovimientoForm(id, 'entrada');
            break;
        case 'salida':
            abrirMovimientoForm(id, 'salida');
            break;
        case 'estado-producto':
            cambiarEstadoProducto(id);
            break;
        case 'eliminar-producto':
            eliminarProducto(id);
            break;
        case 'filtrar-productos': {
            const nuevoEstado = accionEl.dataset.estado;
            if (estado.productos.estado === nuevoEstado) break;
            estado.productos.estado = nuevoEstado;
            estado.productos.pagina = 1;
            document.querySelectorAll('#chips-productos .chip').forEach((chip) => {
                chip.classList.toggle('activo', chip.dataset.estado === nuevoEstado);
            });
            cargarProductos(false);
            break;
        }
        case 'mas-productos':
            estado.productos.pagina += 1;
            cargarProductos(true);
            break;
        case 'nueva-entrada':
            abrirMovimientoForm(0, 'entrada');
            break;
        case 'nueva-salida':
            abrirMovimientoForm(0, 'salida');
            break;
        case 'filtrar-movimientos': {
            const nuevoTipo = accionEl.dataset.tipoFiltro;
            if (estado.movimientos.tipo === nuevoTipo) break;
            estado.movimientos.tipo = nuevoTipo;
            estado.movimientos.pagina = 1;
            document.querySelectorAll('#chips-movimientos .chip').forEach((chip) => {
                chip.classList.toggle('activo', chip.dataset.tipoFiltro === nuevoTipo);
            });
            cargarMovimientos(false);
            break;
        }
        case 'mas-movimientos':
            estado.movimientos.pagina += 1;
            cargarMovimientos(true);
            break;
        case 'nueva-categoria':
            abrirCategoriaForm(0);
            break;
        case 'editar-categoria':
            abrirCategoriaForm(id);
            break;
        case 'eliminar-categoria':
            eliminarCategoria(id);
            break;
        case 'nuevo-proveedor':
            abrirProveedorForm(0);
            break;
        case 'editar-proveedor':
            abrirProveedorForm(id);
            break;
        case 'eliminar-proveedor':
            eliminarProveedor(id);
            break;
        case 'instalar':
            instalarApp();
            break;
        case 'instalar-ayuda':
            mostrarInstruccionesInstalacion();
            break;
        case 'cerrar-sesion':
            cerrarSesion();
            break;
        case 'reintentar':
            cambiarVista(estado.vista);
            break;
        default:
            break;
    }
}

function manejarEntradaTexto(evento) {
    if (evento.target.id === 'buscar-productos') {
        estado.productos.q = evento.target.value.trim();
        estado.productos.pagina = 1;
        clearTimeout(manejarEntradaTexto.temporizadorProductos);
        manejarEntradaTexto.temporizadorProductos = setTimeout(() => cargarProductos(false), 350);
    }

    if (evento.target.id === 'buscar-movimientos') {
        estado.movimientos.q = evento.target.value.trim();
        estado.movimientos.pagina = 1;
        clearTimeout(manejarEntradaTexto.temporizadorMovimientos);
        manejarEntradaTexto.temporizadorMovimientos = setTimeout(() => cargarMovimientos(false), 350);
    }
}

function manejarCambio(evento) {
    if (evento.target.id === 'filtro-categoria') {
        estado.productos.categoria = Number(evento.target.value) || 0;
        estado.productos.pagina = 1;
        cargarProductos(false);
    }

    if (evento.target.id === 'mov-producto') {
        actualizarPistaStock();
    }
}

async function manejarEnvio(evento) {
    const formulario = evento.target.closest('form[data-form]');
    if (!formulario) return;

    evento.preventDefault();

    if (formulario.dataset.enviando === '1') return;
    formulario.dataset.enviando = '1';

    const boton = formulario.querySelector('[type="submit"]');
    const contenidoOriginal = boton ? boton.innerHTML : '';

    if (boton) {
        boton.disabled = true;
        boton.innerHTML = '<span class="spinner" style="width:16px;height:16px;border-width:2px;border-top-color:#fff"></span> Guardando…';
    }

    try {
        switch (formulario.dataset.form) {
            case 'login':
                await enviarLogin(formulario);
                break;
            case 'producto':
                await guardarProducto(formulario);
                break;
            case 'movimiento':
                await guardarMovimiento(formulario);
                break;
            case 'categoria':
                await guardarCategoria(formulario);
                break;
            case 'proveedor':
                await guardarProveedor(formulario);
                break;
            default:
                break;
        }
    } catch (error) {
        if (formulario.dataset.form === 'login') mostrarErrorLogin(error.message);
        else mostrarErrorHoja(error.message);
    } finally {
        delete formulario.dataset.enviando;
        if (boton) {
            boton.disabled = false;
            boton.innerHTML = contenidoOriginal;
        }
    }
}

/* ------------------------------------------------------------
   Soporte de interfaz
   ------------------------------------------------------------ */
function abrirHoja(html) {
    dom.hoja.innerHTML = html;

    if (dom.hojaFondo.hidden) {
        dom.hojaFondo.hidden = false;
        requestAnimationFrame(() => dom.hojaFondo.classList.add('visible'));
    }

    document.body.classList.add('sin-scroll');
}

function cerrarHoja(inmediato = false) {
    if (dom.hojaFondo.hidden) return;

    dom.hojaFondo.classList.remove('visible');
    document.body.classList.remove('sin-scroll');

    if (inmediato) {
        dom.hojaFondo.hidden = true;
        dom.hoja.innerHTML = '';
        return;
    }

    setTimeout(() => {
        if (!dom.hojaFondo.classList.contains('visible')) {
            dom.hojaFondo.hidden = true;
            dom.hoja.innerHTML = '';
        }
    }, 240);
}

function cabeceraHoja(titulo, subtitulo = '') {
    return '<div class="hoja-agarre"></div>'
        + '<header class="hoja-cabecera"><h2>' + esc(titulo) + '</h2>'
        + '<button type="button" class="btn-icono" data-accion="cerrar-hoja" aria-label="Cerrar">'
        + icono('x', 18) + '</button></header>'
        + (subtitulo ? '<p class="hoja-descripcion">' + esc(subtitulo) + '</p>' : '');
}

function mostrarErrorHoja(mensaje) {
    const cuerpo = dom.hoja.querySelector('.hoja-cuerpo');
    if (!cuerpo) {
        toast(mensaje, 'error');
        return;
    }

    let alerta = cuerpo.querySelector('.alerta-error');
    if (!alerta) {
        alerta = document.createElement('div');
        alerta.className = 'alerta alerta-error';
        cuerpo.prepend(alerta);
    }

    alerta.textContent = mensaje;
    alerta.scrollIntoView({ block: 'center', behavior: 'smooth' });
}

function bloqueError(mensaje, conReintento = true) {
    return '<div class="vacio">'
        + '<span class="stat-icono rojo">' + icono('alerta', 22) + '</span>'
        + '<h3>No se pudo cargar</h3>'
        + '<p>' + esc(mensaje) + '</p>'
        + (conReintento
            ? '<button type="button" class="btn btn-secundario" data-accion="reintentar">Reintentar</button>'
            : '<button type="button" class="btn btn-secundario" data-accion="cerrar-hoja">Cerrar</button>')
        + '</div>';
}

function esqueletoLista(cantidad) {
    return new Array(cantidad).fill('<div class="esqueleto esqueleto-linea"></div>').join('');
}

let temporizadorToast = null;

function toast(mensaje, tipo = 'exito') {
    clearTimeout(temporizadorToast);

    dom.toast.textContent = mensaje;
    dom.toast.className = 'toast ' + tipo;
    void dom.toast.offsetWidth;
    dom.toast.classList.add('visible');

    temporizadorToast = setTimeout(() => {
        dom.toast.classList.remove('visible');
    }, 3200);
}

function actualizarConexion() {
    if (dom.sinConexion) dom.sinConexion.hidden = navigator.onLine;
}

/* ------------------------------------------------------------
   Service worker
   ------------------------------------------------------------ */
function registrarServiceWorker() {
    if (!('serviceWorker' in navigator)) return;
    if (location.protocol !== 'http:' && location.protocol !== 'https:') return;

    window.addEventListener('load', () => {
        navigator.serviceWorker.register('sw.js', { scope: './' }).catch((error) => {
            console.warn('No se pudo registrar el service worker:', error);
        });
    });
}
