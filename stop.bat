@echo off
chcp 65001 >nul
setlocal

echo Останавливаю PHP-сервер учебного проекта...
taskkill /FI "WINDOWTITLE eq music-shop-study PHP*" /T /F >nul 2>&1

echo Готово. PostgreSQL не останавливаю: он общий с эталонным сайтом.
pause
