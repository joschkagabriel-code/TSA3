<?php
$showResult = false;
$passwordError = false;
$data = [];

if (isset($_POST['submit'])) {
    $data['first_name']  = $_POST['first_name'] ?? '';
    $data['middle_name'] = $_POST['middle_name'] ?? '';
    $data['last_name']   = $_POST['last_name'] ?? '';
    $data['username']    = $_POST['username'] ?? '';
    $data['password']    = $_POST['password'] ?? '';
    $data['confirm']     = $_POST['confirm_password'] ?? '';
    $data['birthday']    = $_POST['birthday'] ?? '';
    $data['email']       = $_POST['email'] ?? '';
    $data['contact']     = $_POST['contact'] ?? '';

    if ($data['password'] !== $data['confirm']) {
        $passwordError = true;
    } else {
        $showResult = true;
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

    <?php if ($showResult): ?>
        <div class="result-box">
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($data['first_name']); ?></p>
            <p><strong>Middle Name:</strong> <?php echo htmlspecialchars($data['middle_name']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($data['last_name']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($data['username']); ?></p>
            <p><strong>Password:</strong> <?php echo htmlspecialchars($data['password']); ?></p>
            <p><strong>Birthday:</strong> <?php echo htmlspecialchars($data['birthday']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($data['email']); ?></p>
            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($data['contact']); ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
