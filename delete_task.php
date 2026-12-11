<?php
session_start();

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];

    if (isset($_SESSION["tasks"][$id])) {
        unset($_SESSION["tasks"][$id]);
        $_SESSION["tasks"] = array_values($_SESSION["tasks"]);
    }
}

header("Location: index.php");
exit();
?>