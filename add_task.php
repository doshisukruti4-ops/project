<?php
include "db.php";
if(isset($_POST['add_task']))
    {
        $task_name=$_POST['task_name'];
        $sql="insert into task (task_name) values ('$task_name')";
        if(mysqli_query($con,$sql))
            {
                echo "task added successfully";
            }
            else
                {
                    echo " error:".mysqli_error($con);
                }
        
        }
?>
