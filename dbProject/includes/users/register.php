<?php 
    $serverRoot = $_SERVER['DOCUMENT_ROOT']."/2026-1stPhpProject/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    if(!isset($_POST["submit"])){
        header("location: ../../register.php");
        exit();
    }
    else{
        //print_r($_POST);
        $username = $_POST["username"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $dob = $_POST["dob"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];

        // form validation to go here!
        $error = "";
        if(emptyRegistrationInput($username,$firstName,$lastName,$dob,$email,$password,$confirmPassword)){
            $error = $error."emptyinput=true&";
        }
        if(!passwordsMatch($password,$confirmPassword)){
            $error = $error."passwordsdonotmatch=true&";
        }
        if(invalidUsername($username)){
            $errvor = $error."invalidusername=true&";
        }
        if(invalidEmail($email)){
            $error = $error."invalidemail=true&";
        }
    
        // $error is not empty, then we have at least 1 error
        if($error != ""){
            header("location: ../../register.php?success=false&{$error}");
            exit();
        }

        register($conn,$username,$firstName,$lastName,$dob,$email,$password);

        header("location: ../../register.php?success=true");
        exit();

    }

?>