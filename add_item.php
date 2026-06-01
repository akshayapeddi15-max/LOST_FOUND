<?php
include 'db.php';

$type=$_POST['type'];
$name=$_POST['name'];
$desc=$_POST['description'];
$loc=$_POST['location'];
$date=$_POST['date'];

$img=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

$newName=time().rand(1000,9999).".jpg";
move_uploaded_file($tmp,"uploads/".$newName);

$status="pending";

$conn->query("INSERT INTO items(type,name,description,location,date,image,status)
VALUES('$type','$name','$desc','$loc','$date','$newName','$status')");

echo "Added Successfully <a href='index.php'>Back</a>";
?>