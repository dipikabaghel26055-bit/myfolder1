<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        die("Title and Content are required.");
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content) VALUES (?, ?)");

    mysqli_stmt_bind_param($stmt, "ss", $title, $content);

    if (mysqli_stmt_execute($stmt)) {
        echo "Post Added Successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>