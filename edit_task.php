<?php
include "db.php";

$id = (int)$_GET['id'];
$sql = "SELECT * FROM task WHERE id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Task not found");
}
?>
<form action="update_task.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="task_name"
           value="<?php echo $row['task_name']; ?>" required>
    <button type="submit" name="update_task">Update</button>
</form>