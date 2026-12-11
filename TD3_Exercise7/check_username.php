<?php

// TD 3 - Exercise 7

// Question 1: Describe the use case and explain what it brings to the user.
// Implemented by: ALLAOUA Mohammed

// Answer:
// When the user enters a username in the sign-up form, an AJAX request
// is sent to the server to check if the username already exists in the database.
// The result is displayed without reloading the page.
// This improves the user experience and saves time.


// Question 2 - PHP
// Implemented by: Mehdi ALLAOUA Mohammed

$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Connection failed.");
}

if (empty($_POST["username"])) {
    die("Enter a username.");
}

$username = mysqli_real_escape_string($conn, trim($_POST["username"]));

$query = "SELECT * FROM user_account WHERE username = '$username'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "Username already used.";
} else {
    echo "Username is available.";
}

$conn->close();
?>
