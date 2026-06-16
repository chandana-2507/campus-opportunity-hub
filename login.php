<?php
session_start();

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];

                $_SESSION['user_name'] = $user['name'];

                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");

                exit();

}

        } else {

            echo "Invalid Password!";

        }

    } else {

        echo "User Not Found!";

    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Campus Opportunity Hub - Login</h2>

<form method="POST">

    Email:<br>
    <input type="email" name="email" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">
        Login
    </button>

</form>

</body>
</html>