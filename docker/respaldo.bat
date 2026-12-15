@echo off
rem ============================================================
rem  Respaldo del Sistema de Inventario (Docker)
rem  Guarda la base de datos y los archivos subidos (PDF e imagenes)
rem  Uso: docker\respaldo.bat   (o programarlo en el Programador de tareas)
rem ============================================================
setlocal
cd /d "%~dp0.."

if "%RESPALDO_DIR%"=="" set RESPALDO_DIR=C:\respaldos
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmm"') do set FECHA=%%i
set DEST=%RESPALDO_DIR%\%FECHA%
mkdir "%DEST%"

docker compose exec -T db sh -c "mysqldump -uroot -p$MYSQL_ROOT_PASSWORD --single-transaction inventario" > "%DEST%\inventario.sql"
if errorlevel 1 (
  echo ERROR: no se pudo respaldar la base de datos
  exit /b 1
)

docker cp inventario_app:/var/www/html/storage/app/public "%DEST%\archivos"
if errorlevel 1 (
  echo ERROR: no se pudieron copiar los archivos subidos
  exit /b 1
)

rem Borra respaldos con mas de 30 dias
forfiles /p "%RESPALDO_DIR%" /d -30 /c "cmd /c if @isdir==TRUE rmdir /s /q @path" >nul 2>&1

echo Respaldo creado en %DEST%
endlocal
