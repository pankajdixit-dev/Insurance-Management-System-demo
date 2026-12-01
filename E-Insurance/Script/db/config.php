<?php
DEFINE('DBHost', getenv('DB_HOST') !== false && getenv('DB_HOST') !== '' ? getenv('DB_HOST') : '127.0.0.1');
DEFINE('DBPort', getenv('DB_PORT') !== false && getenv('DB_PORT') !== '' ? getenv('DB_PORT') : '3306');
DEFINE('DBUser', getenv('DB_USER') !== false && getenv('DB_USER') !== '' ? getenv('DB_USER') : 'root');
DEFINE('DBPass', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
DEFINE('DBName', getenv('DB_NAME') !== false && getenv('DB_NAME') !== '' ? getenv('DB_NAME') : 'E-Insurance');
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
?>