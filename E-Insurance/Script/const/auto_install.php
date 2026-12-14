<?php
/**
 * Automatically imports Database.sql once when connected to an empty database (e.g. fresh Aiven defaultdb).
 */
function split_sql_statements($sql) {
    $statements = [];
    $len = strlen($sql);
    $buf = '';
    $inSingle = false;
    $inDouble = false;
    $inBacktick = false;
    $inLineComment = false;
    $inBlockComment = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

        if ($inLineComment) {
            if ($ch === "\n") {
                $inLineComment = false;
            }
            continue;
        }
        if ($inBlockComment) {
            if ($ch === '*' && $next === '/') {
                $inBlockComment = false;
                $i++;
            }
            continue;
        }

        if (!$inSingle && !$inDouble && !$inBacktick) {
            if ($ch === '-' && $next === '-' && ($i + 2 >= $len || $sql[$i + 2] === ' ' || $sql[$i + 2] === "\t" || $sql[$i + 2] === "\r" || $sql[$i + 2] === "\n")) {
                $inLineComment = true;
                $i++;
                continue;
            }
            if ($ch === '#') {
                $inLineComment = true;
                continue;
            }
            if ($ch === '/' && $next === '*') {
                if (!($i + 2 < $len && $sql[$i + 2] === '!')) {
                    $inBlockComment = true;
                    $i++;
                    continue;
                }
            }
        }

        if ($ch === '\\' && ($inSingle || $inDouble)) {
            $buf .= $ch . $next;
            $i++;
            continue;
        }

        if ($ch === "'" && !$inDouble && !$inBacktick) {
            if ($inSingle && $next === "'") {
                $buf .= "''";
                $i++;
                continue;
            }
            $inSingle = !$inSingle;
        } elseif ($ch === '"' && !$inSingle && !$inBacktick) {
            $inDouble = !$inDouble;
        } elseif ($ch === '`' && !$inSingle && !$inDouble) {
            $inBacktick = !$inBacktick;
        }

        if ($ch === ';' && !$inSingle && !$inDouble && !$inBacktick) {
            $trimmed = trim($buf);
            if ($trimmed !== '') {
                $statements[] = $trimmed;
            }
            $buf = '';
        } else {
            $buf .= $ch;
        }
    }

    $trimmed = trim($buf);
    if ($trimmed !== '') {
        $statements[] = $trimmed;
    }
    return $statements;
}

function auto_import_database_schema($conn) {
    $isD1 = (class_exists('D1PDO') && $conn instanceof D1PDO);
    $candidates = $isD1
        ? ['/var/www/Database.sqlite.sql', dirname(__DIR__, 2) . '/MySQL/Database.sqlite.sql']
        : ['/var/www/Database.sql', dirname(__DIR__, 2) . '/MySQL/Database.sql'];
    $sqlPath = null;
    foreach ($candidates as $path) {
        if (is_file($path)) {
            $sqlPath = $path;
            break;
        }
    }
    if ($sqlPath === null) {
        return false;
    }

    $sql = file_get_contents($sqlPath);
    if ($sql === false) {
        return false;
    }

    $statements = split_sql_statements($sql);
    foreach ($statements as $stmt) {
        $upper = strtoupper(ltrim($stmt));
        if ($upper === 'START TRANSACTION' || $upper === 'COMMIT') {
            continue;
        }
        $conn->exec($stmt);
    }
    return true;
}
?>