<?php
include '../db.php';

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = intval($_GET['id']);

// FIRST get item id
$res = $conn->query("SELECT item_id FROM claims WHERE id=$id");

if($res->num_rows == 0){
    die("Claim not found");
}

$row = $res->fetch_assoc();
$item_id = $row['item_id'];

// UPDATE item status
$conn->query("UPDATE items SET status='claimed' WHERE id=$item_id");

// UPDATE claim status
$conn->query("UPDATE claims SET status='approved' WHERE id=$id");

header("Location: view_claims.php");
exit();
?>