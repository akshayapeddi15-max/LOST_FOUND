<?php
session_start();
if(!isset($_SESSION['admin'])) die("Login First");

include '../db.php';

$lost=$conn->query("SELECT COUNT(*) c FROM items WHERE type='lost'")->fetch_assoc()['c'];
$found=$conn->query("SELECT COUNT(*) c FROM items WHERE type='found'")->fetch_assoc()['c'];
$claimed=$conn->query("SELECT COUNT(*) c FROM items WHERE status='claimed'")->fetch_assoc()['c'];
$total=$conn->query("SELECT COUNT(*) c FROM items")->fetch_assoc()['c'];
?>

<link rel="stylesheet" href="../css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- NAVBAR -->
<div class="navbar">
    <h2>Admin Panel</h2>
    <div>
        <a href="../index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>Dashboard Overview</h2>

<!-- STATS CARDS -->
<div class="dashboard-cards">

    <div class="card">
        <h3>Total</h3>
        <p><?php echo $total; ?></p>
    </div>

    <div class="card">
        <h3>Lost</h3>
        <p><?php echo $lost; ?></p>
    </div>

    <div class="card">
        <h3>Found</h3>
        <p><?php echo $found; ?></p>
    </div>

    <div class="card">
        <h3>Claimed</h3>
        <p><?php echo $claimed; ?></p>
    </div>

</div>

<!-- CHART -->
<div style="max-width:600px; margin:auto;">
    <canvas id="chart"></canvas>
</div>

<!-- ACTION BUTTONS -->
<div style="text-align:center; margin-top:20px;">
    <a class="btn" href="match_items.php"> Match Items</a>
    <a class="btn" href="view_claims.php"> View Claims</a>
</div>

</div>
<script>
new Chart(document.getElementById("chart"),{
type:'bar',
data:{
labels:['Lost','Found','Claimed'],
datasets:[{
data:[<?php echo $lost ?>,<?php echo $found ?>,<?php echo $claimed ?>]
}]
},
options:{
plugins:{
legend:{
labels:{
color:'white'
}
}
},
scales:{
x:{
ticks:{
color:'white'   // X-axis labels
},
grid:{
color:'#555'
}
},
y:{
ticks:{
color:'white',  // Y-axis numbers (FIXED HERE ✅)
stepSize:1,
beginAtZero:true
},
grid:{
color:'#555'
}
}
}
}
});
</script>