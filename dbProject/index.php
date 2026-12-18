<?php include 'templates/header.php'; ?>

<?php 
    // if a user is logged in
    $username = "";
    if(isset($_SESSION['username'])){
        $username = $_SESSION['username'];
    }
?>

<div class="container">
    <div class="row">
        <div class="col mt-8 py-5 border border-inverse bg-secondary rounded place-items-center">
            <h1 class="mb-8">Welcome <?php echo $username; ?></h1>
            <p>This project should serve as guidance into how to connect to a MySQL database via PHP and perform SQL CRUD operations.</p>
        </div>
    </div>
    <?php if(isset($_SESSION["username"])){ ?>
    <div class="row">
        <div class="col">
            <form action="includes/logout.php" method="POST">
                <button type="submit" name="submit" id="submit">Logout</button>
            </form>
        </div>
    </div>
    <?php } ?>
</div>

<?php //print_r($_SESSION); ?>


<?php include 'templates/footer.php'; ?>