<?php

include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users
            SET name='$name',
                email='$email'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {

        echo "User Updated Successfully!";

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id = $id";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">

    <input type="hidden"
       name="id"
       value="<?php echo $user['id']; ?>">

    Name:<br>
    <input type="text"
       name="name"
       value="<?php echo $user['name']; ?>">
    <br><br>

    Email:<br>
    <input type="email"
       name="email"
       value="<?php echo $user['email']; ?>">
    <br><br>
    <br>
    <button type="submit">
        Update User
    </button>
</form>

</body>
</html>