#!/bin/zsh
# Skrip Menjalankan PW-PAYROLL (CodeIgniter 4 + MAMP MySQL) secara Lokal

PHP_BIN="/Applications/MAMP/bin/php/php8.3.30/bin/php"
MYSQL_ADMIN="/Applications/MAMP/Library/bin/mysql80/bin/mysqladmin"
MYSQL_SOCK="/Applications/MAMP/tmp/mysql/mysql.sock"

if [ ! -S "$MYSQL_SOCK" ]; then
  echo "Menyalakan MySQL Server (MAMP)..."
  /Applications/MAMP/bin/startMysql.sh
  sleep 2
fi

echo "Menjalankan PW-PAYROLL CodeIgniter 4 di http://localhost:8080 ..."
exec "$PHP_BIN" spark serve --host 0.0.0.0 --port 8080

