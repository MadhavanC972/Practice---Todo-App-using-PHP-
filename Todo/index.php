<?php

    $db = mysqli_connect("localhost","root","","leraning_php");

    if(!$db){
        die("Connection failed: " . mysqli_connect_error());
    }

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>


    <h3 style="text-align:center; padding-top:20px;">Todo List</h3>


    <div class="container p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">

                <div class="input-area p-5">
                    <form method="POST" action="index.php">
                        <input type="text" name="task" placeholder="Enter your task here" required />
                        <button class="btn" name="add">Add Task</button>
                    </form>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tasks</th>
                            <th>Status</th>

                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $task_data = "SELECT * FROM `task` ORDER BY `task_id` ASC";

                        $result = $db->query($task_data);

                        if($result->num_rows > 0):
                            while($row = $result->fetch_assoc()):

                            ?>

                        <tr>
                            <td><?= $row["task_id"] ?></td>
                            <td><?= $row["task"] ?></td>
                            <td><?= $row["status"] ?></td>

                        </tr>

                        <?php 
                        endwhile; 
                    else: ?>

                        <tr>
                            <td colspan="3">No records found</td>
                        </tr>

                        <?php endif; ?>







                    </tbody>
                </table>

            </div>
        </div>
    </div>




    // add_task.php

    <?php
if (isset($_POST['add'])) {
    if ($_POST['task'] != "") {
        $task = $_POST['task'];

        $addtasks = mysqli_query($db, 
            "INSERT INTO `task` VALUES('', '$task', 'Pending')")
            or
            die(mysqli_error($db));
        header('location:index.php');
    }
}
?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

</body>

</html>