<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];

$sql = "DELETE FROM posts WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: view_posts.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>