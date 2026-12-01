@echo off
cd /d "%~dp0"
echo Starting E-Insurance on http://127.0.0.1:8000 ...
echo Make sure MySQL is running in XAMPP Control Panel!
start "" "http://127.0.0.1:8000"
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t E-Insurance\Script E-Insurance\Script\router.php
pause
