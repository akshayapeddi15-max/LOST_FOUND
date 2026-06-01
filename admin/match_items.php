<?php
session_start();
if(!isset($_SESSION['admin'])) die("Login First");

include '../db.php';
?>

<link rel="stylesheet" href="../css/style.css">

<div class="navbar">
    <h2>Matched Items</h2>
    <a href="dashboard.php">Back</a>
</div>

<div class="container">

<?php
// 🔹 Keyword Matching Function
function keywordMatch($text1, $text2){
    $words1 = explode(" ", strtolower($text1));
    $words2 = explode(" ", strtolower($text2));

    $common = array_intersect($words1, $words2);
    $total = max(count($words1), count($words2));

    if($total == 0) return 0;

    return (count($common) / $total) * 100;
}

$lost=$conn->query("SELECT * FROM items WHERE type='lost'");
$found=$conn->query("SELECT * FROM items WHERE type='found'");

while($l=$lost->fetch_assoc()){
    $found->data_seek(0);

    while($f=$found->fetch_assoc()){

        // 🔹 CALCULATE SCORE (HIDDEN)
        $nameScore = keywordMatch($l['name'], $f['name']);
        $descScore = keywordMatch($l['description'], $f['description']);

        $score = ($nameScore * 0.6) + ($descScore * 0.3);

        if(strtolower($l['location']) == strtolower($f['location'])){
            $score += 10;
        }

        // 🔹 USE SCORE AS FILTER ONLY
        if($score > 40){
?>

<div class="match-card">

    <!-- LOST -->
    <div class="match-item">
        <h4> Lost</h4>
        <img src="../uploads/<?php echo $l['image']; ?>" 
             onerror="this.src='../images/noimage.png'">
        <h3><?php echo $l['name']; ?></h3>
        <p><?php echo $l['description']; ?></p>
        <p>📍 <?php echo $l['location']; ?></p>
    </div>

    <!-- CENTER LABEL -->
    <div class="score-box">
        <div style="background:green; padding:8px; border-radius:8px;">
            MATCHED
        </div>
    </div>

    <!-- FOUND -->
    <div class="match-item">
        <h4> Found</h4>
        <img src="../uploads/<?php echo $f['image']; ?>" 
             onerror="this.src='../images/noimage.png'">
        <h3><?php echo $f['name']; ?></h3>
        <p><?php echo $f['description']; ?></p>
        <p>📍 <?php echo $f['location']; ?></p>
    </div>

</div>

<?php
        }
    }
}
?>

</div>