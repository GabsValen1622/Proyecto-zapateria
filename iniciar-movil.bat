@echo off
chcp 65001 >nul
setlocal enabledelayedexpansion
cd /d "%~dp0"

set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" set "PHP=php"
set "PUERTO=8080"
set "URL=http://127.0.0.1:8080/mobile%%20app/"

echo.
echo  ============================================
echo   Piso Firme - App movil (PWA)
echo  ============================================
echo.
echo   Abre en el navegador de esta PC:
echo     %URL%
echo.
echo   Admin:    admin@zapateria.com / admin123
echo   Vendedor: vendedor@zapateria.com / vendedor123
echo.
echo   Presiona Ctrl+C para detener el servidor.
echo.

choice /c SL /n /m "  Servidor solo en esta PC [S] o tambien para el telefono por Wi-Fi [L]? "
if errorlevel 2 goto red
if errorlevel 1 goto local

:local
start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 2; Start-Process '%URL%'"
"%PHP%" -S 127.0.0.1:%PUERTO% -t "%~dp0"
goto fin

:red
echo.
echo   Direcciones para abrir desde el telefono (misma Wi-Fi).
echo   Usa la que corresponda a tu red Wi-Fi, no la de adaptadores virtuales:
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    set "IP=%%a"
    set "IP=!IP: =!"
    echo     http://!IP!:%PUERTO%/mobile%%20app/
)
echo.
echo   Si Windows pregunta por el Firewall, permite PHP en redes privadas.
echo.
"%PHP%" -S 0.0.0.0:%PUERTO% -t "%~dp0"
goto fin

:fin
endlocal
