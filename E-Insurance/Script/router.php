<?php
// Router script for PHP built-in development server (php -S)
// Mirrors Apache .htaccess extensionless .php rewriting
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$docRoot = __DIR__;
$fullPath = $docRoot . $uri;

// Serve existing static files directly
if ($uri !== '/' && is_file($fullPath)) {
    return false;
}

// If directory exists (e.g. /admin, /staff, /user), serve its index.php
if (is_dir($fullPath)) {
    $index = rtrim($fullPath, '/\\') . DIRECTORY_SEPARATOR . 'index.php';
    if (is_file($index)) {
        chdir(dirname($index));
        require $index;
        return true;
    }
}

// Extensionless .php file resolution (e.g. /core/auth -> /core/auth.php)
$phpFile = rtrim($fullPath, '/\\') . '.php';
if (is_file($phpFile)) {
    chdir(dirname($phpFile));
    require $phpFile;
    return true;
}

// Fallback to root index.php
chdir($docRoot);
require $docRoot . DIRECTORY_SEPARATOR . 'index.php';
return true;
