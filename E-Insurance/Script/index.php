<?php
if (isset($_GET['page'])) {
    $page = basename($_GET['page']);
    $target = __DIR__ . '/pages/' . $page . '.php';
    if (is_file($target)) {
        require_once($target);
    } else {
        require_once('pages/login.php');
    }
}else{
    require_once('pages/login.php');
}
?>
