# 👟 Piso Firme · Inventario para zapatería

Sistema web para administrar el catálogo, las existencias y los movimientos de una
zapatería. Construido con **PHP 8**, **PostgreSQL** y **HTML/CSS/JS** puro, sin
frameworks ni dependencias externas.

> Incluye datos de ejemplo listos para probar: 25 productos, 8 categorías,
> 3 proveedores y movimientos de inventario.

---

## ✨ Funcionalidades

- **Inicio de sesión** con contraseñas cifradas (bcrypt) y protección CSRF.
- **Panel de control** con:
  - Productos activos, unidades en almacén y valor total del inventario.
  - Alertas de productos agotados o por debajo del stock mínimo.
  - Distribución del stock por categoría.
  - Últimos movimientos registrados.
- **Productos**: alta, edición, activación/desactivación, búsqueda por nombre,
  código, marca o color, filtros por categoría/estado y paginación.
- **Movimientos**: entradas y salidas de inventario con validación de stock,
  motivo, usuario responsable e historial filtrable.
- **Categorías y proveedores**: alta, edición y eliminación protegida.
- **Diseño responsive** con menú lateral colapsable en pantallas pequeñas.

---

## 🧰 Tecnologías

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.1+ (PDO) |
| Base de datos | PostgreSQL 14+ |
| Frontend | HTML5, CSS3 y JavaScript vanilla |
| Tipografía | Inter (Google Fonts) |

---

## ✅ Requisitos

1. **PHP 8.1 o superior** con las extensiones `pdo_pgsql` y `pgsql` habilitadas.
2. **PostgreSQL 14 o superior** en ejecución.
3. Un navegador moderno.

Puedes comprobar tus extensiones con:

```bash
php -m | findstr pgsql     # Windows
php -m | grep pgsql        # Linux / macOS
```

---

## 🚀 Instalación

### 1. Clona el repositorio

```bash
git clone https://github.com/TU-USUARIO/piso-firme-inventario.git
cd piso-firme-inventario
```

### 2. Crea la base de datos

```bash
createdb -U postgres -h 127.0.0.1 zapateria_db
psql -U postgres -h 127.0.0.1 -d zapateria_db -f schema.sql
```

> En Windows también puedes usar **pgAdmin** o **SQL Shell (psql)**.
> Si tu usuario de PostgreSQL no se llama `postgres`, usa el que tengas.

### 3. Configura la conexión

Copia el archivo de ejemplo y edita tus credenciales:

```bash
copy config.example.php config.php     # Windows
cp config.example.php config.php       # Linux / macOS
```

```php
const DB_HOST = '127.0.0.1';
const DB_PORT = '5432';
const DB_NAME = 'zapateria_db';
const DB_USER = 'postgres';
const DB_PASS = 'TU_CONTRASEÑA';
```

> `config.php` está en `.gitignore` para no subir contraseñas al repositorio.

### 4. Inicia el servidor

**Windows:** haz doble clic en `iniciar.bat`.

**Manual:**

```bash
php -S 127.0.0.1:8080
```

**Con XAMPP/Apache:** copia la carpeta dentro de `htdocs` y abre
`http://localhost/piso-firme-inventario/`.

### 5. Abre la aplicación

