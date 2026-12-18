<?php
    $serverRoot = $_SERVER['DOCUMENT_ROOT']."/2026-1stPhpProject/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    if(!isset($_POST["submit"])){
        header("location: ../../user.php");
        exit();
    }
    else{
        $userId = $_POST['userId'];

        deleteUser($conn, $userId);

        header("location: ../../users.php");
        exit();
    }
?>