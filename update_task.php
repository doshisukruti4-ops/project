<?php
include "db.php";

if (isset($_POST['update_task'])) {
    $id = (int)$_POST['id'];
    $task_name = $_POST['task_name'];

    $sql = "UPDATE task SET task_name = '$task_name' WHERE id = $id";

    if (mysqli_query($con, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo mysqli_error($con);
    }
}
?>
