<?php
session_start();
require_once('../../db/config.php');
require_once('../../const/check_session.php');
require_once('../../const/phpexcel/SimpleXLSX.php');

if ($res == 1 && $level == 0) {
if (isset($_POST['submit'])) {

$file = $_FILES['file']['tmp_name'];
$st_rec = 0;

try {
$conn = new PDO('mysql:host='.DBHost.';port='.DBPort.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass, get_pdo_options());
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ( $xlsx = SimpleXLSX::parse($file) ) {
foreach( $xlsx->rows() as $r ) {

if ($st_rec == 0) {

}else{

$name = ucwords($r[0]);

$stmt = $conn->prepare("SELECT * FROM tbl_ticket_categories WHERE name = ?");
$stmt->execute([$name]);
$result = $stmt->fetchAll();

if (count($result) > 0) {
}else{
$stmt = $conn->prepare("INSERT INTO tbl_ticket_categories (name) VALUES (?)");
$stmt->execute([$name]);
}

}
$st_rec++;
}

$_SESSION['reply'] = array (array("success",'Ticket category import completed'));
header("location:../?page=ticket_categories");
exit;

} else {
echo SimpleXLSX::parseError();
}

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

}else{
header("location:../?page=dashboard");
exit;
}
}else{
header("location:../../");
exit;
}
?>