<?php
$conn = mysqli_connect("localhost", "root", "", "todo_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// INSERT TASK
if (isset($_POST['add'])) {
    $task = $_POST['task'];

    $sql = "INSERT INTO tasks(task) VALUES('$task')";
    mysqli_query($conn, $sql);

    header("Location: todo.php");
    exit();
}

// UPDATE TASK
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $task = $_POST['task'];

    $sql = "UPDATE tasks SET task='$task' WHERE id=$id";
    mysqli_query($conn, $sql);

    header("Location: todo.php");
    exit();
}

// DELETE TASK
if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM tasks WHERE id=$id";
    mysqli_query($conn, $sql);

    header("Location: todo.php");
    exit();
}

// FETCH TASK FOR EDIT
$editTask = "";
$editId = "";

if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];

    $sql = "SELECT * FROM tasks WHERE id=$editId";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $editTask = $row['task'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .container {
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input[type=text] {
            width: 70%;
            padding: 10px;
        }

        button {
            padding: 8px;
            cursor: pointer;
        }

        .edit {
            background: orange;
        }

        .delete {
            background: red;
            color: white;
        }

        li {
            margin: 15px 0;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>To-Do Application</h2>

    <!-- ADD / EDIT FORM -->
    <form method="post">

        <input type="text" name="task"
               placeholder="Enter task"
               value="<?php echo htmlspecialchars($editTask); ?>"
               required>

        <?php if ($editId != "") { ?>

            <input type="hidden" name="id"
                   value="<?php echo $editId; ?>">

            <button type="submit" name="update">
                Update Task
            </button>

        <?php } else { ?>

            <button type="submit" name="add">
                Add Task
            </button>

        <?php } ?>

    </form>

    <hr>

    <h3>Task List</h3>

    <ul>

    <?php
    $sql = "SELECT * FROM tasks";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <li>
            <?php echo htmlspecialchars($row['task']); ?>

            <!-- EDIT -->
            <a href="todo.php?edit=<?php echo $row['id']; ?>">
                <button class="edit">Edit</button>
            </a>

            <!-- DELETE -->
            <form method="post" style="display:inline">

                <input type="hidden" name="id"
                       value="<?php echo $row['id']; ?>">

                <button type="submit" name="delete"
                        class="delete"
                        onclick="return confirm('Delete this task?')">
                    Delete
                </button>

            </form>
        </li>

    <?php
    }
    ?>

    </ul>

</div>

</body>
</html>



<!-- http://localhost/phpmyadmin/
CREATE DATABASE todo_db;

USE todo_db;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL
);

C:\xampp\htdocs\weblab\todo.php -->
