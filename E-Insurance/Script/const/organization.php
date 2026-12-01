<?php
$db_connection_error = '';
try
{
$conn = new PDO('mysql:host='.DBHost.';port='.DBPort.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass, get_pdo_options());
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $stmt = $conn->prepare("SELECT * FROM tbl_organization LIMIT 1");
    $stmt->execute();
    $result = $stmt->fetchAll();
} catch (PDOException $tableEx) {
    // If database is empty (table missing: SQLSTATE 42S02 / 1146), auto-import Database.sql once
    if ($tableEx->getCode() === '42S02' || strpos($tableEx->getMessage(), '1146') !== false) {
        require_once(__DIR__ . '/auto_install.php');
        if (auto_import_database_schema($conn)) {
            $stmt = $conn->prepare("SELECT * FROM tbl_organization LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetchAll();
        } else {
            throw $tableEx;
        }
    } else {
        throw $tableEx;
    }
}

foreach($result as $row)
{
DEFINE('WBName', $row[0]);
DEFINE('WBEmail', $row[1]);
DEFINE('WBPhone', $row[2]);
DEFINE('WBPhoneAlt', $row[3]);
DEFINE('WBCity', $row[4]);
DEFINE('WBStreet', $row[5]);
DEFINE('WBCountry', $row[6]);
DEFINE('WBCurrency', $row[7]);
DEFINE('WBTimezone', $row[8]);
DEFINE('WBLogo', $row[9]);
DEFINE('WBIso', $row[10]);

DEFINE('Sidebar', $row[11]);
DEFINE('Header', $row[12]);
DEFINE('Sidebar_Pos', $row[13]);
DEFINE('Sidebar_Min', $row[14]);
DEFINE('MainContent', $row[15]);
DEFINE('PageHeader', $row[16]);
DEFINE('Theme', $row[17]);
date_default_timezone_set(WBTimezone);
}
}catch(PDOException $e)
{
$db_connection_error = $e->getMessage();
}

// Fallback constants so PHP 8+ never throws Fatal Error if DB is unreachable/unseeded
if (!defined('WBName')) DEFINE('WBName', 'E-Insurance');
if (!defined('WBEmail')) DEFINE('WBEmail', '');
if (!defined('WBPhone')) DEFINE('WBPhone', '');
if (!defined('WBPhoneAlt')) DEFINE('WBPhoneAlt', '');
if (!defined('WBCity')) DEFINE('WBCity', '');
if (!defined('WBStreet')) DEFINE('WBStreet', '');
if (!defined('WBCountry')) DEFINE('WBCountry', '');
if (!defined('WBCurrency')) DEFINE('WBCurrency', 'USD');
if (!defined('WBTimezone')) DEFINE('WBTimezone', 'UTC');
if (!defined('WBLogo')) DEFINE('WBLogo', 'logo_1693120817.png');
if (!defined('WBIso')) DEFINE('WBIso', '');
if (!defined('Sidebar')) DEFINE('Sidebar', 'sidebar-dark');
if (!defined('Header')) DEFINE('Header', 'page-header-dark');
if (!defined('Sidebar_Pos')) DEFINE('Sidebar_Pos', 'sidebar-l');
if (!defined('Sidebar_Min')) DEFINE('Sidebar_Min', '');
if (!defined('MainContent')) DEFINE('MainContent', 'main-content-narrowed');
if (!defined('PageHeader')) DEFINE('PageHeader', 'page-header-fixed');
if (!defined('Theme')) DEFINE('Theme', 'xwork.min-5.7.css');
?>