<?php
session_start();

if(!isset($_SESSION['user'])){
    die("Please login first");
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Report Found</h2>

<form action="add_item.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="type" value="found">

<input name="name" placeholder="Item Name" required>
<textarea name="description" placeholder="Description" required></textarea>
<input name="location" placeholder="Location" required>
<input type="date" name="date" required>
<input type="file" name="image" required>

<button>Submit</button>
</form>
</div>