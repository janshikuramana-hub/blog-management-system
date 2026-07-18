<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_post.php">Add Post</a>
    <a href="view_posts.php">View Posts</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

<h1>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h1>

<h3 style="text-align:center;">Blog Management Dashboard</h3>

<p style="text-align:center;">
Choose an option from the navigation bar.
</p>
<br><br>

<div style="text-align:center;">

<a href="add_post.php">
    <button>Add New Post</button>
</a>

&nbsp;&nbsp;

<a href="view_posts.php">
    <button>View All Posts</button>
</a>

&nbsp;&nbsp;

<a href="logout.php">
    <button>Logout</button>
</a>

</div>

</div>
<footer style="text-align:center; margin-top:30px; padding:20px; background:#007BFF; color:white;">
    © 2026 Blog Management System | Developed by Janu
</footer>

</body>
</html>