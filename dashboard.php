<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>

<p>Role: <?php echo $_SESSION['role']; ?></p>

<br><br>

<a href="logout.php">
    Logout
</a>

</body>
</html>