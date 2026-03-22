<?php

$server = "localhost";
$username = "root";
$password = "";
$dbname = "blogs";


$conn = mysqli_connect($server, $username, $password, $dbname);

if(!$conn){
    echo 'Error : {$conn->error}';
}

?>