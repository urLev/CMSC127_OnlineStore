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
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="productsList.php">Product List</a>

        <?php if (hasRole("Admin", "Employee")): ?>
            <a href="supplierList.php">Supplier List</a>
            <a href="categoryList.php">Category List</a>
            <a href="orderList.php">Order List</a>
        <?php endif; ?>

        <?php if (hasRole("Admin")): ?>
            <a href="adminDashboard.php">Admin Dashboard</a>
        <?php endif; ?>

        <a class="right" href="logout.php">Log out</a>
    </div>

    <div class="topnav">
        <a class = "active">Dashboard</a>
        <?php if (hasRole("Admin")): ?>
            <a href="adminDashboard.php">Admin Dashboard</a>
            <a href="userList.php">User List</a>
            <a href="supplierList.php">Supplier List</a>
        <? endif; ?>
            
        <a href = "categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <?php if(hasRole("Admin","Employee")): ?>
            <a href = "orderList.php">Order List</a>
        <? endif; ?>
    </div>

    <h1>Dashboard</h1>

        <button type="button" onclick="window.location.href='productsList.php'">Product List</button>

    <?php if (hasRole("Admin", "Employee")): ?>
        <button type="button" onclick="window.location.href='supplierList.php'">Supplier List</button>
        <button type="button" onclick="window.location.href='categoryList.php'">Category List</button>
        <button type="button" onclick="window.location.href='orderList.php'">Order List</button>
    <?php endif; ?>

</body>
</html>