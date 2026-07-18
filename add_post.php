<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];
$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

move_uploaded_file($temp, "uploads/" . $image);

    $sql = "INSERT INTO posts (title,content,image) VALUES ('$title', '$content','$image')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Post Added Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Add New Post</h2>

<form method="POST" enctype="multipart/form-data">

Title:<br>
<input type="text" name="title" required><br><br>

Content:<br>
<textarea name="content" rows="5" cols="40" required></textarea><br><br>
image:<br>
<input type="file" name="image" accept="image*"><br><br>
<button type="submit" name="add">Add Post</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>
<footer style="text-align:center; margin-top:30px; padding:20px; background:#007BFF; color:white;">
    © 2026 Blog Management System | Developed by Janu
</footer>

</body>
</html>