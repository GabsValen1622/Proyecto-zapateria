# 📱 Piso Firme · App móvil (PWA)

Versión móvil instalable del inventario de **Piso Firme**. Es una **PWA**
(Progressive Web App): se abre como una aplicación desde el teléfono, sin barra
del navegador, y comparte **la misma base de datos PostgreSQL** y los mismos
usuarios que la versión web.

> No es una app nativa: es una interfaz móvil que consume una API JSON en PHP.
> Los cambios que hagas aquí se ven al instante en la versión web y viceversa.

> 📘 **Instalación:** sigue la **[Guía de instalación detallada](GUIA_INSTALACION.md)**
> si necesitas el paso a paso completo para dejarla funcionando en tu teléfono.

---

## ✨ Funcionalidades

- **Acceso** con el mismo correo y contraseña de la versión web.
- **Panel** con productos activos, unidades, valor del inventario, alertas de
  reposición, stock por categoría y últimos movimientos.
- **Productos**:
  - Búsqueda por nombre, código, marca o color.
  - Filtros por estado (activos, stock bajo, inactivos) y categoría.
  - Alta, edición, activación/desactivación y eliminación protegida.
  - Detalle con precios, stock, categoría, proveedor y descripción.
- **Movimientos**:
  - Entradas y salidas con pasos rápidos de cantidad.
  - Validación de stock disponible.
  - Historial con búsqueda y filtros por tipo.
- **Categorías y proveedores** con alta, edición y eliminación protegida.
- **Instalable** en Android e iPhone (requiere HTTPS o localhost).
- **Interfaz adaptada** a una mano: barra inferior, hojas deslizantes y avisos.

---

## 🧰 Tecnologías

| Capa | Tecnología |
|------|------------|
| Interfaz | HTML5, CSS3 y JavaScript vanilla (SPA) |
| API | PHP 8.1+ con PDO |
| Base de datos | PostgreSQL 14+ (la misma de la web) |
| Tipografía | Inter (Google Fonts) |
| Offline | Service Worker (solo la interfaz; los datos siempre son en línea) |

---

## ✅ Requisitos

1. La **versión web** de Piso Firme ya configurada y funcionando
   (`web app/config.php` con las credenciales de PostgreSQL).
2. **PHP 8.1 o superior** con `pdo_pgsql`.
3. **PostgreSQL** encendido.
4. Un navegador moderno (Chrome, Edge o Safari).

La app móvil **reutiliza** `web app/config.php`, `web app/db.php` y la base de
datos `zapateria_db`. No necesitas crear tablas ni cargar datos otra vez.

---

## 🚀 Cómo abrirla

> 📘 **¿Buscas el paso a paso completo, con capturas del proceso y opciones de
> instalación en el teléfono?** Consulta la
> **[Guía de instalación detallada](GUIA_INSTALACION.md)**.

### Opción rápida (Windows)

En la **raíz del proyecto** haz doble clic en **`iniciar-movil.bat`**. El
lanzador te pregunta si quieres el servidor solo para esta computadora o también
para el teléfono por Wi-Fi, y abre el navegador automáticamente.

### Opción manual

La carpeta debe servirse desde la **raíz del proyecto**, no desde `mobile app/`,
porque la API necesita subir un nivel para leer la configuración de la web.

```bash
cd "ruta/al/Proyecto predeterminado"
php -S 127.0.0.1:8080
```

Abre en el navegador:

👉 **http://127.0.0.1:8080/mobile%20app/**

> El espacio en el nombre de la carpeta se escribe `%20` en la URL.

