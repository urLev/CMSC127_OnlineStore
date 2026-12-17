<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/../style.css">
    <style>
        body {
            background: #fffdd1;
            color: #4a251d;
            font-family: Arial, sans-serif;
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
            margin-bottom: 6px;
        }

        p.sub {
            color: #5a3e36;
            font-size: 14px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 15px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid #4A2F24;
        }

        .btn-primary {
            background: #4A2F24;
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
        <a class="active" href="adminDashboard.php">Admin Dashboard</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a class="right" href="/../phpFiles/logout.php">Log out</a>
    </div>

    <div class="box">
        <h1>Admin Dashboard</h1>
        <p class="sub">Manage database backups and recovery below.</p>

        <h2>Admin Database Tools</h2>

        <div class="actions">
            <button type="button" class="btn btn-primary" onclick="window.location.href='backup.php'">
                Download Database Backup
            </button>
            <button type="button" class="btn btn-outline" onclick="window.location.href='restore.php'">
                Restore Database
            </button>
        </div>
    </div>
</body>
</html>
