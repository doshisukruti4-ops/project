<?php

include "db.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM task WHERE id = $id";

    if (mysqli_query($con, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error deleting task";
    }
}

?>