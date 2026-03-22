<?php

    if(isset($_POST['submit'])){

        include "db.php";
        session_start();

        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        

        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

        $result = mysqli_query($conn, $sql);

        if(!$result){
            echo "Error: {$conn->error}";
        }
        else{
            echo "Registration Done";
        }

         if (empty($password)) {
        die("Password cannot be empty");
    }

    }


    ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>

    <form action="register.php" method="POST">
        Name : <input type="text" name="name" required><br><br>
        Email : <input type="email" name="email" required><br><br>
        Password : <input type="password" name="password" required><br><br>
        <input type="submit" name="submit" value="register">
    </form>





</body>

</html>