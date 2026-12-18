<?php 

if(!isset($_POST["submit"])){
    header("location: ../login.php");
    exit();
}
else{
    $username = $_POST["username"];
    $password = $_POST["password"];

    $serverRoot = $_SERVER['DOCUMENT_ROOT']."/2026-1stPhpProject/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    login($conn, $username, $password);


}


?>