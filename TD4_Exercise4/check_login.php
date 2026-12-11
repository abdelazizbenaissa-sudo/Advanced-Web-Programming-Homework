<?php

// TD 4 - Exercise 4
// Implemented by: Benaissa Abdelaziz

//Q01
$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Connection failed.");
}


//Q02
$username = mysqli_real_escape_string($conn, $_POST["username"]);
$password = $_POST["password"];


//Q03
$query = "SELECT * FROM user_account WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);


    //Q04
    if (password_verify($password, $user["password"])) {


        //Q05
        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] == "student") {
            header("Location: student.php");
        }
        else if ($user["role"] == "prof") {
            header("Location: professor.php");
        }
        else if ($user["role"] == "admin") {
            header("Location: admin.php");
        }

        exit();


    //Q06
    } else {
        echo "Incorrect password.";
    }

} else {
    echo "Username not found.";
}

$conn->close();
?>
