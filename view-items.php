<link rel="stylesheet" href="css/style.css">
<?php include 'db.php'; ?>

<div class="navbar">
    <h2 style="text-align:center;">All Items</h2>
    <a href="index.php">Home</a>
</div>

<div class="split-container">

    <!-- LEFT SIDE - LOST -->
    <div class="split left">

        <h2> Lost Items</h2>

        <?php
        $lost = $conn->query("SELECT * FROM items WHERE type='lost' ORDER BY id DESC");

        while($row = $lost->fetch_assoc()){
        ?>

        <div class="card lost-card">

            <img src="uploads/<?php echo $row['image']; ?>" 
                 onerror="this.src='images/noimage.png'">

            <h3><?php echo $row['name']; ?></h3>

            <p><?php echo $row['description']; ?></p>

            <p>📍 <?php echo $row['location']; ?></p>


        </div>

        <?php } ?>

    </div>

    <!-- RIGHT SIDE - FOUND -->
    <div class="split right">

        <h2> Found Items</h2>

        <?php
        $found = $conn->query("SELECT * FROM items WHERE type='found' ORDER BY id DESC");

        while($row = $found->fetch_assoc()){
        ?>

        <div class="card found-card">

            <img src="uploads/<?php echo $row['image']; ?>" 
                 onerror="this.src='images/noimage.png'">

            <h3><?php echo $row['name']; ?></h3>

            <p><?php echo $row['description']; ?></p>

            <p>📍 <?php echo $row['location']; ?></p>

            <a class="btn" href="claim.php?id=<?php echo $row['id']; ?>">Claim</a>

        </div>

        <?php } ?>

    </div>

</div>