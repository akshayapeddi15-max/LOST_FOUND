<?php
session_start();
include '../db.php';

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = intval($_GET['id']);

// Update claim status
$conn->query("UPDATE claims SET status='rejected' WHERE id=$id");

header("Location: view_claims.php");
exit();
?>