<?php session_start(); ?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<!-- HEADER -->
<div class="header">
    <img src="images/logo.png" class="logo">
    <h1>Geethanjali College of Engineering and Technology</h1>
</div>

<h2>Lost & Found System</h2>

<?php if(isset($_SESSION['user'])){ ?>

    <p>Welcome <?php echo $_SESSION['name']; ?></p>

    <a href="report-lost.php"> Report Lost</a>
    <a href="report-found.php"> Report Found</a>
    <a href="view-items.php"> View Items</a>
    <a href="logout.php"> Logout</a>

<?php } else { ?>
 <a href="register.php"> Register</a>
    <a href="login.php"> User Login</a>
   
    <a href="view-items.php"> View Items</a>
    <a href="admin/login.php"> Admin</a>

<?php } ?>

</div>