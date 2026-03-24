@echo off
"C:\xampp\mysql\bin\mysql.exe" -u root --port=3307 -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root'; FLUSH PRIVILEGES;" 2>reset_log.txt
if %ERRORLEVEL% EQU 0 (
    echo SUCCESS_EMPTY
) else (
    "C:\xampp\mysql\bin\mysql.exe" -u root -proot --port=3307 -e "SELECT 1" 2>>reset_log.txt
    if %ERRORLEVEL% EQU 0 (
        echo SUCCESS_ALREADY_ROOT
    ) else (
        echo FAILED
    )
)
