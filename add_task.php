<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task = trim($_POST["task"]);

    if ($task != "") {
        $_SESSION["tasks"][] = [
            "name" => $task,
            "done" => false
        ];
    }
}

header("Location: index.php");
exit();
?>