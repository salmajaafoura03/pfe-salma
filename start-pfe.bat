@echo off
echo Starting PFE App...

:: Set PHP path
set PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;%PATH%

:: Start Laravel Backend
start cmd /k "cd C:\pfe-backend && php artisan serve"

:: Start Vue.js Frontend
start cmd /k "cd C:\pfe-frontend && npm run dev"

:: Open browser
timeout /t 3
start http://localhost:5173

echo Done!