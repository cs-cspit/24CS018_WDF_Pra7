<?php
session_start();
$users = [
    "admin"   => "admin123",
    "student" => "stud2025",
    "guest"   => "guestpass"
];
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;
        if ($remember) {
            setcookie("username", $username, time() + (7 * 24 * 60 * 60), "/", "", false, true);
            setcookie("password", $password, time() + (7 * 24 * 60 * 60), "/", "", false, true);
        }
        header("Location: welcome.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required><br><br>
    <label>Password:</label>
    <input type="password" name="password" required><br><br>
    <input type="checkbox" name="remember"> Remember Me<br><br>
    <button type="submit">Login</button>
</form>
</body>
</html>
