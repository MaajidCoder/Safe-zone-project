@echo off
echo Attempting to set root password to 'root' on port 3307...
"C:\xampp\mysql\bin\mysql.exe" -u root --port=3307 -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root'; FLUSH PRIVILEGES;" 2>nul
if %ERRORLEVEL% EQU 0 (
    echo SUCCESS: Password set to 'root'
) else (
    echo FAILED with empty password. Trying to set from 'root' to 'root'...
    "C:\xampp\mysql\bin\mysql.exe" -u root -proot --port=3307 -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root'; FLUSH PRIVILEGES;" 2>nul
    if %ERRORLEVEL% EQU 0 (
        echo SUCCESS: Password was already 'root' or set successfully.
    ) else (
        echo STILL FAILING. Trying to connect without password...
        "C:\xampp\mysql\bin\mysql.exe" -u root --port=3307 -e "SELECT 1" 2>nul
        if %ERRORLEVEL% EQU 0 (
             echo Connection works with NO password. Setting to 'root' now...
             "C:\xampp\mysql\bin\mysql.exe" -u root --port=3307 -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root'; FLUSH PRIVILEGES;"
        ) else (
             echo Critical: Cannot connect to MySQL on port 3307 at all.
        )
    )
)
pause
