
<?php 

    session_start();
    session_destroy();
    include 'db.php';

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
    } else{
        echo "Welcome to {$_SESSION['user_name']} Great Krikalan Magic Show <a href='logout.php'>Logout</a>";
    }

?>