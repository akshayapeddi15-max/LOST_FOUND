<?php include 'db.php'; ?>
<?php
session_start();

if(!isset($_SESSION['user'])){
    die("Please login first");
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Claim Item</h2>

<form method="post">
<input name="name" placeholder="Your Name" required>
<textarea name="msg" placeholder="Reason" required></textarea>
<button>Submit</button>
</form>

<?php
if($_POST){
$conn->query("INSERT INTO claims(item_id,user_name,message)
VALUES('".$_POST['name']."','".$_POST['msg']."')");
echo "Submitted";
}
?>
</div>

