# 📤 Cómo publicar este proyecto en GitHub

El proyecto **ya está inicializado como repositorio Git** en esta carpeta con un
primer commit (`main`). Solo falta subirlo a GitHub cuando tengas acceso a tu
cuenta.

> ⚠️ `config.php` **no** se sube al repositorio porque contiene tu contraseña de
> PostgreSQL. Al clonar el proyecto en otra máquina, copia
> `config.example.php` como `config.php` y coloca tus credenciales.

---

## Opción A · GitHub Desktop (la más sencilla)

1. Descarga e instala **GitHub Desktop**: https://desktop.github.com
2. Inicia sesión con tu cuenta de GitHub.
3. En el menú: **File → Add local repository…**
4. Selecciona esta carpeta:
   `C:\Users\villa\OneDrive\Documents\Proyecto predeterminado`
5. Pulsa **Publish repository**.
6. Escribe el nombre `piso-firme-inventario` y elige:
   - ✅ **Keep this code private** si quieres el repositorio privado.
   - ❌ Desmárcalo si lo quieres público.
7. Pulsa **Publish repository**.

Listo: el código, el logo y el README quedarán en tu GitHub.

---

## Opción B · Línea de comandos

1. Crea un repositorio **vacío** en https://github.com/new
   - Nombre: `piso-firme-inventario`
   - **No** marques “Add a README file” (ya existe uno local).
2. Abre una terminal en esta carpeta y ejecuta:

```bash
git remote add origin https://github.com/TU-USUARIO/piso-firme-inventario.git
git push -u origin main
```

Git te pedirá iniciar sesión en GitHub la primera vez.

---

## Opción C · Subir archivos desde la web (sin instalar nada)

1. Crea el repositorio vacío en https://github.com/new
2. En la página del repositorio pulsa **uploading an existing file**.
3. Arrastra **todos los archivos y carpetas del proyecto**, excepto:
   - `config.php` (contiene credenciales)
   - la carpeta `.git`
4. Escribe un mensaje de commit y pulsa **Commit changes**.

> La opción web no conserva el historial de Git, pero el proyecto funcionará igual.

---

## Si el autor del commit no te pertenece

El commit inicial se creó con un autor genérico. Después de configurar tu cuenta
puedes corregirlo:

```bash
git config user.name "Tu Nombre"
git config user.email "tu-correo@ejemplo.com"
git commit --amend --reset-author --no-edit
```

---

## Cambiar entre repositorio público y privado

En GitHub entra a **Settings → General → Danger Zone → Change repository
visibility** y elige la visibilidad que prefieras.
