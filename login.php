<?php
session_start();
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data safely
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = mysqli_real_escape_string($conn, $_POST['pass']);

    // SQL query
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = mysqli_query($conn, $sql);

    // Check query error
    if (!$res) {
        die("Query Error: " . mysqli_error($conn));
    }

    // Check result
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        $_SESSION['user'] = $row['email'];
        $_SESSION['name'] = $row['name'];

        header("Location: index.php");
        exit();
    } else {
        $msg = "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>User Login</h2>

    <p style="color:red;"><?php echo $msg; ?></p>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="pass" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <a href="register.php">Create Account</a>
</div>

</body>
</html>