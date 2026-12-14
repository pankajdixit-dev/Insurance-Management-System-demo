<?php
session_start();
require_once('db/config.php');
$session_key = isset($_COOKIE['__insuarance__key']) ? $_COOKIE['__insuarance__key'] : '';
setcookie("__insuarance__logged", "0", time() - 3600, '/');
setcookie("__insuarance__key", "0", time() - 3600, '/');

if ($session_key !== '') {
try {
$conn = db_connect();

$stmt = $conn->prepare("DELETE FROM tbl_login_sessions WHERE sess_id = ?");
$stmt->execute([$session_key]);

$_SESSION['reply'] = array (array("success","Your have successfully logged out"));

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}
}
header("location:./");
exit;
?>
