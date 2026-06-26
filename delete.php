<?php
include 'db.php';

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id=?");

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Post Deleted Successfully!";
} else {
    echo "Error!";
}

mysqli_stmt_close($stmt);
?>