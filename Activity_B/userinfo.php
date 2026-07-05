<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userQuery = "SELECT * FROM members WHERE id = " . intval($_SESSION['user_id']);
$userResult = mysqli_query($conn, $userQuery);
$user = mysqli_fetch_assoc($userResult);

$resetMessage = "";
$successMessage = "";

if (isset($_POST['reset_submit'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword     = $_POST['new_password'];
    $reenterPassword = $_POST['reenter_password'];

    if ($currentPassword != $user['password']) {
        $resetMessage = "Current password is not the same with the old password";
    } elseif ($newPassword !== $reenterPassword) {
        $resetMessage = "New password and Re-Enter new password should be the same.";
    } else {
        $updateQuery = "UPDATE members SET password = '$newPassword' WHERE id = " . intval($_SESSION['user_id']);
        mysqli_query($conn, $updateQuery);
        $successMessage = "Password updated successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Information Form</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="info-wrap">
    <a class="logout-link" href="logout.php">Log-out</a>
    <h2>User Information Form</h2>
    <p><strong>Welcome</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']); ?></p>
    <p><strong>Birthday:</strong> <?php echo htmlspecialchars($user['birthday']); ?></p>
    <p><strong>Contact Details</strong></p>
    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
    <p>Contact: <?php echo htmlspecialchars($user['contact']); ?></p>

    <hr>

    <h3>Reset Password</h3>
    <form method="POST" action="">
        <label>Enter Current Password</label>
        <input type="password" name="current_password" required>

        <label>Enter New Password</label>
        <input type="password" name="new_password" required>

        <label>Re-Enter New Password</label>
        <input type="password" name="reenter_password" required>

        <input type="submit" name="reset_submit" value="Reset Password">
    </form>

    <?php if ($resetMessage): ?>
        <p class="reset-msg"><?php echo htmlspecialchars($resetMessage); ?></p>
    <?php endif; ?>

    <?php if ($successMessage): ?>
        <p class="success-msg"><?php echo htmlspecialchars($successMessage); ?></p>
    <?php endif; ?>

</div>

</body>
</html>