<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $update = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";

    if(mysqli_query($conn, $update))
    {
        echo "Post Updated Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">

    Title:<br>
    <input type="text" name="title" value="<?php echo $row['title']; ?>">
    <br><br>

    Content:<br>
    <textarea name="content" rows="5" cols="40"><?php echo $row['content']; ?></textarea>
    <br><br>

    <input type="submit" name="update" value="Update Post">

</form>

</body>
</html>