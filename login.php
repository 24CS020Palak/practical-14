<?php
session_start();
include 'db_connect.php';

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];

    $query = "SELECT * FROM users WHERE username='$username' AND email='$email'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            echo "<script>alert('Access denied! Admins only.');</script>";
        }
    } else {
        $message = "Invalid credentials. Try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Admin Login</h2>
<p style="color:red;"><?php echo $message; ?></p>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
</body>
</html>
