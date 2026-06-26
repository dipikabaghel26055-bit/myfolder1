<!DOCTYPE html>
<html>
<head>
    <title>Add New Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4">Add New Post</h2>

        <form action="insert.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       required
                       minlength="3"
                       maxlength="100">
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content"
                          class="form-control"
                          rows="5"
                          required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Post
            </button>

            <a href="index.php" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

</body>
</html>