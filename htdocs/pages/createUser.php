<?php
require_once __DIR__ . "/../config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $firstName = trim($_POST["FirstName"]);
    $lastName = trim($_POST["LastName"]);
    $email = trim($_POST["Email"]);
    $password = $_POST["Password"];
    $role = $_POST["Role"];

    // Check if email already exists
    $checkSql = "SELECT UserID FROM `User` WHERE Email = ?";
    $checkStmt = $connection->prepare($checkSql);

    if (!$checkStmt) {
        $error = "SQL Error: " . $connection->error;
    } else {

        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();

        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {

            $error = "An account with this email already exists.";

        } else {

            // Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user
            $sql = "INSERT INTO `User`
                    (FirstName, LastName, Email, Password,
                     AddressID, ContactNumber, Role, DateCreated)
                    VALUES (?, ?, ?, ?, NULL, NULL, ?, NOW())";

            $stmt = $connection->prepare($sql);

            if ($stmt) {

                $stmt->bind_param(
                    "sssss",
                    $firstName,
                    $lastName,
                    $email,
                    $hashedPassword,
                    $role
                );

                if ($stmt->execute()) {
                    $success = "Account created successfully! You can now log in.";
                } else {
                    $error = "Error creating account: " . $stmt->error;
                }

                $stmt->close();

            } else {
                $error = "SQL Error: " . $connection->error;
            }
        }

        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
</head>

<body>

    <h2>Create Account</h2>

    <?php if ($error != ""): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <p style="color: green;">
            <?php echo htmlspecialchars($success); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="createUser.php">

        <label for="FirstName">First Name</label>
        <input
            type="text"
            id="FirstName"
            name="FirstName"
            placeholder="Enter First Name"
            required
        >

        <br><br>

        <label for="LastName">Last Name</label>
        <input
            type="text"
            id="LastName"
            name="LastName"
            placeholder="Enter Last Name"
            required
        >

        <br><br>

        <label for="Email">Email</label>
        <input
            type="email"
            id="Email"
            name="Email"
            placeholder="Enter Email"
            required
        >

        <br><br>

        <label for="Password">Password</label>
        <input
            type="password"
            id="Password"
            name="Password"
            placeholder="Enter Password"
            required
        >

        <br><br>

        <label for="Role">Role</label>
        <select id="Role" name="Role" required>
            <option value="">Select Role</option>
            <option value="Customer">Customer</option>
            <option value="Supplier">Supplier</option>
        </select>

        <br><br>

        <button type="submit">Create Account</button>

    </form>

    <br>

    <a href="loginScreen.php">Back to Login</a>

</body>
</html>
