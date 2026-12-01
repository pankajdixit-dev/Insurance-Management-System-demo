<?php
session_start();
require_once('../db/config.php');
require_once('../const/organization.php');
require_once('../const/check_session.php');
if ($res == 1 && $level == 1) {
    require_once('../const/staff_dashboard.php');
    if (isset($_GET['page'])) {
        $page = basename($_GET['page']);
        $target = __DIR__ . '/pages/' . $page . '.php';
        if (is_file($target)) {
            require_once($target);
        } else {
            header("location:?page=dashboard");
            exit;
        }
    }else{
        header("location:?page=dashboard");
        exit;
    }
}else{
    header("location:../");
    exit;
}
?>
