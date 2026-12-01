<?php
DEFINE('DBHost', getenv('DB_HOST') !== false && getenv('DB_HOST') !== '' ? getenv('DB_HOST') : '127.0.0.1');
DEFINE('DBPort', getenv('DB_PORT') !== false && getenv('DB_PORT') !== '' ? getenv('DB_PORT') : '3306');
DEFINE('DBUser', getenv('DB_USER') !== false && getenv('DB_USER') !== '' ? getenv('DB_USER') : 'root');
DEFINE('DBPass', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
DEFINE('DBName', getenv('DB_NAME') !== false && getenv('DB_NAME') !== '' ? getenv('DB_NAME') : 'E-Insurance');
DEFINE('DBCharset', 'utf8mb4');
DEFINE('DBCollation', 'utf8_general_ci');
DEFINE('DBPrefix', '');
?>
