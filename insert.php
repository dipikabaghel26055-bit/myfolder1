<?php
include 'db.php';

$title = $_POST['title'];
$content = $_POST['content'];

$sql = "INSERT INTO posts (title, content)
        VALUES ('$title', '$content')";

if(mysqli_query($conn, $sql))
{
    echo "Post Added Successfully!";
}
else
{
    echo "Error: " . mysqli_error($conn);
}
?>