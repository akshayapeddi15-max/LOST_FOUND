<div class="card <?php echo $typeClass; ?>">

    <div class="tag"><?php echo $label; ?></div>

    <img src="uploads/<?php echo $row['image']; ?>" 
         onerror="this.src='images/noimage.png'">

    <h3><?php echo $row['name']; ?></h3>

    <p><?php echo $row['description']; ?></p>

    <p>📍 <?php echo $row['location']; ?></p>

    <!-- STATUS -->
    <p class="status">
        <?php echo strtoupper($row['status']); ?>
    </p>

    <!-- CLAIM BUTTON -->
    <?php if($row['status'] != 'claimed'){ ?>
        <a class="btn" href="claim.php?id=<?php echo $row['id']; ?>">Claim</a>
    <?php } else { ?>
        <button disabled>Already Claimed</button>
    <?php } ?>

</div>