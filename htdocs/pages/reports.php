<?php
// Reference: https://github.com/armourinfosec/Secure-PHP-Development/blob/586b887138a30c25fc459684c78dffe0a2296c17/Using-PHP-to-Access-MySQL/Working-with-Retrieved-Data-in-PHP.md
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin", "Employee");

$sql1 = "SELECT c.CategoryName, SUM(oi.TotalAmount) AS TotalSales 
         FROM `Category` c 
         JOIN `Product` p ON c.CategoryID = p.CategoryID 
         JOIN `OrderItems` oi ON p.ProductID = oi.ProductID 
         GROUP BY c.CategoryID 
         ORDER BY TotalSales DESC";
$r1 = $connection->query($sql1);

$sql2 = "SELECT CONCAT(FirstName, ' ', LastName) AS Customer, COUNT(OrderID) AS TotalOrders, SUM(TotalAmount) AS TotalSpent 
         FROM `User` u 
         JOIN `Order` o ON u.UserID = o.UserID 
         GROUP BY u.UserID 
         ORDER BY TotalSpent DESC 
         LIMIT 5";
$r2 = $connection->query($sql2);

$sql3 = "SELECT ProductName, NumberStocks 
         FROM `Product` 
         WHERE NumberStocks < 10 AND ProductStatus = 'Active' 
         ORDER BY NumberStocks ASC";
$r3 = $connection->query($sql3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link rel="stylesheet" href="/../style.css">
</head>
<body>
    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a class="active">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a class = "active">Reports</a>
    </div>

    <div class = "box">
        <h2>Business Reports</h2>
        
        <button onclick="window.print()" style="padding:10px; background:#333; color:white; border:none; cursor:pointer; margin-bottom:20px;"> Print / Save as PDF</button>

        <h3>1. Revenue by Category</h3>
        <table class = "adminTable">
            <tr><th>Category</th><th>Total Revenue (₱)</th></tr>
            <?php while($r = $r1->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($r['CategoryName']) ?></td><td>₱<?= number_format($r['TotalSales'], 2) ?></td></tr>
            <?php endwhile; ?>
        </table>

        <h3>2. Top 5 Best Customers</h3>
        <table class = "adminTable">
            <tr><th>Customer Name</th><th>Total Orders</th><th>Total Spent (₱)</th></tr>
            <?php while($r = $r2->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($r['Customer']) ?></td><td><?= $r['TotalOrders'] ?></td><td>₱<?= number_format($r['TotalSpent'], 2) ?></td></tr>
            <?php endwhile; ?>
        </table>

        <h3>3. Low Stock Alert</h3>
        <table class = "adminTable">
            <tr><th>Product Name</th><th>Stocks Remaining</th></tr>
            <?php while($r = $r3->fetch_assoc()): ?>
                <tr><td><?= htmlspecialchars($r['ProductName']) ?></td><td style="color:red; font-weight:bold;"><?= $r['NumberStocks'] ?></td></tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
