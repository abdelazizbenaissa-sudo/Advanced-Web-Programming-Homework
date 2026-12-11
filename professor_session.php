<?php

// TD 4 - Exercise 5
// Implemented by: Meridj Abderhmane(Q03 + Q04.a + Q04.b + Q04.c) + Arij Raouf (Q1 + Q2)

//Q01
session_start();


//Q02
if (!isset($_SESSION["user_id"]) ||
    !isset($_SESSION["username"]) ||
    !isset($_SESSION["role"])) {

    //Q04.a
    header("Location: login.php");
    exit();
}


//Q03
if ($_SESSION["role"] != "prof") {

    //Q04.b
    if ($_SESSION["role"] == "student") {
        header("Location: student.php");
    }
    else if ($_SESSION["role"] == "admin") {
        header("Location: admin.php");
    }
    else {
        header("Location: login.php");
    }

    exit();
}


//Q04.c
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

    <h1>Professor Session Page</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>

</body>
</html>
