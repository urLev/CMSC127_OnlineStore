<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin", "Employee", "Customer", "Supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/../style.css">
</head>
<body>
    <div class="topnav">
        <a class = "active">Dashboard</a>

        <?php if (hasRole("Admin")): ?>
            <a href="adminDashboard.php">Admin Dashboard</a>
            <a href="userList.php">User List</a>
            <a href="supplierList.php">Supplier List</a>
        <?php endif; ?>
            
        <a href = "categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>

        <?php if(hasRole("Admin","Employee")): ?>
            <a href = "orderList.php">Order List</a>
        <?php endif; ?>

        <a class="right" href="/../phpFiles/logout.php">Log out</a>
    </div>

    <h1>Dashboard</h1>

    <button type="button" onclick="window.location.href='productsList.php'">Product List</button>

    <?php if (hasRole("Admin", "Employee")): ?>
        <button type="button" onclick="window.location.href='supplierList.php'">Supplier List</button>
        <button type="button" onclick="window.location.href='categoryList.php'">Category List</button>
        <button type="button" onclick="window.location.href='orderList.php'">Order List</button>
    <?php endif; ?>

    <?php if (hasRole("Admin")): ?>
        <hr style="margin: 30px 0; border: 1px solid #ddd;">
        
        <h3>Admin Database Tools</h3>
        
        <button type="button" style="background-color: #ffc107; color: black;" onclick="window.location.href='backup.php'">
            Download Database Backup
        </button>
        
        <button type="button" style="background-color: #dc3545; color: white;" onclick="window.location.href='restore.php'">
            Restore Database
        </button>
    <?php endif; ?>

</body>
</html>
