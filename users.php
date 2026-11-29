<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Users Management</h2>

    <table border="1">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($row['matric']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>

            <!-- Update action -->
            <td>
                <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                    Update
                </a>
            </td>

            <!-- Delete action -->
            <td>
                <form method="POST" action="delete.php"
                    onsubmit="return confirm('Are you sure you want to delete this user?');">

                    <input type="hidden" name="matric"
                        value="<?php echo htmlspecialchars($row['matric']); ?>">

                    <button type="submit">Delete</button>

                </form>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

    <br>
    <a href="logout.php" class="logout">Logout</a>

</body>
</html>