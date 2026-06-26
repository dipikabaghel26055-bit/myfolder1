<?php
include 'db.php';

$id = (int)$_GET['id'];

// Fetch post
$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if(empty($title) || empty($content))
    {
        die("Title and Content are required.");
    }

    $update = mysqli_prepare($conn, "UPDATE posts SET title=?, content=? WHERE id=?");
    mysqli_stmt_bind_param($update, "ssi", $title, $content, $id);

    if(mysqli_stmt_execute($update))
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        echo "Error updating post.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4">Edit Post</h2>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="<?php echo htmlspecialchars($row['title']); ?>"
                       required
                       minlength="3"
                       maxlength="100">
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content"
                          class="form-control"
                          rows="5"
                          required><?php echo htmlspecialchars($row['content']); ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-success">
                Update Post
            </button>

            <a href="index.php" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

</body>
</html>