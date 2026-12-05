<?php
require_once __DIR__ . "/../config.php";

// Delete user when Delete button is pressed
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["deleteUser"])) {

    $userID = (int) $_POST["UserID"];

    $sql = "DELETE FROM `User` WHERE UserID = ?";
    $stmt = $connection->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $userID);

        if ($stmt->execute()) {
            header("Location: userList.php?message=deleted");
            exit();
        } else {
            $deleteError = "Unable to delete user: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $deleteError = "SQL Error: " . $connection->error;
    }
}

// Retrieve users (do not display password hashes)
$sql = "SELECT UserID, FirstName, LastName, Email,
               AddressID, ContactNumber, Role, DateCreated
        FROM `User`";

$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List Screen</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h1>User List Screen</h1>

    <?php if (isset($_GET["message"]) && $_GET["message"] == "deleted"): ?>
        <p style="color: green;">User deleted successfully!</p>
    <?php endif; ?>

    <?php if (isset($deleteError)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($deleteError); ?>
        </p>
    <?php endif; ?>

    <?php if ($result): ?>

        <p>Total Users: <?php echo $result->num_rows; ?></p>

        <div class="modifyButtonsUL">
            <button type="button"
                onclick="window.location.href='createUser.php'">
                Add
            </button>
        </div>

        <?php if ($result->num_rows > 0): ?>

            <table>

                <thead>
                    <tr>
                        <?php
                        $fields = $result->fetch_fields();

                        foreach ($fields as $field) {
                            echo "<th>" . htmlspecialchars($field->name) . "</th>";
                        }
                        ?>

                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <?php foreach ($row as $value): ?>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $value === null ? "NULL" : (string)$value
                                    );
                                    ?>
                                </td>

                            <?php endforeach; ?>

                            <td>

                                <!-- Edit Button -->
                                <button type="button"
                                    onclick="window.location.href='editUser.php?id=<?php echo $row["UserID"]; ?>'">
                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <form method="POST"
                                    action="userList.php"
                                    style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this user?');">

                                    <input type="hidden"
                                        name="UserID"
                                        value="<?php echo $row["UserID"]; ?>">

                                    <button type="submit" name="deleteUser">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>No users found.</p>

        <?php endif; ?>

    <?php else: ?>

        <p>Database Error: <?php echo htmlspecialchars($connection->error); ?></p>

    <?php endif; ?>

</body>
</html>