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

        // The $_FILES superglobal variable is used for files uploaded by the user
        // This is a temporary upload within the server, however, and is not added to the project yet
        $fileName = $_FILES['userFile']['name'];
        $fileTempName = $_FILES['userFile']['tmp_name'];
        $fileSize = $_FILES['userFile']['size'];
        $fileError = $_FILES['userFile']['error'];
        $fileType = $_FILES['userFile']['type'];

        // We can select what type of files we allow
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

        // The uniqid function creates a unique id so that all uploaded files have a unique file name
        // We also add the User Id to the name so that we can identify it later on
        $newFileName = uniqid($userId."-",true).".".$fileExt;
        $uploadDir = "../../assets/imageUploads/".$newFileName;

        // The move_uploaded_file function actually adds the chosen file into the project, 
        // depending on the directory we pass as a parameter 
        move_uploaded_file($fileTempName,$uploadDir);

        // Once the file is uploaded, we should also link this image to the user via database records
        }

?>