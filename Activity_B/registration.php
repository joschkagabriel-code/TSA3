<?php
include "connection.php";

$passwordError = false;
$success = false;

if (isset($_POST['submit'])) {
    $first_name  = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username    = mysqli_real_escape_string($conn, $_POST['username']);
    $password    = $_POST['password'];
    $confirm     = $_POST['confirm_password'];
    $birthday    = mysqli_real_escape_string($conn, $_POST['birthday']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $contact     = mysqli_real_escape_string($conn, $_POST['contact']);

    if ($password !== $confirm) {
        $passwordError = true;
    } else {
        $query = "INSERT INTO members (first_name, middle_name, last_name, username, password, birthday, email, contact)
                  VALUES ('$first_name', '$middle_name', '$last_name', '$username', '$password', '$birthday', '$email', '$contact')";

        if (mysqli_query($conn, $query)) {
            $success = true;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Personal Information</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-wrap">
    <h2>My Personal Information</h2>
    <form method="POST" action="">
        <label>First Name</label>
        <input type="text" name="first_name" required>

        <label>Middle Name</label>
        <input type="text" name="middle_name">

        <label>Last Name</label>
        <input type="text" name="last_name" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <label>Birthday</label>
        <input type="date" name="birthday" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php if ($passwordError): ?>
        <p class="error-msg">password and confirm password are not the same</p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success-msg">Registration successful!</p>
        <p class="login-link"><a href="login.php">Go to Login</a></p>
    <?php endif; ?>
</div>

</body>
</html>