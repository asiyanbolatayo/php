<?php

// STEP 1: Read tasks from file
$tasks = file_exists("tasks.txt") 
? file("tasks.txt", FILE_IGNORE_NEW_LINES) 
: [];


// STEP 2: ADD NEW TASK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])) {
    $task = trim($_POST["task"]);
    
    if (!empty($task)) {
        file_put_contents("tasks.txt", $task . PHP_EOL, FILE_APPEND);
        header("Location: index.php");
        exit();
    }
}

// STEP 3: DELETE TASK
if (isset($_GET["delete"])) {
    $deleteIndex = $_GET["delete"];
    
    if (isset($tasks[$deleteIndex])) {
        unset($tasks[$deleteIndex]);

        // Rewrite file with remaining tasks
        file_put_contents("tasks.txt", implode(PHP_EOL, $tasks) . PHP_EOL);
        header("Location: index.php");
        exit();
    }
}
?>

<h2>My TO-DO List</h2>

<!-- ADD TASK FORM -->
<form method="POST">
    <input type="text" name="task" placeholder="New task">
    <button type="submit">Add Task</button>
</form>

<!-- DISPLAY TASKS -->
<ul>
    <?php foreach ($tasks as $index => $task): ?>
        <li>
            <?php echo htmlspecialchars($task); ?>
            <a href="?delete=<?php echo $index; ?>" style="color:red;">Delete</a>
        </li>
    <?php endforeach; ?>
</ul>