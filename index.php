<?php
include 'db.php';

$limit = 5;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $count_sql = "SELECT COUNT(*) AS total FROM posts
                  WHERE title LIKE '%$search%'
                  OR content LIKE '%$search%'";

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'
            LIMIT $start,$limit";
}
else
{
    $count_sql = "SELECT COUNT(*) AS total FROM posts";

    $sql = "SELECT * FROM posts
            LIMIT $start,$limit";
}

$result = mysqli_query($conn, $sql);

$count_result = mysqli_query($conn, $count_sql);
$total_rows = mysqli_fetch_assoc($count_result)['total'];

$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Project</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">All Blog Posts</h1>
    <form method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
               placeholder="Search by title or content"
               value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button class="btn btn-success" type="submit">Search</button>
    </div>
</form>

    <a href="create.php" class="btn btn-primary mb-3">+ Add New Post</a>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div class="card mb-3 shadow">
            <div class="card-body">

                <h3><?php echo $row['title']; ?></h3>

                <p><?php echo $row['content']; ?></p>

                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
                    Delete
                </a>

            </div>
        </div>

    <?php } ?>
    <nav>
    <ul class="pagination justify-content-center">

        <?php for($i = 1; $i <= $total_pages; $i++){ ?>

            <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                <a class="page-link"
                   href="?page=<?php echo $i; ?><?php if(isset($_GET['search'])) echo '&search='.urlencode($_GET['search']); ?>">
                    <?php echo $i; ?>
                </a>
            </li>

        <?php } ?>

    </ul>
</nav>

</div>

</body>
</html>