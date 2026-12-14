<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');

if ($res == 1 && $level == 0) {
if (isset($_GET['id'])) {
$id = $_GET['id'];

try {
$conn = db_connect();

$stmt = $conn->prepare("DELETE FROM tbl_users WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['reply'] = array (array("success",'Staff deleted successfully'));
header("location:../?page=staff");

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

}else{
header("location:../../");
}
}else{
header("location:../../");
}
?>
