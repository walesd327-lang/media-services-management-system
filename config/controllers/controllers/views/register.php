<?php
require_once __DIR__ . '/../controllers/AuthController.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController($conn);
    $result = $auth->registerClient($_POST['full_name'], $_POST['company'], $_POST['email'], $_POST['password']);
    $message = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Media Services Management System</title>
</head>
<body>
    <h2>Register Client Account</h2>
    <?php if ($message) echo "<p>$message</p>"; ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required><br><br>
        <input type="text" name="company" placeholder="Company / Store Name" required><br><br>
        <input type="email" name="email" placeholder="Email Address" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>
