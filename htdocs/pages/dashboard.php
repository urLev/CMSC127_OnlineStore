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
        	<a href="reports.php">Reports</a>
        <?php endif; ?>

        <a class="right" href="/../phpFiles/logout.php">Log out</a>
    </div>

    <h1>Dashboard</h1>
</body>
</html>
