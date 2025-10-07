<?php
session_start();
include 'db_connect.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $update = "UPDATE users SET username='$username', email='$email', role='$role', status='$status' WHERE id=$id";
    if ($conn->query($update)) {
        header("Location: admin_dashboard.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
<h2>Edit User</h2>
<form method="POST">
    Username: <input type="text" name="username" value="<?php echo $user['username']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>"><br><br>
    Role: 
    <select name="role">
        <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>User</option>
        <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
    </select><br><br>
    Status:
    <select name="status">
        <option value="active" <?php if($user['status']=='active') echo 'selected'; ?>>Active</option>
        <option value="inactive" <?php if($user['status']=='inactive') echo 'selected'; ?>>Inactive</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>
</body>
</html>
