<?php
include 'db.php';
$msg="";

if($_POST){

$name=$_POST['name'];
$email=$_POST['email'];
$pass=$_POST['pass'];

if(!str_ends_with($email,"@gcet.edu.in")){
$msg="Use college email!";
}else{

$conn->query("INSERT INTO users(name,email,password)
VALUES('$name','$email','$pass')");

$msg="Registered Successfully!";
}
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>User Register</h2>

<p style="color:yellow;"><?php echo $msg; ?></p>

<form method="post">
<input name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="pass" placeholder="Password" required>
<button>Register</button>
</form>

<a href="login.php">Already have account?</a>
</div>