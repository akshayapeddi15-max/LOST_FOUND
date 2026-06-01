<?php
session_start();
if(!isset($_SESSION['admin'])) die("Login First");

include '../db.php';

$id = $_GET['id'] ?? 0;
$id = intval($id);

if($id > 0){
    // Get the image filename
    $res = $conn->query("SELECT image FROM items WHERE id=$id");
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $img = $row['image'];
        
        // Delete image file
        if(file_exists("../uploads/$img")) unlink("../uploads/$img");
        
        // Delete item from DB
        $conn->query("DELETE FROM items WHERE id=$id");
        echo "Item deleted successfully. <a href='dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Item not found. <a href='dashboard.php'>Back</a>";
    }
} else {
    echo "Invalid ID. <a href='dashboard.php'>Back</a>";
}
?>