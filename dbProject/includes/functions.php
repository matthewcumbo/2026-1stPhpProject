<?php 
// SQL related functions

function loadUsers($conn){
    /*
        This function sets up an SQL statment, and tests if it will work (based on its structure).
        If there's a problem with SQL statement, it will return back to the originating page.
        Otherwise, the SQL statement is executed, and the result is returned to wherever the function was called from.
        IMPORTANT: the database connection must always be closed!
     */
    $sql = "SELECT * FROM user;";
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../users.php");
        exit();
    }

    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function loadUser($conn,$userId){
    $sql = "SELECT * FROM user WHERE id = ?;";
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../user.php");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "s", $userId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    if($row = mysqli_fetch_assoc($result)){
        return $row;
    }
    else{
        return false;
    }

}

function register($conn,$username,$firstName,$lastName,$dob,$email,$password){

    $sql = "INSERT INTO user (username,firstName,lastName,dob,email,password,userTypeId) VALUES(?,?,?,?,?,?,?);";

    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt,$sql)){
        header("location: ../register.php");
        exit();
    }

    $userTypeId = 2;
    mysqli_stmt_bind_param($stmt,"ssssssi",$username,$firstName,$lastName,$dob,$email,$password,$userTypeId);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function editUser($conn,$userId,$firstName,$lastName,$dob,$password){

    $sql = "UPDATE user SET firstName = ?, lastName = ?, dob = ?, password = ? WHERE id = ?;";

    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt,$sql)){
        header("location: ../user.php?id={$userId}");
        exit();
    }

    mysqli_stmt_bind_param($stmt,"ssssi",$firstName,$lastName,$dob,$email,$userId);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deleteUser($conn, $userId){
    $sql = "DELETE FROM user WHERE id = ?;";

    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt,$sql)){
        header("location: ../user.php?id={$userId}");
        exit();
    }

    mysqli_stmt_bind_param($stmt,"i",$userId);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function login($conn, $username, $password){
    // Form validation:
    // User exists?
    // Password correct?

    // If validation has passed:
    
    // We use the session_start function here as we do not have access to sessions yet, including the header, which provides sessionsd to pages.
    session_start();

    // The $_SESSION superglobal variable is used to store temporary data about the current login session
    $_SESSION["username"] = $username;

    header("location: ../index.php");
    exit();
}





// Validation functions
function emptyRegistrationInput($username,$firstName,$lastName,$dob,$email,$password,$confirmPassword){
    if(empty($username) || empty($firstName) || empty($lastName) || empty($dob) || empty($email) || empty($password) || empty($confirmPassword)){
        return true;
    }
}

function passwordsMatch($password,$confirmPassword){
    if($password == $confirmPassword){
        return true;
    }
}

function invalidUsername($username){
    // allow letters and numbers, but nothing else
    if(!preg_match("/^[a-zA-Z0-9]*$/",$username)){
        return true;
    }
}

function invalidEmail($email){
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        return true;
    }
}

function emptyEditUserInput($firstName,$lastName,$dob,$password,$confirmPassword){
    if(empty($firstName) || empty($lastName) || empty($dob) || empty($password) || empty($confirmPassword)){
        return true;
    }
}

?>