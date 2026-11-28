@echo off
title Shiv Shakti HP Gas ERP - Local Server
cls
echo ========================================================
echo   SHIV SHAKTI HP GAS ERP - HIGH PERFORMANCE LOCAL SERVER
echo ========================================================
echo.

:: Enable 8 Concurrent Worker Processes (Prevents Server Hangs on Localhost)
set PHP_CLI_SERVER_WORKERS=8

echo [*] Multi-Worker Concurrency : 8 Workers (Parallel Processing)
echo [*] Database IP Resolution   : 127.0.0.1 (Fast IPv4, Zero DNS Delay)
echo [*] Local Address            : http://127.0.0.1:8000
echo [*] Network Address          : http://0.0.0.0:8000
echo.
echo Server is running! Press Ctrl+C in this window to stop.
echo ========================================================
echo.

php -S 0.0.0.0:8000 router.php
pause
