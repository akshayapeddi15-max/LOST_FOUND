<?php
session_start();
include '../db.php';

$error="";

if($_POST){
$email=$_POST['email'];
$pass=$_POST['pass'];

if(!str_ends_with($email,"@gcet.edu.in")){
$error="Use GCET Email";
}else{
$res=$conn->query("SELECT * FROM admin WHERE email='$email' AND password='$pass'");
if($res->num_rows>0){
$_SESSION['admin']=$email;
header("Location: dashboard.php");
}else $error="Invalid Login";
}
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">
<h2>Admin Login</h2>

<p style="color:red;"><?php echo $error; ?></p>

<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="pass" placeholder="Password" required>
<button>Login</button>
</form>
</div>