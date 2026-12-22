@echo off
setlocal
cd /d "%~dp0" || exit /b 1
set "CLIENT="
if exist "%ProgramFiles%\MySQL\MySQL Server 8.4\bin\mysql.exe" set "CLIENT=%ProgramFiles%\MySQL\MySQL Server 8.4\bin\mysql.exe"
if not defined CLIENT for %%X in (mysql.exe) do set "CLIENT=%%~$PATH:X"
if not defined CLIENT (
    echo Khong tim thay mysql.exe. Dung MySQL Workbench de chay CAI_DAT_MYSQL.sql.
    pause
    exit /b 1
)
if not exist CAI_DAT_MYSQL.sql (
    echo Hay chay tu goi demo da giai nen hoac doc database\README.md.
    pause
    exit /b 1
)
echo Chi cai lan dau tren may moi. MySQL Server 127.0.0.1 cong 3306.
echo Nhap mat khau root cua MySQL tai dong Enter password. Mat khau khong hien tren man hinh.
"%CLIENT%" --no-defaults --protocol=TCP --host=127.0.0.1 --port=3306 --default-character-set=utf8mb4 -u root -p < CAI_DAT_MYSQL.sql
if errorlevel 1 (
    echo Neu database vali_store_ct271 da ton tai, khong nap lai du lieu. Thu chay demo.cmd.
    echo Neu chua co database, kiem tra dich vu MySQL, cong va tai khoan root.
    pause
    exit /b 1
)
echo Cai dat thanh cong. Hay chay demo.cmd de mo cua hang.
pause
