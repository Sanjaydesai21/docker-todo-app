<?php
include 'db.php';

if(isset($_POST['add'])) {

    $task = $_POST['task'];

    mysqli_query($conn,
        "INSERT INTO tasks(task)
         VALUES('$task')"
    );

    header("Location: index.php");
}

if(isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM tasks WHERE id=$id"
    );

    header("Location: index.php");
}

$result = mysqli_query($conn,
    "SELECT * FROM tasks"
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Docker Todo App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>🚀 Docker Todo App</h1>

    <form method="POST">

        <input
            type="text"
            name="task"
            placeholder="Enter Task..."
            required
        >

        <button type="submit" name="add">
            Add
        </button>

    </form>

    <div class="task-list">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <div class="task">

                <span>
                    <?php echo $row['task']; ?>
                </span>

                <a href="?delete=<?php echo $row['id']; ?>">
                    Delete
                </a>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
