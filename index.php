
     
<?php
include "db.php";

if (isset($_POST['add_task'])) {
    $task_name = $_POST['task_name'];
    $sql = "INSERT INTO task (task_name) VALUES ('$task_name')";
    mysqli_query($con, $sql);
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM task ORDER BY id DESC";
$result = mysqli_query($con, $sql);
if (!$result) {
    die(mysqli_error($con));
}
?>
<h2>My To-Do List</h2>
<link rel="stylesheet" href="style.css">
  <div class="container">
<form method="POST">
    <input type="text" name="task_name" placeholder="Enter your task" required>
    <button type="submit" name="add_task">Add Task</button>
</form>
<hr>
<h3>My Tasks</h3>
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['task_name'];
        echo " <center><a href='edit_task.php?id=".$row['id']."'>Edit</a>";
        echo " <a href='delete_task.php?id=".$row['id']."'>Delete</a>";
        echo "<br><br></center>";
    }
} else {
    echo "No Tasks Found!";
}
?>


