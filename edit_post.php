<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    if($image != ""){

        move_uploaded_file($temp, "uploads/".$image);

        $sql = "UPDATE posts SET
                title='$title',
                content='$content',
                image='$image'
                WHERE id=$id";

    } else {

        $sql = "UPDATE posts SET
                title='$title',
                content='$content'
                WHERE id=$id";
    }

    if(mysqli_query($conn, $sql)){
        header("Location: view_posts.php");
        exit();
    } else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Edit Post</h2>

<form method="POST" enctype="multipart/form-data">

Title:<br>
<input type="text" name="title"
value="<?php echo $row['title']; ?>" required><br><br>

Content:<br>
<textarea name="content" rows="5" cols="40" required><?php echo $row['content']; ?></textarea><br><br>

Current Image:<br>
<img src="uploads/<?php echo $row['image']; ?>" width="100"><br><br>

Select New Image:<br>
<input type="file" name="image"><br><br>

<button type="submit" name="update">Update Post</button>

</form>

</body>
</html>