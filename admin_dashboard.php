<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h2>Welcome Admin, <?php echo $_SESSION['username']; ?> 👋</h2>
<a href="logout.php">Logout</a>
<hr>

<h3>All Users</h3>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['email']}</td>
        <td>{$row['role']}</td>
        <td>{$row['status']}</td>
        <td>
            <a href='edit_user.php?id={$row['id']}'>Edit</a> | 
            <a href='delete_user.php?id={$row['id']}'
               onclick='return confirm(\"Are you sure?\");'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
