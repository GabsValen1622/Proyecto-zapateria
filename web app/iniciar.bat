@echo off
chcp 65001 >nul
cd /d "%~dp0"

set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" set "PHP=php"

echo.
echo  ============================================
echo   Piso Firme - Calzado e inventario
echo  ============================================
echo.
echo   Abre en tu navegador:  http://127.0.0.1:8080
echo.
echo   Admin:    admin@zapateria.com / admin123
echo   Vendedor: vendedor@zapateria.com / vendedor123
echo.
echo   Presiona Ctrl+C para detener el servidor.
echo.

start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 2; Start-Process 'http://127.0.0.1:8080'"
"%PHP%" -S 127.0.0.1:8080 -t "%~dp0"
