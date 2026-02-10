@echo off
echo Configuration de l'authentification Laravel...
echo.

cd C:\xampp\htdocs\Stockage\CloudStorage

echo Creation des dossiers...
if not exist "app\Http\Controllers\Auth" mkdir "app\Http\Controllers\Auth"
if not exist "resources\views\auth" mkdir "resources\views\auth"
if not exist "resources\views\layouts" mkdir "resources\views\layouts"

echo.
echo Effacement du cache...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo Configuration terminee!
echo.
echo Ouvrez maintenant:
echo 1. http://localhost:8000/login
echo 2. http://localhost:8000/register
pause