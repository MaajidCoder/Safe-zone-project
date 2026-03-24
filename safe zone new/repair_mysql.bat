@echo off
echo ========================================
echo MySQL Database Repair Script
echo ========================================
echo.

cd C:\xampp\mysql\bin

echo Step 1: Stopping MySQL...
..\..\..\mysql_stop.bat
timeout /t 3 >nul

echo Step 2: Running mysqlcheck to repair databases...
echo This may take a few minutes...
echo.

start /wait cmd /c "mysqld.exe --skip-grant-tables --skip-networking" 

timeout /t 5 >nul

mysqlcheck.exe -u root --auto-repair --all-databases

echo.
echo Step 3: Cleanup and restart...
taskkill /F /IM mysqld.exe 2>nul
timeout /t 2 >nul

echo.
echo ========================================
echo Repair complete! 
echo Now start MySQL from XAMPP Control Panel
echo ========================================
pause
