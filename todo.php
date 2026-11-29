
<?php
$file = "tasks.json";

$tasks = file_exists($file)
    ? json_decode(file_get_contents($file), true)
    : [];

if (!is_array($tasks)) {
    $tasks = [];
}

function saveTasks($tasks, $file) {
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
}

// Add Task
if (isset($_POST['add'])) {
    $task = trim($_POST['task']);

    if ($task != "") {
        $tasks[] = [
            "name" => $task,
            "done" => false
        ];
        saveTasks($tasks, $file);
    }

    header("Location: todo.php");
    exit();
}

// Edit Task
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];

    if (isset($tasks[$id])) {
        $tasks[$id]['name'] = trim($_POST['task']);
        saveTasks($tasks, $file);
    }

    header("Location: todo.php");
    exit();
}

// Mark as Done / Undo
if (isset($_GET['done'])) {
    $id = (int)$_GET['done'];

    if (isset($tasks[$id])) {
        $tasks[$id]['done'] = !$tasks[$id]['done'];
        saveTasks($tasks, $file);
    }

    header("Location: todo.php");
    exit();
}

// Delete Task
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if (isset($tasks[$id])) {
        unset($tasks[$id]);
        $tasks = array_values($tasks);
        saveTasks($tasks, $file);
    }

    header("Location: todo.php");
    exit();
}

// Get task for editing
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : -1;
$editTask = ($editId >= 0 && isset($tasks[$editId]))
    ? $tasks[$editId]['name']
    : "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP To-Do List</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            text-align: center;
        }

        .container {
            background: white;
            width: 600px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            padding: 10px;
            width: 60%;
        }

        button {
            padding: 10px 15px;
            cursor: pointer;
            background: green;
            color: white;
            border: none;
        }

        table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        a {
            text-decoration: none;
            margin: 3px;
        }

        .done {
            text-decoration: line-through;
            color: green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>PHP To-Do List</h2>

    <form method="post" action="todo.php">
        <input type="text" name="task"
            placeholder="Enter your task"
            value="<?php echo htmlspecialchars($editTask); ?>"
            required>

        <?php if ($editId >= 0 && isset($tasks[$editId])) { ?>

            <input type="hidden" name="id"
                value="<?php echo $editId; ?>">

            <button type="submit" name="update">Update</button>

        <?php } else { ?>

            <button type="submit" name="add">Add</button>

        <?php } ?>
    </form>

    <table>
        <tr>
            <th>Task</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($tasks as $id => $task) { ?>

        <tr>
            <td class="<?php echo $task['done'] ? 'done' : ''; ?>">
                <?php echo htmlspecialchars($task['name']); ?>
            </td>

            <td>
                <?php echo $task['done'] ? 'Completed' : 'Pending'; ?>
            </td>

            <td>
                <a href="todo.php?done=<?php echo $id; ?>">
                    <?php echo $task['done'] ? 'Undo' : 'Done'; ?>
                </a>

                <a href="todo.php?edit=<?php echo $id; ?>">
                    Edit
                </a>

                <a href="todo.php?delete=<?php echo $id; ?>"
                   onclick="return confirm('Delete this task?')">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
