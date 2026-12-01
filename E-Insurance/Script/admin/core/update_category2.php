<?php
session_start();
require_once('../../db/config.php');

require_once('../../const/check_session.php');
if ($res == 1 && $level == 0) {
if (isset($_POST['submit'])) {
$name = ucwords($_POST['name']);
$status = $_POST['status'];
$id = $_POST['id'];

try {
$conn = new PDO('mysql:host='.DBHost.';port='.DBPort.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass, get_pdo_options());
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_ticket_categories WHERE name = ? AND id != ?");
$stmt->execute([$name, $id]);
$result = $stmt->fetchAll();

if (count($result) > 0) {
$_SESSION['reply'] = array (array("danger",'Category "'.$name.'" is already registered'));
header("location:../?page=ticket_categories");
}else{
$stmt = $conn->prepare("UPDATE tbl_ticket_categories SET name = ?, status = ? WHERE id = ?");
$stmt->execute([$name, $status, $id]);
$_SESSION['reply'] = array (array("success",'Category updated successfully'));
header("location:../?page=ticket_categories");
}

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}


}else{
header("location:../?page=dashboard");
}

}else{
header("location:../../");
exit;
}
?>