### Cuentas de prueba

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@zapateria.com` | `admin123` |
| Vendedor | `vendedor@zapateria.com` | `vendedor123` |

> Cámbialas antes de usar el sistema en producción. Son las mismas cuentas de
> la versión web.

---

## 📲 Instalar en el teléfono

> 📘 Para la guía completa (requisitos, Wi-Fi, firewall, HTTPS con túnel,
> verificación y solución de problemas) abre
> **[GUIA_INSTALACION.md](GUIA_INSTALACION.md)**.

### Android (Chrome)

1. Abre la app en Chrome.
2. Toca el menú **⋮** → **Instalar aplicación** (o **Añadir a pantalla de inicio**).
3. Confirma **Instalar**.

### iPhone / iPad (Safari)

1. Abre la app en **Safari**.
2. Toca **Compartir** → **Añadir a pantalla de inicio**.
3. Confirma **Añadir**.

### Requisito importante: HTTPS

Chrome solo ofrece **Instalar aplicación** cuando la página se sirve por
**HTTPS** o desde **localhost**. Si abres la app por la red local con
`http://192.168.x.x:8080`, el navegador puede ofrecer únicamente **Añadir a
pantalla de inicio** (un acceso directo). La app funciona igual, pero no se abre
en modo independiente.

Para una instalación completa en teléfonos reales tienes dos opciones:

- Publicar el proyecto en un hosting con **HTTPS** (recomendado).
- Usar un túnel HTTPS temporal, por ejemplo:

  ```bash
  cloudflared tunnel --url http://127.0.0.1:8080
  ```

  o

  ```bash
  ngrok http 8080
  ```

  Abre en el teléfono la URL `https://…` que te devuelva el túnel.

### Acceso desde otro dispositivo en la misma red

1. Inicia el servidor escuchando en todas las interfaces:

   ```bash
   php -S 0.0.0.0:8080
   ```

2. Averigua la IP local de la computadora (`ipconfig` en Windows).
3. Abre `http://TU-IP:8080/mobile%20app/` en el teléfono.
4. Permite PHP en el Firewall de Windows si te lo pide.

> Recuerda: por HTTP en red local no habrá instalación completa, solo acceso
> directo.

---

## 📖 Cómo se usa

### 1. Iniciar sesión

Escribe tu correo y contraseña, o usa los botones de **acceso rápido** para
probar con las cuentas de ejemplo.

### 2. Panel

Primera pantalla después de entrar. Muestra los indicadores del inventario y
accesos directos a **Nuevo producto** y **Registrar entrada**. Toca un producto
por reponer para registrar una entrada de inmediato.

### 3. Productos

- Usa el buscador y los filtros de la parte superior.
- Toca un producto para ver su ficha completa.
- Desde la ficha puedes **Entrada**, **Salida**, **Editar**, **Desactivar** o
  **Eliminar**.
- El botón **+** abre el formulario de alta.

> El stock no se edita a mano: cambia registrando movimientos, para conservar el
> historial. Al crear un producto con stock inicial mayor a cero se genera un
> movimiento llamado *Inventario inicial*.

### 4. Movimientos

- **Entrada**: compra o reposición. Suma unidades.
- **Salida**: venta o ajuste. Resta unidades y no permite superar el stock.
- Filtra por **Todos / Entradas / Salidas** o busca por producto o código.

### 5. Más

Desde aquí puedes entrar a **Categorías** y **Proveedores**, instalar la app,
ver las instrucciones de instalación y **cerrar sesión**.

---

## 🗂️ Estructura

```
Proyecto predeterminado/
├── iniciar-movil.bat       # Lanzador de la app móvil (Windows)
├── web app/                # Sistema web (comparte la base de datos)
│   ├── config.php
│   └── …
└── mobile app/
    ├── index.html              # Interfaz (login + SPA)
    ├── api.php                 # API JSON (sesión, productos, movimientos…)
    ├── GUIA_INSTALACION.md     # Guía paso a paso para instalar en el teléfono
    ├── README.md               # Este archivo
    ├── manifest.webmanifest    # Metadatos de instalación
    ├── sw.js                   # Service Worker (caché de la interfaz)
    ├── css/
    │   └── estilos.css         # Tema móvil de Piso Firme
    ├── js/
    │   └── app.js              # Estado, vistas, formularios y API
    ├── img/
    │   ├── logo-completo.png
    │   └── logo-marca.png
    └── iconos/
        ├── icon-192.png
        ├── icon-512.png
        ├── maskable-512.png
        ├── apple-touch-icon.png
        └── favicon-32.png
```

