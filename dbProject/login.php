<?php include 'templates/header.php'; ?>

<?php 
    // Check if a user is logged in. 
    // If someone is logged in, it doesn't make sense to show them the login page, so we redirect them elsewhere.
    if(isset($_SESSION['username'])){
        header("location:index.php");
        exit();
    }
?>

<form action="includes/login.php" method="POST">
    <div class="container">
        <div class="row">
            <div class="col">
                <label for="">Username:</label>
                <input type="text" name="username" id="username">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="">Password:</label>
                <input type="password" name="password" id="password">
            </div>
        </div>
        <div class="row">
            <div class="col">
                <button type="submit" name="submit" id="submit">Login</button>
            </div>
        </div>
    </div>
</form>

<?php include 'templates/footer.php'; ?>
