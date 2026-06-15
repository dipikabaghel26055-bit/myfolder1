<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
</head>
<body>

<h2>Add New Post</h2>

<form action="insert.php" method="POST">

    Title:<br>
    <input type="text" name="title" required>
    <br><br>

    Content:<br>
    <textarea name="content" rows="5" cols="40" required></textarea>
    <br><br>

    <input type="submit" value="Save Post">

</form>

</body>
</html>