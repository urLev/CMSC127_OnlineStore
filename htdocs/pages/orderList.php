<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin", "Employee");

    $result = $connection->query("SELECT o.OrderID, o.OrderDate, o.TotalAmount, o.OrderStatus, u.FirstName, u.LastName FROM `Order` o JOIN `User` u ON o.UserID = u.UserID");
?>
<link rel="stylesheet" href="../style.css">
<h2>Order List</h2>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href = "categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a class = "active">Order List</a>
    </div>

<button onclick="window.location.href='dashboard.php'">Back</button>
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