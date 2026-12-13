<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    $error = "";
    $success = "";

    // Get UserID from URL
    if (!isset($_GET["id"])) {
        die("No User ID provided.");
    }

    $userID = (int) $_GET["id"];

    // Update user when form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $firstName = trim($_POST["FirstName"]);
        $lastName = trim($_POST["LastName"]);
        $email = trim($_POST["Email"]);
        $contactNumber = trim($_POST["ContactNumber"]);
        $role = $_POST["Role"];

        // Check if another user already uses this email
        $checkSql = "SELECT UserID FROM `User`
                    WHERE Email = ? AND UserID != ?";

        $checkStmt = $connection->prepare($checkSql);
        $checkStmt->bind_param("si", $email, $userID);
        $checkStmt->execute();

        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {

            $error = "Another user already uses this email.";

        } else {

            $sql = "UPDATE `User`
                    SET FirstName = ?,
                        LastName = ?,
                        Email = ?,
                        ContactNumber = ?,
                        Role = ?
                    WHERE UserID = ?";

            $stmt = $connection->prepare($sql);

            if ($stmt) {

                $stmt->bind_param(
                    "sssssi",
                    $firstName,
                    $lastName,
                    $email,
                    $contactNumber,
                    $role,
                    $userID
                );

                if ($stmt->execute()) {
                    header("Location: userList.php?message=updated");
                    exit();
                } else {
                    $error = "Update failed: " . $stmt->error;
                }

                $stmt->close();

            } else {
                $error = "SQL Error: " . $connection->error;
            }
        }

        $checkStmt->close();
    }

    // Retrieve selected user
    $sql = "SELECT * FROM `User` WHERE UserID = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    if (!$user) {
        die("User not found.");
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h1>Edit User</h1>

    <?php if ($error != ""): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="editUser.php?id=<?php echo $userID; ?>">

        <label for="FirstName">First Name</label>
        <input type="text" id="FirstName" name="FirstName"
            value="<?php echo htmlspecialchars($user["FirstName"]); ?>"
            required>
        <br><br>

        <label for="LastName">Last Name</label>
        <input type="text" id="LastName" name="LastName"
            value="<?php echo htmlspecialchars($user["LastName"]); ?>"
            required>
        <br><br>

        <label for="Email">Email</label>
        <input type="email" id="Email" name="Email"
            value="<?php echo htmlspecialchars($user["Email"]); ?>"
            required>
        <br><br>

        <label for="ContactNumber">Contact Number</label>
        <input type="text" id="ContactNumber" name="ContactNumber"
            value="<?php echo htmlspecialchars($user["ContactNumber"] ?? ""); ?>">
        <br><br>

        <label for="Role">Role</label>

        <select id="Role" name="Role" required>

            <option value="Customer"
                <?php echo ($user["Role"] == "Customer") ? "selected" : ""; ?>>
                Customer
            </option>

            <option value="Supplier"
                <?php echo ($user["Role"] == "Supplier") ? "selected" : ""; ?>>
                Supplier
            </option>


            <?php if (hasRole("Admin","Employee")): ?>
                <option value = "Employee"
                    <?php echo ($user["Role"] == "Employee") ? "selected" : ""; ?>>
                    Employee
                </option>
            <?php endif; ?>

            <?php if (hasRole("Admin")): ?>
                <option value = "Admin"
                    <?php echo ($user["Role"] == "Admin") ? "selected" : ""; ?>>
                    Admin
                </option>
            <?php endif; ?>

        </select>

        <br><br>

        <button type="submit">Save Changes</button>

        <button type="button"
            onclick="window.location.href='userList.php'">
            Cancel
        </button>

    </form>

</body>
</html>