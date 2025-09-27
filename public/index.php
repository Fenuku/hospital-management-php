<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION["name"]; ?> 🎉</h2>
    <p>This is your hospital dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>