<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/../style.css">
</head>
<body>

    <div class="topnav">
        <a class="active" href="adminDashboard.php">Admin Dashboard</a>]
        <a href = "dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a class="right" href="logout.php">Log out</a>
    </div>

    <h1>Admin Dashboard</h1>

        <hr style="margin: 30px 0; border: 1px solid #ddd;">
        
        <h3>Admin Database Tools</h3>
        
        <button type="button" style="background-color: #ffc107; color: black;" 
                onclick="window.location.href='/../phpFiles/backup.php'">
            Download Database Backup
        </button>
        
        <button type="button" style="background-color: #dc3545; color: white;" 
                onclick="window.location.href='/../phpFiles/restore.php'">
            Restore Database
        </button>

</body>
</html>