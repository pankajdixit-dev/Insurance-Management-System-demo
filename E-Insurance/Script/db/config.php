<?php
if (!function_exists('app_env')) {
    function app_env($key, $default = '') {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return $val;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
        return $default;
    }
}

DEFINE('CF_API_TOKEN', app_env('CF_API_TOKEN', ''));
DEFINE('CF_ACCOUNT_ID', app_env('CF_ACCOUNT_ID', ''));
DEFINE('CF_D1_DATABASE_ID', app_env('CF_D1_DATABASE_ID', ''));

DEFINE('DBHost', app_env('DB_HOST', '127.0.0.1'));
DEFINE('DBPort', app_env('DB_PORT', '3306'));
DEFINE('DBUser', app_env('DB_USER', 'root'));
$dbPass = getenv('DB_PASS');
if ($dbPass === false) {
    $dbPass = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : (isset($_SERVER['DB_PASS']) ? $_SERVER['DB_PASS'] : '');
}
DEFINE('DBPass', $dbPass);
DEFINE('DBName', app_env('DB_NAME', 'E-Insurance'));
DEFINE('DBCharset', 'utf8mb4');
DEFINE('DBCollation', 'utf8_general_ci');
DEFINE('DBPrefix', '');

if (!function_exists('get_pdo_options')) {
    function get_pdo_options() {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ];

        $isRemote = (DBHost !== '127.0.0.1' && DBHost !== 'localhost');
        $sslEnv = getenv('DB_SSL');
        $useSsl = ($sslEnv === 'true' || $sslEnv === '1' || ($sslEnv === false && $isRemote));

        if ($useSsl) {
            $caPem = getenv('DB_SSL_CA_PEM');
            if ($caPem !== false && trim($caPem) !== '') {
                $caFile = sys_get_temp_dir() . '/db-ca.pem';
                if (!file_exists($caFile) || md5_file($caFile) !== md5($caPem)) {
                    file_put_contents($caFile, str_replace("\\n", "\n", $caPem));
                }
                $options[PDO::MYSQL_ATTR_SSL_CA] = $caFile;
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            } elseif (file_exists('/etc/ssl/certs/ca-certificates.crt')) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            } else {
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }
        }

        return $options;
    }
}

if (!function_exists('db_connect')) {
    function db_connect() {
        if (CF_API_TOKEN !== '' && CF_ACCOUNT_ID !== '' && CF_D1_DATABASE_ID !== '') {
            require_once __DIR__ . '/d1.php';
            return new D1PDO(CF_ACCOUNT_ID, CF_D1_DATABASE_ID, CF_API_TOKEN);
        }
        $conn = new PDO(
            'mysql:host=' . DBHost . ';port=' . DBPort . ';dbname=' . DBName . ';charset=' . DBCharset . ';collation=' . DBCollation . ';prefix=' . DBPrefix,
            DBUser,
            DBPass,
            get_pdo_options()
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    }
}
?>