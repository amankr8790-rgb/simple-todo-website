<?php
session_start();

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];

    if (isset($_SESSION["tasks"][$id])) {
        $_SESSION["tasks"][$id]["done"] = !$_SESSION["tasks"][$id]["done"];
    }
}

header("Location: index.php");
exit();
?>