---

## 🔌 API (resumen)

Todas las rutas se llaman como `api.php?ruta=…` y responden JSON.

| Ruta | Método | Descripción |
|------|--------|-------------|
| `sesion` | GET | Estado de sesión y token CSRF |
| `login` | POST | Iniciar sesión |
| `logout` | POST | Cerrar sesión |
| `panel` | GET | Indicadores y resúmenes |
| `catalogos` | GET | Categorías, proveedores y productos activos |
| `productos` | GET | Listado con búsqueda, filtros y paginación |
| `producto` | GET | Detalle por `id` |
| `producto-guardar` | POST | Crear o editar producto |
| `producto-estado` | POST | Activar / desactivar |
| `producto-eliminar` | POST | Eliminar (si no tiene movimientos) |
| `movimientos` | GET | Historial filtrable |
| `movimiento` | POST | Registrar entrada o salida |
| `categorias` | GET | Listado de categorías |
| `categoria-guardar` | POST | Crear o editar categoría |
| `categoria-eliminar` | POST | Eliminar categoría vacía |
| `proveedores` | GET | Listado de proveedores |
| `proveedor-guardar` | POST | Crear o editar proveedor |
| `proveedor-eliminar` | POST | Eliminar proveedor sin productos |

### Seguridad

- La sesión es la **misma cookie PHP** que usa la versión web.
- Las peticiones `POST` exigen la cabecera **`X-CSRF-Token`**.
- El token se obtiene en `sesion` y **cambia al iniciar sesión**.
- Las contraseñas se validan con `password_verify()`.
- Las consultas usan sentencias preparadas y el stock se mueve dentro de una
  transacción con `SELECT … FOR UPDATE`.

> Si la sesión caduca, la app pide volver a entrar automáticamente.

---

## 🌐 Sin conexión

El Service Worker guarda la **interfaz** (HTML, CSS, JS, logos) para que la app
abra rápido, pero **no guarda los datos del inventario**: la API siempre se
consulta en línea. Si el teléfono pierde conexión, verás el aviso
**“Sin conexión”** y las operaciones fallarán hasta recuperar la red.

---

## 🛠️ Solución de problemas

| Problema | Solución |
|----------|----------|
| *No se pudo conectar con el servidor* | Verifica que PHP y PostgreSQL estén encendidos. |
| *El servidor devolvió una respuesta no válida* | Abre la app desde la raíz del proyecto, no desde `mobile app/` como archivo local. |
| La app se ve sin estilos | Entra por `http://127.0.0.1:8080/mobile%20app/`, no como `file://`. |
| No aparece **Instalar aplicación** | Necesitas HTTPS o localhost; por HTTP en red local usa *Añadir a pantalla de inicio*. |
| *La sesión expiró* | Cierra sesión y vuelve a entrar. |
| No puedo eliminar un producto | Tiene movimientos registrados: desactívalo en su lugar. |
| Cambios que no aparecen | Desliza para actualizar o toca el botón de refrescar del panel. |

---

## 🧪 Notas de desarrollo

- La API vive en `api.php` y reutiliza `web app/config.php` mediante
  `require_once __DIR__ . '/../web app/config.php'`.
- El Service Worker **nunca** cachea `api.php`.
- Para forzar una actualización tras cambiar CSS/JS, sube la versión de `CACHE`
  en `sw.js` (`piso-firme-v1` → `piso-firme-v2`).
- Los iconos se generaron a partir de `web app/assets/img/logo-marca.png`.

---

## 📄 Licencia

Proyecto de uso libre con fines educativos y comerciales. Puedes adaptarlo a tu
propia zapatería.
