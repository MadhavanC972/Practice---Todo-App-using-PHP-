// add_task.php

<?php


    $db = mysqli_connect("localhost","root","","leraning_php");

    if(!$db){
        die("Connection failed: " . mysqli_connect_error());
    }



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