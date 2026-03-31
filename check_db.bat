@echo off
chcp 65001 >nul
D:\phpstudy_pro\Extensions\MySQL8.0.12\bin\mysql.exe -uroot -p"Xinyue@2026!db" root -e "SELECT conf_id, conf_key, conf_value FROM qf_conf" > D:\phpstudy_pro\WWW\db_output.txt
echo Done
