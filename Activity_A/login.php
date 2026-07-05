<?php
session_start();


$validUsername = "jtatabelo";
$validPassword = "password";


if (isset($_SESSION['username'])) {
    header("Location: homepage.php");
    exit();
}

$loginError = false;

if (isset($_POST['submit'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($username === $validUsername && $password === $validPassword) {
        $_SESSION['username'] = $username;

        if ($remember) {
            setcookie("saved_username", $username, time() + (86400 * 30));
            setcookie("saved_password", $password, time() + (86400 * 30));
        } else {
            setcookie("saved_username", "", time() - 3600);
            setcookie("saved_password", "", time() - 3600);
        }

        header("Location: homepage.php");
        exit();
    } else {
        $loginError = true;
    }
}

$prefillUsername = $_COOKIE['saved_username'] ?? '';
$prefillPassword = $_COOKIE['saved_password'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-wrap">
    <h2>Login</h2>
    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($prefillUsername); ?>" required>

        <label>Password</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($prefillPassword); ?>" required>

        <div class="remember-line">
            <input type="checkbox" name="remember" id="remember" <?php echo $prefillUsername ? 'checked' : ''; ?>>
            <label for="remember" style="display:inline; font-weight:normal;">Remember Me</label>
        </div>

        <input type="submit" name="submit" value="Submit">
    </form> 

    <?php if ($loginError): ?>
        <p class="error-msg">Invalid username or password</p>
    <?php endif; ?>

    
    
</div>

</body>
</html>
