<?php 
    // We should have dbh and functions required, so that later the db is updated as well 

    if(!isset($_POST["submit"])){
        header("location: ../../user.php");
        exit();
    }
    else{
        $userId = $_POST['userId'];

        // print_r($_FILES);
        // die();

        $fileName = $_FILES['userFile']['name'];
        $fileTempName = $_FILES['userFile']['tmp_name'];
        $fileSize = $_FILES['userFile']['size'];
        $fileError = $_FILES['userFile']['error'];
        $fileType = $_FILES['userFile']['type'];

        $allowed = array("jpg","jpeg","png","webp");
        $fileTypeArray = explode(".",$fileName);
        $fileExt = end($fileTypeArray);
        $fileExt = strtolower($fileExt);

        // Validation of uploaded file
        if(!in_array($fileExt, $allowed)){
            // This should include an error type in querystring
            header("location: ../../user.php");
            exit();
        }
        if($fileError !== 0){
            // This should include an error type in querystring
            header("location: ../../user.php");
            exit();
        }
        if($fileSize > 10000000000){
            // Calculated bytes
            // 1024 bytes = 1kb
            // 1024kb = 1mb

            // This should include an error type in querystring
            header("location: ../../user.php");
            exit();
        }

        $newFileName = uniqid($userId."-",true).".".$fileExt;
        $uploadDir = "../../assets/imageUploads/".$newFileName;

        move_uploaded_file($fileTempName,$uploadDir);
    }

?>