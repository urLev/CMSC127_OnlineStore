<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");

$message = "";
if (isset($_POST['submit'])) {
    if ($_FILES['sql_file']['error'] !== UPLOAD_ERR_OK) {
        $message = "Upload error code: " . $_FILES['sql_file']['error'];
    } else {
        $sql = file_get_contents($_FILES['sql_file']['tmp_name']);
        if (mysqli_multi_query($connection, $sql)) {
            do {
                if ($result = mysqli_store_result($connection)) {
                    mysqli_free_result($result);
                }
            } while (mysqli_next_result($connection));
            $message = "Database restored successfully!";
        } else {
            $message = "Error: " . mysqli_error($connection);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restore Database</title>
    <link rel="stylesheet" href="/../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fffdd1;
            color: #344E41;
            -webkit-font-smoothing: antialiased;
        }

        .topnav {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: #E4D5B4;
            border-bottom: 1px solid #D2B48C;
            padding: 0 24px;
            height: 68px;
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(52, 78, 65, 0.06);
        }

        .topnav a {
            color: #344E41;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 999px;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .topnav a:hover {
            background-color: #DAD7CD;
            color: #344E41;
        }

        .topnav a.active {
            background-color: #3A5A40;
            color: #F5F5DC;
        }

        .topnav a.right {
            margin-left: auto;
            border: 1.5px solid #9D825D;
            color: #674F2D;
            background-color: #F5F5DC;
        }

        .topnav a.right:hover {
            border-color: #3A5A40;
            color: #F5F5DC;
            background-color: #3A5A40;
        }

        .box {
            width: 100%;
            max-width: 600px;
            margin: 50px auto;
            border: 1.5px solid #5a3e36;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background: #fff;
        }

        h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        p.sub {
            color: #5a3e36;
            font-size: 14px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 15px;
        }

        .msg {
            margin-bottom: 18px;
            font-weight: 600;
            color: #344E41;
        }

        .file-input {
            margin-bottom: 20px;
            font-family: inherit;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid #4A2F24;
            font-family: inherit;
        }

        .btn-primary {
            background: #344E41;
            color: #fff;
        }

        .btn-outline {
            background: #fff;
            color: #4A2F24;
        }
    </style>
</head>
<body>
    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a class="active" href="adminDashboard.php">Admin Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a class="right" href="/../phpFiles/logout.php">Log out</a>
    </div>

    <div class="box">
        <h1>Restore Database</h1>
        <p class="sub">Upload a previously downloaded .sql backup file to recover your database.</p>

        <?php if ($message !== ""): ?>
            <p class="msg"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="sql_file" accept=".sql" class="file-input" required>
            <div class="actions">
                <button type="submit" name="submit" class="btn btn-primary">Upload &amp; Restore</button>
                <button type="button" class="btn btn-outline" onclick="window.location.href='adminDashboard.php'">Back</button>
            </div>
        </form>
    </div>
</body>
</html>
