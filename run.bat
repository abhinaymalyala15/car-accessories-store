@echo off
cd /d "%~dp0"
set PHP_EXE=C:\Users\USER\scoop\apps\php\current\php.exe
set PHP_INI=%~dp0php-local.ini
echo Starting Laravel server at http://127.0.0.1:8000
echo Close this window to stop the server.
echo.
"%PHP_EXE%" -c "%PHP_INI%" artisan serve
pause
