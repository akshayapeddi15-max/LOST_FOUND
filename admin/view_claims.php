<?php
session_start();
if(!isset($_SESSION['admin'])) die("Login First");

include '../db.php';

$res=$conn->query("SELECT claims.*,items.name,items.image 
FROM claims 
JOIN items ON claims.item_id=items.id");
?>

<link rel="stylesheet" href="../css/style.css">

<div class="navbar">
    <h2>Claims</h2>
    <a href="dashboard.php">Back</a>
</div>

<div class="container">

<?php
while($row=$res->fetch_assoc()){
?>

<div class="claim-card">

    <div style="display:flex; gap:15px; align-items:center;">

        <img src="../uploads/<?php echo $row['image']; ?>" 
             style="width:80px; height:80px; border-radius:10px;">

        <div>
            <h3><?php echo $row['name']; ?></h3>
            <p><b>User:</b> <?php echo $row['user_name']; ?></p>
            <p><?php echo $row['message']; ?></p>
            <p>Status: <?php echo $row['status']; ?></p>
        </div>

    </div>

    <div style="margin-top:10px;">
        <a class="btn" href="approve_claim.php?id=<?php echo $row['id']; ?>">Approve</a>
        <a class="btn" href="reject_claim.php?id=<?php echo $row['id']; ?>">Reject</a>
    </div>

</div>

<?php } ?>

</div>