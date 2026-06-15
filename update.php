<?php
include 'db.php';

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];

$sql = "UPDATE posts
        SET title='$title',
            content='$content'
        WHERE id=$id";

if(mysqli_query($conn, $sql))
{
    echo "Post Updated Successfully!";
}
else
{
    echo "Error: " . mysqli_error($conn);
}
?>