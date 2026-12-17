<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin", "Employee");

$sql = "SELECT o.OrderID, o.OrderDate, o.TotalAmount, o.OrderStatus, u.FirstName, u.LastName
        FROM `Order` o
        JOIN `User` u ON o.UserID = u.UserID";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <style>
        body {
            background: #fffdd1;
            color: #4a251d;
        }

        .box {
            max-width: 1200px;
            margin: 30px auto;
            padding: 25px;
            background: #fff;
            border: 1.5px solid #5a3e36;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        h2 {
            font-size: 26px;
            margin-bottom: 6px;
        }

        p.sub {
            color: #5a3e36;
            font-size: 14px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e6e6e6;
        }

        th {
            background: #4A2F24;
            color: #fff8e7;
            border-color: #2b140a;
        }

        td {
            border-color: #d9cbb8;
        }

        tr:nth-child(even) {
            background: #f7f4ec;
        }
    </style>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productList.php">Product List</a>
        <a class="active">Order List</a>
    </div>

    <div class="box">
        <h2>Order List</h2>
        <p class="sub">Number of Orders: <?= $result->num_rows ?></p>

        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            <?php while ($r = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $r['OrderID'] ?></td>
                <td><?= htmlspecialchars($r['FirstName'] . ' ' . $r['LastName']) ?></td>
                <td><?= $r['OrderDate'] ?></td>
                <td>₱<?= number_format($r['TotalAmount'], 2) ?></td>
                <td><?= htmlspecialchars($r['OrderStatus']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>
</html>
