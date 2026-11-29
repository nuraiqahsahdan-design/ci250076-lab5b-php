<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$matric = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['matric'] ?? '')
    : ($_GET['matric'] ?? '');

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

$message = "";

$name = $user['name'];
$role = $user['role'];

// Update user information
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $role = $_POST['role'];

    if ($name === "" || !in_array($role, ['student', 'lecturer'], true)) {
        $message = "Please enter a valid name and role.";
    } else {

        $sql = "UPDATE users SET name = ?, role = ?
                WHERE matric = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $role,
            $matric
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: users.php");
            exit();
        } else {
            $message = "Update failed.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Update User</h2>

    <form method="POST" action="" class="form-card">

        Matric:
        <input type="text" name="matric"
               value="<?php echo htmlspecialchars($matric); ?>"
               readonly>
        <br><br>

        Name:
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($name); ?>"
               required>
        <br><br>

        Access Level:
        <select name="role" required>
            <option value="student"
                <?php if ($role == 'student') echo 'selected'; ?>>
                student
            </option>

            <option value="lecturer"
                <?php if ($role == 'lecturer') echo 'selected'; ?>>
                lecturer
            </option>
        </select>
        <br><br>

        <input type="submit" name="update" value="Update">

        <a href="users.php">Cancel</a>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

</body>
</html>