👉 **http://127.0.0.1:8080**

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@zapateria.com` | `admin123` |
| Vendedor | `vendedor@zapateria.com` | `vendedor123` |

> Cambia estas contraseñas antes de usar el sistema en producción.

---

## 📖 Cómo utilizar la página

### 1. Iniciar sesión

1. Abre la URL de la aplicación.
2. Escribe tu correo y contraseña.
3. Pulsa **Entrar al panel**.

Si los datos son incorrectos verás un mensaje de error. Para salir, usa el botón
de salida (ícono de puerta) en la esquina inferior del menú lateral.

### 2. Panel de control

Es la primera pantalla después de iniciar sesión. Muestra:

- **Productos activos:** total de modelos disponibles en catálogo.
- **Unidades en almacén:** suma de todas las existencias.
- **Valor del inventario:** unidades × precio de venta.
- **Requieren reposición:** productos con stock igual o menor al mínimo.
- **Productos por reponer:** tabla con los artículos más urgentes.
- **Stock por categoría:** gráfica de barras con la distribución actual.
- **Acciones rápidas:** accesos directos a las tareas más comunes.
- **Últimos movimientos:** historial reciente de entradas y salidas.

### 3. Productos

Ve a **Productos** en el menú lateral.

#### Buscar y filtrar
- Escribe en el buscador para encontrar por **nombre, código, marca o color**.
- Filtra por **categoría** o por **estado** (activos, inactivos, stock bajo).
- Pulsa **Filtrar**; usa **Limpiar** para quitar los filtros.

#### Registrar un producto nuevo
1. Pulsa **+ Nuevo producto**.
2. Completa la ficha:
   - **Código** y **nombre** son obligatorios y el código debe ser único.
   - Categoría, proveedor, marca, talla, color y descripción son opcionales.
   - **Precio de compra**, **precio de venta** y **stock mínimo**.
   - **Stock inicial**: si es mayor a cero se crea automáticamente un movimiento
     de entrada llamado *Inventario inicial*.
3. Pulsa **Registrar producto**.

#### Editar un producto
1. Pulsa el ícono de lápiz en la fila del producto.
2. Modifica los datos y guarda con **Guardar cambios**.

> El stock **no** se edita desde la ficha: se modifica registrando movimientos,
> para conservar el historial completo.

#### Activar, desactivar o eliminar
- **X**: desactiva el producto (deja de aparecer en los selectores de movimientos).
- **✓**: reactiva un producto inactivo.
- **Basura**: elimina definitivamente. Solo se permite si el producto **no tiene
  movimientos**; de lo contrario, desactívalo para conservar el historial.

### 4. Movimientos de inventario

Ve a **Movimientos**.

#### Registrar una entrada (compra o reposición)
1. Selecciona el **producto** (verás su stock actual entre paréntesis).
2. Elige **Entrada**.
3. Indica la **cantidad** y un **motivo** (opcional, por ejemplo
   “Reposición proveedor”).
4. Pulsa **Registrar movimiento**. El stock aumenta automáticamente.

#### Registrar una salida (venta o ajuste)
1. Selecciona el producto.
2. Elige **Salida**.
3. Indica la cantidad y el motivo (por ejemplo “Venta mostrador”).
4. Pulsa **Registrar movimiento**.

Si la cantidad supera el stock disponible, el sistema **rechaza** la operación y
muestra cuántas unidades hay.

#### Consultar el historial
- Filtra por **todos / entradas / salidas**.
- Busca por nombre o código de producto.
- Cada fila muestra fecha, producto, tipo, cantidad, motivo, usuario y stock actual.

> Cada movimiento queda registrado con el usuario que lo realizó. No se pueden
> editar ni borrar desde la interfaz, garantizando la trazabilidad.

### 5. Categorías

Ve a **Categorías**.

- **Crear:** escribe el nombre (obligatorio) y una descripción, y pulsa **Crear**.
- **Editar:** pulsa el lápiz en la fila de la categoría.
- **Eliminar:** pulsa la basura. Solo se permite si la categoría **no tiene
  productos** asignados.

La lista muestra cuántos productos y unidades tiene cada categoría.

### 6. Proveedores

Ve a **Proveedores**.

- **Crear:** nombre o razón social (obligatorio), persona de contacto, teléfono,
  correo y dirección.
- **Editar:** pulsa el lápiz en la fila correspondiente.
- **Eliminar:** solo se permite si el proveedor **no tiene productos** asociados.

El correo, si se captura, debe tener un formato válido.

### 7. Cerrar sesión

Pulsa el ícono de salida en la parte inferior del menú lateral. La sesión se
destruye y vuelves a la pantalla de acceso.

---

## 🗂️ Estructura del proyecto

```
.
├── iniciar.bat              # Lanza el servidor en Windows
├── GUIA_GITHUB.md           # Pasos para publicar el proyecto
├── config.example.php       # Plantilla de configuración
├── config.php               # Tus credenciales (no se sube a Git)
├── db.php                   # Conexión PDO a PostgreSQL
├── schema.sql               # Tablas + datos de ejemplo
├── login.php                # Inicio de sesión
├── logout.php               # Cierre de sesión
├── index.php                # Panel de control
├── productos.php            # Listado, búsqueda y acciones
├── producto_form.php        # Alta / edición de productos
├── movimientos.php          # Entradas, salidas e historial
├── categorias.php           # Administración de categorías
├── proveedores.php          # Administración de proveedores
├── includes/
│   ├── funciones.php        # Sesión, CSRF, helpers, iconos, paginación
│   ├── header.php           # Layout: menú lateral y barra superior
│   └── footer.php
└── assets/
    ├── css/estilos.css      # Estilos de toda la aplicación
    └── js/app.js            # Menú móvil, confirmaciones y avisos
```

---

## 🗄️ Modelo de datos

| Tabla | Descripción |
|-------|-------------|
| `usuarios` | Cuentas con rol `admin` / `vendedor` y contraseña cifrada. |
| `categorias` | Tipos de calzado (deportivo, formal, botas…). |
| `proveedores` | Distribuidores y datos de contacto. |
| `productos` | Catálogo con precios, talla, color, stock y stock mínimo. |
| `movimientos` | Entradas/salidas con cantidad, motivo, usuario y fecha. |

El stock solo cambia mediante movimientos, dentro de una transacción con
`SELECT … FOR UPDATE` para evitar condiciones de carrera.

---

## 🔐 Seguridad

- Consultas con **sentencias preparadas** (PDO) → previene inyección SQL.
- Salidas escapadas con `htmlspecialchars` → previene XSS.
- **Token CSRF** en todos los formularios `POST`.
- Contraseñas con `password_hash()` / `password_verify()`.
- Sesiones con cookie `HttpOnly` y `SameSite=Lax`.
- Credenciales fuera del repositorio mediante `.gitignore`.

---

## 🛠️ Solución de problemas

| Problema | Solución |
|----------|----------|
| *No fue posible conectar a PostgreSQL* | Revisa `config.php` y que el servicio esté encendido. |
| `could not find driver` | Habilita `extension=pdo_pgsql` en `php.ini` y reinicia el servidor. |
| La página se ve sin estilos | Abre la app desde `http://127.0.0.1:8080`, no como archivo `file://`. |
| Error “ya existe otro producto con ese código” | Usa un código distinto; los códigos son únicos. |
| No puedo eliminar un producto/categoría/proveedor | Tiene movimientos o productos asociados: desactívalo o reasigna primero. |
| El puerto 8080 está ocupado | Inicia con otro puerto: `php -S 127.0.0.1:8081`. |

---

## 📄 Licencia

Proyecto de uso libre con fines educativos y comerciales. Puedes adaptarlo a tu
propia zapatería.
