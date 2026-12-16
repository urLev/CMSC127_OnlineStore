<?php
session_start();
require_once __DIR__ . "/../config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["Email"]);
    $password = $_POST["Password"];

    $stmt = $connection->prepare("SELECT * FROM `User` WHERE Email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["Password"])) {
        session_regenerate_id(true);
        $_SESSION["UserID"] = $user["UserID"];
        $_SESSION["FirstName"] = $user["FirstName"];
        $_SESSION["Role"] = $user["Role"];
        header("Location: dashboard.php");
        exit();
    }
    
    $error = $user ? "Incorrect password." : "Account does not exist.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Screen</title>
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
            max-width: 650px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        p.sub {
            color: #5a3e36;
            font-size: 17px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 15px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .field {
            flex: 1;
        }

        label {
            display: block;
            font-size: 17px;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #5a3e36;
            font-size: 18px;
            outline: none;
        }

        .err {
            color: #b02a37;
            background: #fdecea;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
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
        <h1>Account Login</h1>
        <p class="sub">View and access your account info below.</p>

        <?php if ($error): ?>
            <div class="err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="loginScreen.php">
            <div class="row">
                <div class="field">
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="Email" placeholder="Enter Email" required>
                </div>

                <div class="field">
                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="Password" placeholder="Enter Password" required>
                </div>
            </div>

            <div class="actions">
                <a href="createUser.php" class="btn btn-outline">Create User</a>
                <button type="submit" class="btn btn-primary">Log in</button>
            </div>
        </form>
    </div>
</body>
</html>
