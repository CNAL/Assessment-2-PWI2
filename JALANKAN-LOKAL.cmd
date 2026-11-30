@echo off
setlocal
cd /d "%~dp0"
if not exist "vendor\autoload.php" (
    echo Jalankan composer install terlebih dahulu.
    pause
    exit /b 1
)
if not exist "C:\xampp\php\php.exe" (
    echo PHP tidak ditemukan di C:\xampp\php\php.exe.
    echo Jalankan melalui terminal: php artisan serve
    pause
    exit /b 1
)
echo Produk: http://127.0.0.1:8000/product
echo Kategori: http://127.0.0.1:8000/category
echo Biarkan jendela terbuka. Tekan Ctrl+C untuk berhenti.
"C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000
if errorlevel 1 pause
endlocal
