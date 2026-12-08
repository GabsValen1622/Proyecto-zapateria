# 📲 Guía de instalación paso a paso · Piso Firme móvil

Esta guía explica cómo **abrir, probar e instalar** la app móvil de Piso Firme en
un teléfono Android o iPhone, incluyendo las dos formas de servirla:

1. **Por la red local (HTTP)**: rápida, para probar. En Android/iPhone se agrega
   como acceso directo.
2. **Con HTTPS**: necesaria para que Chrome la instale como **aplicación**
   (pantalla completa, sin barra del navegador).

> La app móvil **no funciona sola**: necesita que la computadora (o el hosting)
> esté ejecutando PHP y tenga PostgreSQL encendido. No guarda datos en el
> teléfono; siempre consulta la misma base de datos que la versión web.

---

## 📑 Índice

1. [Cómo funciona (leer antes)](#1-cómo-funciona-leer-antes)
2. [Requisitos](#2-requisitos)
3. [Encender el servidor en la computadora](#3-encender-el-servidor-en-la-computadora)
4. [Probar la app en la computadora](#4-probar-la-app-en-la-computadora)
5. [Instalar en Android](#5-instalar-en-android)
6. [Instalar en iPhone / iPad](#6-instalar-en-iphone--ipad)
7. [Usarla desde el teléfono por Wi-Fi (HTTP)](#7-usarla-desde-el-teléfono-por-wi-fi-http)
8. [Instalación completa con HTTPS](#8-instalación-completa-con-https)
9. [Verificar que quedó instalada](#9-verificar-que-quedó-instalada)
10. [Actualizar la app](#10-actualizar-la-app)
11. [Desinstalar](#11-desinstalar)
12. [Problemas frecuentes](#12-problemas-frecuentes)
13. [Checklist final](#13-checklist-final)
14. [Seguridad y uso diario](#14-seguridad-y-uso-diario)

---

## 1. Cómo funciona (leer antes)

Piso Firme móvil es una **PWA** (Progressive Web App): una página web que el
teléfono puede instalar como si fuera una app.

```
Teléfono  ──HTTPS/HTTP──►  PHP (api.php)  ──►  PostgreSQL (zapateria_db)
   │                            ▲
   └── index.html + CSS + JS ───┘        (misma base que la versión web)
```

Consecuencias importantes:

- **La computadora debe estar encendida** y con el servidor PHP corriendo
  mientras uses la app (si eliges la opción local).
- La app móvil y la web **comparten datos**: si registras una salida en el
  teléfono, se refleja al instante en la web.
- Para una **instalación completa** el navegador exige **HTTPS** o
  **localhost**. Por HTTP en la red local normalmente solo se puede crear un
  **acceso directo**.
- El **Service Worker** guarda la interfaz para abrir rápido, pero **no** los
  datos: sin conexión al servidor no se puede consultar ni modificar inventario.

---

## 2. Requisitos

### En la computadora

| Requisito | Cómo comprobarlo |
|-----------|------------------|
| PHP 8.1 o superior | `php -v` |
| Extensión `pdo_pgsql` | `php -m \| findstr pdo_pgsql` |
| PostgreSQL encendido | `Get-Service *postgres*` |
| Proyecto completo | Carpetas `web app/` y `mobile app/` |
| `web app/config.php` | Con las credenciales correctas de PostgreSQL |

Comandos útiles en PowerShell (Windows):

```powershell
C:\xampp\php\php.exe -v
C:\xampp\php\php.exe -m | findstr pdo_pgsql
Get-Service *postgres*
```

Si `pdo_pgsql` no aparece, abre `C:\xampp\php\php.ini`, descomenta
`extension=pdo_pgsql` y reinicia PHP.

### En el teléfono

- Android con **Chrome** actualizado, o iPhone/iPad con **Safari**.
- Conexión Wi-Fi a la **misma red** que la computadora (si usas la opción local).
- Para HTTPS: un túnel o un hosting con certificado válido.

---

## 3. Encender el servidor en la computadora

### 3.1 Opción rápida: `iniciar-movil.bat`

En la **raíz del proyecto** hay un archivo llamado `iniciar-movil.bat`.
Haz doble clic y elige una opción cuando la ventana lo pregunte:

- **S** → servidor solo para esta computadora (`127.0.0.1`) y abre el navegador
  automáticamente.
- **L** → servidor para la red Wi-Fi (`0.0.0.0`, puerto `8080`). Muestra las
  direcciones IPv4 de tu equipo para que las abras en el teléfono.

> Déjalo abierto mientras uses la app. Para detenerlo, presiona **Ctrl+C** en la
> ventana negra.

### 3.2 Opción manual

Abre PowerShell y ejecuta:

```powershell
cd "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
C:\xampp\php\php.exe -S 127.0.0.1:8080 -t "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
```

> **Importante:** el servidor debe iniciarse desde la **raíz del proyecto**, no
> desde `mobile app/`. La API necesita leer `../web app/config.php`.

### 3.3 Si usas XAMPP/Apache

1. Copia el proyecto completo dentro de `C:\xampp\htdocs\`.
2. Enciende **Apache** y **PostgreSQL** desde el panel de XAMPP.
3. Abre:
   `http://localhost/mobile%20app/`

### 3.4 Comprobar que responde

Abre en el navegador de la computadora:

```
http://127.0.0.1:8080/mobile%20app/api.php?ruta=sesion
```

Debes ver un JSON parecido a:

```json
{"ok":true,"autenticado":false,"usuario":null,"csrf":"…","tienda":"Piso Firme"}
```

- Si ves el JSON → PHP y PostgreSQL están bien.
- Si ves un error de conexión → revisa PostgreSQL y `web app/config.php`.
- Si ves error 404 → el servidor no se inició desde la raíz del proyecto.

> ⚠️ **No uses `web app/iniciar.bat`** para la app móvil: ese lanzador sirve
> únicamente la carpeta `web app/`. Para móvil usa `iniciar-movil.bat` o el
> comando manual desde la raíz.

---

## 4. Probar la app en la computadora

Antes de pasarla al teléfono, verifica que todo funcione:

1. Abre `http://127.0.0.1:8080/mobile%20app/`.
2. Inicia sesión con una cuenta de prueba:

   | Rol | Correo | Contraseña |
   |-----|--------|------------|
   | Administrador | `admin@zapateria.com` | `admin123` |
   | Vendedor | `vendedor@zapateria.com` | `vendedor123` |

3. Revisa el **Panel**, entra a **Productos**, abre una ficha y registra una
   entrada y una salida de prueba.
4. Comprueba que el cambio aparezca también en la versión web.

### Instalarla en Chrome/Edge de escritorio (opcional)

En la barra de direcciones aparece un ícono de **instalar** (una pantalla con
flecha) o puedes usar el menú **⋮ → Instalar aplicación**. Sirve para comprobar
que el manifest y el Service Worker están bien antes de probar en el teléfono.

---

## 5. Instalar en Android

### 5.1 Preparar la URL

Elige una de estas dos rutas:

| Situación | URL que debes abrir en el teléfono |
|-----------|------------------------------------|
| Red local (HTTP, acceso directo) | `http://TU-IP:8080/mobile%20app/` |
| HTTPS (instalación completa) | `https://TU-DOMINIO-O-TUNEL/mobile%20app/` |

- Para la red local, sigue primero la sección
  [7. Usarla desde el teléfono por Wi-Fi](#7-usarla-desde-el-teléfono-por-wi-fi-http).
- Para HTTPS, sigue la sección
  [8. Instalación completa con HTTPS](#8-instalación-completa-con-https).

### 5.2 Instalar con la opción del navegador

1. Abre la URL en **Chrome**.
2. Inicia sesión y navega un momento (Chrome suele pedir “interacción” antes de
   ofrecer la instalación).
3. Toca el menú **⋮** (tres puntos, arriba a la derecha).
4. Busca y toca:
   - **Instalar aplicación**, o
   - **Añadir a pantalla de inicio**.
5. Confirma con **Instalar** / **Añadir**.
6. El ícono de Piso Firme aparecerá en la pantalla de inicio y en el cajón de
   aplicaciones.

> En algunos teléfonos, Chrome muestra un aviso flotante
> **“Instalar Piso Firme”**. También puedes tocarlo directamente.

### 5.3 Si solo aparece “Añadir a pantalla de inicio”

Es lo esperado cuando la URL es `http://` en red local. Se crea un **acceso
directo**: abre la app dentro de Chrome, con barra de direcciones.

Para obtener la instalación completa (pantalla completa, ícono propio, sin
barra del navegador) necesitas **HTTPS** o **localhost**. Usa la sección 8.

### 5.4 Si no aparece ninguna opción

Revisa en este orden:

1. Que la URL empiece con `https://` (no `http://`).
2. Que **no** estés en modo incógnito.
3. Que Chrome esté actualizado.
4. Abre la página dos veces y navega un poco.
5. Verifica que el candado de seguridad aparezca (certificado válido).
6. Como último recurso, usa **⋮ → Añadir a pantalla de inicio**.

---

## 6. Instalar en iPhone / iPad

> En iPhone, la instalación de PWA **solo funciona desde Safari**. Chrome en
> iOS no puede instalarla como app.

1. Abre la URL en **Safari**:
   - `https://TU-DOMINIO/mobile%20app/` (recomendado), o
   - `http://TU-IP:8080/mobile%20app/` (acceso directo).
2. Inicia sesión.
3. Toca el botón **Compartir** (cuadrado con una flecha hacia arriba), en la
   barra inferior.
4. Desliza las opciones y toca **Añadir a pantalla de inicio**.
5. Escribe el nombre **Piso Firme** y toca **Añadir**.
6. El ícono aparecerá en la pantalla de inicio.

> En iOS, la app instalada abre en pantalla completa y respeta el área segura
> (muesca y barra inferior). No verás la barra de Safari.

### Si no aparece “Añadir a pantalla de inicio”

- Asegúrate de estar en **Safari**, no en Chrome ni en una vista previa.
- Sal del modo privado.
- Desliza hacia abajo en la hoja de compartir; la opción puede estar oculta.
- Actualiza iOS si es una versión muy antigua.

---

## 7. Usarla desde el teléfono por Wi-Fi (HTTP)

Esta opción sirve para **probar rápido** sin configurar HTTPS. El teléfono y la
computadora deben estar en la **misma red Wi-Fi**.

### 7.1 Iniciar el servidor para la red local

```powershell
cd "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
C:\xampp\php\php.exe -S 0.0.0.0:8080 -t "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
```

`0.0.0.0` hace que PHP escuche en todas las interfaces de red, no solo en
`127.0.0.1`.

### 7.2 Averiguar la IP de la computadora

```powershell
ipconfig
```

Busca la sección de tu Wi-Fi y anota la **IPv4**, por ejemplo `192.168.1.50`.

### 7.3 Permitir el puerto en el Firewall de Windows

La primera vez, Windows puede preguntar si permites PHP. Acepta para **redes
privadas**.

Si no aparece el aviso, abre PowerShell **como administrador** y ejecuta:

```powershell
New-NetFirewallRule -DisplayName "Piso Firme 8080" -Direction Inbound -Protocol TCP -LocalPort 8080 -Action Allow
```

Para eliminar la regla después:

```powershell
Remove-NetFirewallRule -DisplayName "Piso Firme 8080"
```

### 7.4 Abrir en el teléfono

1. Conecta el teléfono a la **misma Wi-Fi** (evita redes de invitados).
2. Abre en Chrome o Safari:

   ```
   http://192.168.1.50:8080/mobile%20app/
   ```

   (cambia `192.168.1.50` por tu IP real).

3. Inicia sesión.
4. Agrega el acceso directo con **Añadir a pantalla de inicio**.

### 7.5 Limitaciones de esta opción

- No hay instalación completa: se abre dentro del navegador.
- El Service Worker puede no activarse por no ser un contexto seguro.
- Si la computadora cambia de IP o se suspende, la app deja de cargar.
- La red Wi-Fi debe permitir la comunicación entre dispositivos (algunas redes
  de invitados la bloquean).

---

## 8. Instalación completa con HTTPS

Para que Chrome ofrezca **Instalar aplicación** y la app se abra sin barra del
navegador, la URL debe ser `https://` con certificado válido. Tienes tres
caminos.

### 8.1 Opción A: túnel Cloudflare (rápida, para probar)

Cloudflare crea una URL HTTPS temporal que apunta a tu servidor local.

1. Instala `cloudflared` (solo la primera vez):

   ```powershell
   winget install --id Cloudflare.cloudflared
   ```

   Si `winget` no está disponible, descárgalo desde la página oficial de
   Cloudflare.

2. Enciende primero el servidor de Piso Firme:

   ```powershell
   cd "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
   C:\xampp\php\php.exe -S 127.0.0.1:8080 -t "C:\Users\villa\OneDrive\Documents\Proyecto predeterminado"
   ```

3. En **otra** ventana de PowerShell, abre el túnel:

   ```powershell
   cloudflared tunnel --url http://127.0.0.1:8080
   ```

4. Copia la URL que aparece, parecida a:

   ```
   https://algo-aleatorio.trycloudflare.com
   ```

5. En el teléfono abre:

   ```
   https://algo-aleatorio.trycloudflare.com/mobile%20app/
   ```

6. Instala con el menú de Chrome (sección 5) o Safari (sección 6).

**Ventajas:** HTTPS real en minutos, sin abrir puertos.  
**Desventajas:** la URL cambia cada vez que reinicias el túnel y solo funciona
mientras la computadora y el túnel estén encendidos.

> Mantén las **dos** ventanas abiertas: la de PHP y la de `cloudflared`.

### 8.2 Opción B: túnel ngrok

1. Crea una cuenta gratuita en [ngrok.com](https://ngrok.com/).
2. Instala ngrok:

   ```powershell
   winget install --id Ngrok.Ngrok
   ```

3. Guarda tu token (lo copias desde el panel de ngrok):

   ```powershell
   ngrok config add-authtoken TU_TOKEN
   ```

4. Con el servidor PHP encendido, ejecuta:

   ```powershell
   ngrok http 8080
   ```

5. Copia la URL `https://…ngrok-free.app` y abre en el teléfono:

   ```
   https://TU-URL.ngrok-free.app/mobile%20app/
   ```

> La primera vez ngrok muestra una página de advertencia; toca **Visit Site** y
> continúa. La URL gratuita también cambia al reiniciar.

### 8.3 Opción C: hosting con HTTPS (producción)

Para que la app esté disponible sin depender de tu computadora:

1. Contrata un hosting con **PHP 8.1+**, **PostgreSQL** y **HTTPS**.
   - No sirve un hosting que solo ofrezca MySQL: este proyecto usa PostgreSQL.
2. Sube el proyecto **completo** manteniendo la estructura:

   ```
   public_html/
   ├── web app/
   │   ├── config.php
   │   └── …
   └── mobile app/
       ├── api.php
       └── …
   ```

   Las carpetas deben quedar **hermanas**, porque `mobile app/api.php` lee
   `../web app/config.php`.
3. Configura `web app/config.php` con los datos de la base de datos del hosting:
   host, puerto, nombre, usuario y contraseña.
4. Importa `web app/schema.sql` en la base de datos remota (incluye los datos de
   ejemplo).
5. Verifica que el dominio tenga **HTTPS** activo.
6. Abre:

   ```
   https://TU-DOMINIO/mobile%20app/
   ```

7. Instala la app en el teléfono.

> Si subes el proyecto a una subcarpeta, la URL será
> `https://TU-DOMINIO/piso-firme/mobile%20app/` y seguirá funcionando mientras
> `web app/` y `mobile app/` estén juntas.

### 8.4 ¿Cuál elegir?

| Necesidad | Opción recomendada |
|-----------|--------------------|
| Probar hoy en mi teléfono | Túnel Cloudflare |
| Compartir unos días con otra persona | Túnel Cloudflare o ngrok |
| Uso diario en la zapatería | Hosting con HTTPS |
| No depender de mi computadora | Hosting con HTTPS |

---

## 9. Verificar que quedó instalada

Marca estas casillas:

- [ ] El ícono de **Piso Firme** aparece en la pantalla de inicio.
- [ ] Al abrirla **no se ve la barra de direcciones** del navegador.
- [ ] En Android aparece en el **cajón de aplicaciones** (no solo como acceso
      directo).
- [ ] En Android, mantener presionado el ícono muestra **Información de la
      app** (señal de que es una PWA instalada, no un acceso de Chrome).
- [ ] En iPhone abre a pantalla completa y respeta la muesca.
- [ ] El panel muestra los mismos 25 productos, 8 categorías, 3 proveedores y
      los movimientos de la base de datos.
- [ ] Al registrar una entrada, el cambio se ve en la versión web.

### Comprobar el modo instalado desde la app

Si tienes dudas, abre la app instalada, entra a **Más** y revisa la sección
**Aplicación**:

- Si dice **“App instalada”**, se abrió en modo independiente.
- Si dice **“Instalar en el teléfono”**, todavía se está usando desde el
  navegador.

---

## 10. Actualizar la app

Cuando cambies el código (CSS, JS, PHP):

1. En el servidor, actualiza los archivos.
2. Si cambiaste CSS o JS, sube la versión de caché en `mobile app/sw.js`:

   ```js
   const CACHE = 'piso-firme-v2';   // antes v1
   ```

3. En el teléfono:
   - Cierra la app instalada por completo.
   - Vuelve a abrirla **dos veces** (la primera descarga la actualización, la
     segunda la aplica).
4. Si no ves el cambio:
   - En Chrome: **Configuración del sitio → Borrar datos**.
   - O desinstala y vuelve a instalar la app (no se pierden datos del
     inventario, solo la caché del teléfono).

> Los cambios de **PHP** (por ejemplo `api.php`) se aplican al instante; no
> dependen de la caché del teléfono.

---

## 11. Desinstalar

### Android

1. Mantén presionado el ícono de **Piso Firme**.
2. Toca **Desinstalar** o arrástralo a **Desinstalar**.
3. Confirma.

### iPhone / iPad

1. Mantén presionado el ícono.
2. Toca **Eliminar app** → **Eliminar de la pantalla de inicio**.
3. Confirma.

### Computadora (Chrome/Edge)

- Abre la app instalada, menú **⋮ → Desinstalar Piso Firme**.

> Desinstalar la app **no borra** productos, movimientos ni usuarios. La
> información vive en PostgreSQL.

---

## 12. Problemas frecuentes

| Síntoma | Causa probable | Solución |
|---------|----------------|----------|
| `ERR_CONNECTION_REFUSED` en el teléfono | Servidor apagado o IP/puerto incorrecto | Enciende PHP y revisa la IP con `ipconfig` |
| La app carga en la PC pero no en el teléfono | Firewall o redes distintas | Permite el puerto 8080 y usa la misma Wi-Fi |
| “No se pudo conectar con el servidor” | PostgreSQL apagado o `config.php` incorrecto | Enciende PostgreSQL y prueba `api.php?ruta=sesion` |
| “El servidor devolvió una respuesta no válida” | Abriste la carpeta como archivo o desde otra raíz | Usa `http://127.0.0.1:8080/mobile%20app/` |
| No aparece **Instalar aplicación** | La URL es HTTP o el certificado no es válido | Usa HTTPS/localhost (sección 8) |
| Solo aparece **Añadir a pantalla de inicio** | Es HTTP en red local | Es normal; usa HTTPS para instalación completa |
| El ícono se ve genérico | Caché del navegador | Borra datos del sitio y reinstala |
| La app sigue con el diseño viejo | Service Worker con caché anterior | Sube `CACHE` en `sw.js` y abre dos veces |
| El túnel dejó de funcionar | Se cerró la ventana de Cloudflare/ngrok | Vuelve a ejecutarlo y usa la nueva URL |
| El puerto 8080 está ocupado | Otro PHP/Apache está corriendo | Ciérralo o usa `8081` y actualiza la URL |
| Error de contraseña | Cuenta o base distinta | Usa las cuentas de prueba o revisa `usuarios` |
| No puedo eliminar un producto | Tiene movimientos registrados | Desactívalo en lugar de eliminarlo |
| La app no actualiza datos | Sin conexión o servidor dormido | Revisa el aviso “Sin conexión” y despierta el servidor |
| El teléfono no ve la computadora | Red de invitados o aislamiento de AP | Usa la red principal o desactiva el aislamiento |
| La sesión se pierde al cambiar de URL | Cookies de otro dominio/IP | Usa siempre la misma URL (idealmente HTTPS) |

### Comandos útiles de diagnóstico

```powershell
# ¿Quién usa el puerto 8080?
netstat -ano | findstr :8080

# ¿PHP responde?
curl.exe -s "http://127.0.0.1:8080/mobile%20app/api.php?ruta=sesion"

# ¿PostgreSQL está encendido?
Get-Service *postgres*

# ¿El teléfono llega a la PC? (desde el teléfono en el navegador)
http://TU-IP:8080/mobile%20app/api.php?ruta=sesion
```

---

## 13. Checklist final

Antes de considerar la instalación terminada:

- [ ] PostgreSQL encendido y `api.php?ruta=sesion` devuelve JSON.
- [ ] `iniciar-movil.bat` (o el comando manual) corre desde la **raíz**.
- [ ] La app abre y permite iniciar sesión.
- [ ] Puedo ver productos, movimientos, categorías y proveedores.
- [ ] Una entrada de prueba cambia el stock en la web y en el móvil.
- [ ] La URL del teléfono es **HTTPS** (para instalación completa).
- [ ] La app quedó instalada y abre **sin barra de direcciones**.
- [ ] Cambié las contraseñas de demostración (ver siguiente sección).

---

## 14. Seguridad y uso diario

### Cambiar las contraseñas de prueba

No dejes `admin123` / `vendedor123` en un sistema real. Genera un hash nuevo:

```powershell
C:\xampp\php\php.exe -r "echo password_hash('MiClaveSegura2026', PASSWORD_DEFAULT), PHP_EOL;"
```

Copia el resultado y actualízalo en PostgreSQL:

```powershell
$env:PGPASSWORD='gabriela'
& "C:\Program Files\PostgreSQL\18\bin\psql.exe" -U gabriela -h 127.0.0.1 -d zapateria_db -c "UPDATE usuarios SET password_hash = 'PEGA_AQUI_EL_HASH' WHERE email = 'admin@zapateria.com';"
```

Repite para el vendedor si lo usas.

### Recomendaciones

- Usa **HTTPS** siempre que la app salga de tu computadora.
- No publiques el puerto 8080 directamente a Internet sin HTTPS ni contraseñas
  fuertes.
- Mantén `web app/config.php` fuera de Git (ya está en `.gitignore`).
- Haz respaldos de la base de datos:

  ```powershell
  $env:PGPASSWORD='gabriela'
  & "C:\Program Files\PostgreSQL\18\bin\pg_dump.exe" -U gabriela -h 127.0.0.1 -d zapateria_db -f "C:\respaldo-piso-firme.sql"
  ```

- Si usas la computadora como servidor, evita que se suspenda mientras la
  zapatería está abierta.
- Cierra la sesión en teléfonos compartidos desde **Más → Cerrar sesión**.

---

¿Todo listo? Abre **Piso Firme** desde el ícono de tu teléfono y comienza a
registrar entradas y salidas. 🎉
