<?php
require_once __DIR__ . "/../config.php";
$result = $connection->query("SELECT o.OrderID, o.OrderDate, o.TotalAmount, o.OrderStatus, u.FirstName, u.LastName FROM `Order` o JOIN `User` u ON o.UserID = u.UserID");
?>
<link rel="stylesheet" href="../style.css">
<h2>Order List</h2>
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

