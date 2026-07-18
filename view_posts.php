<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($conn, "SELECT * FROM posts WHERE title LIKE '%$search%'");
}else{
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Posts</title>
</head>
<body>

<h2>All Blog Posts</h2>
<form method="GET">
    <input type="text" name="search" placeholder="Search by Title">
    <button type="submit">Search</button>
</form>
<br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>image</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['content']; ?></td>
    <td>
    <img src="uploads/<?php echo $row['image']; ?>" width="100" height="70">
</td>
    <td><?php echo $row['created_at']; ?></td>
    <td>
        <a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_post.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>
<link rel="stylesheet" href="assets/css/style.css">

<br>
<a href="add_post.php">Add New Post</a>
<footer style="text-align:center; margin-top:30px; padding:20px; background:#007BFF; color:white;">
    © 2026 Blog Management System | Developed by Janu
</footer>
<footer style="text-align:center; margin-top:30px; padding:20px; background:#007BFF; color:white;">
    © 2026 Blog Management System | Developed by Janu
</footer>

</body>
</html>