<?php
session_start();
include "connection.php";

if (isset($_SESSION['user_id'])) {
    header("Location: userinfo.php");
    exit();
}

$loginError = false;

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM members WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['username']  = $row['username'];
            header("Location: userinfo.php");
            exit();
        } else {
            $loginError = true;
        }
    } else {
        $loginError = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Log-In Form</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-wrap">
    <h2>Log-In Form</h2>
    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" name="submit" value="Login">
    </form>

    <?php if ($loginError): ?>
        <p class="error-msg">Invalid username or password</p>
    <?php endif; ?>

    
    
</div>

</body>
</html>