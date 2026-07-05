<?php
session_start();

// Block access if no active session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Homepage</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="home-wrap">
    <h2>Welcome!</h2>
    <p>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
