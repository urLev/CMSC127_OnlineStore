<?php
session_start();

require_once __DIR__ . "/../config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["Email"]);
    $password = $_POST["Password"];

    // Find user by email
    $sql = "SELECT * FROM `User` WHERE Email = ? LIMIT 1";
    $stmt = $connection->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $connection->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Check password
        if (password_verify($password, $user["Password"])) {

            // Login successful
            session_regenerate_id(true);

            $_SESSION["UserID"] = $user["UserID"];
            $_SESSION["FirstName"] = $user["FirstName"];
            $_SESSION["Role"] = $user["Role"];

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Incorrect password. Password verification failed.";

        }

    } else {

        $error = "Account does not exist.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Screen</title>
</head>

<body>

    <h2>Login</h2>

    <?php if ($error != ""): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="loginScreen.php">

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

        <button type="submit">Log in</button>

    </form>

    <br>

    <a href="createUser.php">Create User</a>

</body>
</html>