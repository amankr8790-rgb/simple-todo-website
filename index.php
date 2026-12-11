<?php
session_start();

if (!isset($_SESSION["tasks"])) {
    $_SESSION["tasks"] = [];
}

$tasks = $_SESSION["tasks"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My To-Do List</h1>
            <p>Organise your daily tasks in one place.</p>
        </header>

        <form action="add_task.php" method="POST" class="task-form" id="taskForm">
            <input type="text" name="task" id="taskInput" placeholder="Enter a new task..." required>
            <button type="submit">Add Task</button>
        </form>

        <div class="task-area">
            <h2>My Tasks</h2>

            <?php if (count($tasks) == 0) { ?>
                <p class="empty">No tasks yet. Add your first task!</p>
            <?php } else { ?>
                <ul class="task-list">
                    <?php foreach ($tasks as $id => $task) { ?>
                        <li class="<?php echo $task['done'] ? 'completed' : ''; ?>">
                            <span><?php echo htmlspecialchars($task['name']); ?></span>
                            <div class="actions">
                                <a class="done-btn" href="toggle_task.php?id=<?php echo $id; ?>">
                                    <?php echo $task['done'] ? 'Undo' : 'Done'; ?>
                                </a>
                                <a class="delete-btn" href="delete_task.php?id=<?php echo $id; ?>"
                                   onclick="return confirm('Delete this task?');">Delete</a>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>

        <footer>
            <p>Simple To-Do List Website | Student Project</p>
        </footer>
    </div>
    <script src="script.js"></script>
</body>
</html>