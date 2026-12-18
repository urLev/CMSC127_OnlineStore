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
            font-size: 14px;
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
            place-items: center;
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
            font-weight: bold;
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
        <h1 style="font-weight:999;">Admin Dashboard</h1>
        <p class="sub">Manage database backups and recovery below.</p>

        <h2 style="font-weight:999;">Admin Database Tools</h2>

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
