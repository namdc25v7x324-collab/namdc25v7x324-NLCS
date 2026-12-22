@echo off
setlocal
cd /d "%~dp0" || exit /b 1
php -r "exit(PHP_VERSION_ID >= 80300 && extension_loaded('gd') && function_exists('imagewebp') && extension_loaded('fileinfo') && extension_loaded('openssl') && extension_loaded('pdo_mysql') && extension_loaded('mbstring') ? 0 : 1);" || goto :needphp
if not exist vendor\autoload.php (
    call composer install --no-dev --no-interaction --prefer-dist || goto :fail
)
if not exist ".env" copy ".env.example" ".env" >nul
if not exist ".env" goto :fail
findstr /R /C:"^APP_KEY=." ".env" >nul
if errorlevel 1 (
    php artisan key:generate --no-interaction || goto :fail
)
php artisan shop:check || goto :fail
php artisan shop:verify || goto :fail
echo ValiStore - http://127.0.0.1:8000
cd public || exit /b 1
php -d memory_limit=384M -d upload_max_filesize=5M -d post_max_size=8M -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
exit /b %errorlevel%
:needphp
echo Can PHP 8.3 tro len, GD WebP, fileinfo, openssl, mbstring va PDO MySQL.
pause
exit /b 1
:fail
echo Kiem tra MySQL Server, .env va README.md. Chi nap CAI_DAT_MYSQL.sql mot lan tren may moi.
pause
exit /b 1
