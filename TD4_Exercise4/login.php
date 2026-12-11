<!DOCTYPE html>

<!--
TD 4 - Exercise 4
Login Form
Implemented by: Arij Raouf
-->

<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <form action="check_login.php" method="POST">

        <label>Username:</label>
        <input type="text" name="username" required>
        <br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br>

        <input type="submit" value="Login">

    </form>

</body>
</html>
