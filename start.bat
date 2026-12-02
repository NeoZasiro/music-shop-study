@echo off
chcp 65001 >nul
setlocal

set PG_BIN=C:\Tools\pgsql17\pgsql\bin
set PG_DATA=C:\Tools\pgsql17\data
set PHP=C:\Tools\php83\php.exe
set SITE=%~dp0www

echo ============================================
echo   Мой учебный магазин (порт 8001)
echo ============================================

"%PG_BIN%\pg_ctl.exe" -D "%PG_DATA%" status >nul 2>&1
if errorlevel 1 (
    echo [1/3] Запускаю PostgreSQL...
    "%PG_BIN%\pg_ctl.exe" -D "%PG_DATA%" -l "C:\Tools\pgsql17\pg.log" -w start
) else (
    echo [1/3] PostgreSQL уже запущен.
)

netstat -ano | findstr ":8001 " >nul
if errorlevel 1 (
    echo [2/3] Запускаю PHP-сервер на http://127.0.0.1:8001 ...
    start "music-shop-study PHP" "%PHP%" -S 127.0.0.1:8001 -t "%SITE%"
) else (
    echo [2/3] Порт 8001 уже занят — возможно, сервер уже запущен.
)

timeout /t 2 /nobreak >nul
echo [3/3] Открываю сайт в браузере...
start "" "http://127.0.0.1:8001/"

echo.
echo Готово. Окно PHP-сервера закрывать не нужно.
echo Остановка: stop.bat
pause
