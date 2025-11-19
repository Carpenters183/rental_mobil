@echo off
REM Pastikan berada di folder project
cd /d "%~dp0"

REM Buka VS Code di folder sekarang
start "" code .

REM Jalankan Laravel server di CMD baru
start "" cmd /k "php artisan serve"

exit
