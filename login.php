<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    // find user by matric number
    $sql = "SELECT * FROM users WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // verify password
    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // go to users page
        header("Location: users.php");
        exit();

    } else {
        $error = "Invalid username or password, try login again.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Login</h2>

    <form method="POST" action="" class="form-card">

        Matric:
        <input type="text" name="matric" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="login" value="Login">

        <p class="register-link">
            <a href="register.php">Register</a> here if you have not.
        </p>

    </form>

</body>
</html>