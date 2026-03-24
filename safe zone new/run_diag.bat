@echo off
php list_dbs.php > db_list.txt 2>&1
php repro_db.php > repro_out.txt 2>&1
echo DONE
