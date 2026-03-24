@echo off
echo ========================================
echo XAMPP MySQL Password Reset Helper
echo ========================================
echo.

echo Step 1: Stopping MySQL if running...
cd C:\xampp
.\mysql\bin\mysqladmin.exe -u root shutdown 2>nul
timeout /t 2 >nul

echo Step 2: Starting MySQL in safe mode (skip grant tables)...
start "MySQL Safe Mode" .\mysql\bin\mysqld.exe --skip-grant-tables --console

echo Waiting for MySQL to start...
timeout /t 5 >nul

echo Step 3: Resetting root password to empty...
.\mysql\bin\mysql.exe -u root -e "FLUSH PRIVILEGES; ALTER USER 'root'@'localhost' IDENTIFIED BY '';" 2>nul

if %ERRORLEVEL% EQU 0 (
    echo SUCCESS! Root password has been reset to empty.
) else (
    echo Trying alternative method...
    .\mysql\bin\mysql.exe -u root -e "USE mysql; UPDATE user SET Password=PASSWORD('') WHERE User='root'; FLUSH PRIVILEGES;" 2>nul
)

echo Step 4: Stopping safe mode MySQL...
.\mysql\bin\mysqladmin.exe -u root shutdown 2>nul
timeout /t 2 >nul

echo.
echo ========================================
echo Done! Now start MySQL normally from XAMPP Control Panel.
echo ========================================
pause
