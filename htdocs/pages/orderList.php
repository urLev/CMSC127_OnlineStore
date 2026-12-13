<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin", "Employee");

    $result = $connection->query("SELECT o.OrderID, o.OrderDate, o.TotalAmount, o.OrderStatus, u.FirstName, u.LastName FROM `Order` o JOIN `User` u ON o.UserID = u.UserID");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href = "categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a class = "active">Order List</a>
    </div>

    <h2>Order List</h2>

    <table>
        <tr><th>ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr>
        <?php while($r = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $r['OrderID'] ?></td>
            <td><?= $r['FirstName'] . ' ' . $r['LastName'] ?></td>
            <td><?= $r['OrderDate'] ?></td>
            <td>₱<?= number_format($r['TotalAmount'], 2) ?></td>
            <td><?= $r['OrderStatus'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>