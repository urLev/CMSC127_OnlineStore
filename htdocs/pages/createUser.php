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
    <title>Create User</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffdd1;
            color: #4a251d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .box {
            width: 100%;
            max-width: 480px;
            border: 1.5px solid #5a3e36;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background: #fff;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        p.sub {
            color: #5a3e36;
            font-size: 14px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 15px;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #5a3e36;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
            background: #fff;
            color: #4a251d;
        }

        .err {
            color: #b02a37;
            background: #fdecea;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            border-radius: 4px;
        }

        .ok {
            color: #146c43;
            background: #d1e7dd;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            border-radius: 4px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-outline {
            border: 1px solid #1d63dc;
            color: #1d63dc;
            background: #fff;
        }

        .btn-primary {
            border: 1px solid #1d63dc;
            background: #1d63dc;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Create Account</h1>
        <p class="sub">Fill in your personal information below.</p>

        <?php if ($error != ""): ?>
            <div class="err"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success != ""): ?>
            <div class="ok"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="createUser.php">
            <div class="field">
                <label for="FirstName">First Name</label>
                <input type="text" id="FirstName" name="FirstName" placeholder="Enter First Name" required>
            </div>

            <div class="field">
                <label for="LastName">Last Name</label>
                <input type="text" id="LastName" name="LastName" placeholder="Enter Last Name" required>
            </div>

            <div class="field">
                <label for="Email">Email</label>
                <input type="email" id="Email" name="Email" placeholder="Enter Email" required>
            </div>

            <div class="field">
                <label for="Password">Password</label>
                <input type="password" id="Password" name="Password" placeholder="Enter Password" required>
            </div>

            <div class="field">
                <label for="Role">Role</label>
                <select id="Role" name="Role" required>
                    <option value="">Select Role</option>
                    <option value="Customer">Customer</option>
                    <option value="Supplier">Supplier</option>
                </select>
            </div>

            <div class="actions">
                <a href="loginScreen.php" class="btn btn-outline">Back to Login</a>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </div>
        </form>
    </div>
</body>
</html>
