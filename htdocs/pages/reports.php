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
    <title>Business Reports</title>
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
            font-size: 1rem;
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

        h2 {
            font-weight: 800;
            padding: 10pt;
        }

        h3 {
            font-size: 18px;
            font-weight: 700;
            margin: 22px 0 8px;
            color: #344E41;
        }

        button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #E4D5B4;
            color: #344E41;
            font-size: 15px;
            font-weight: 700;
            padding: 12px 26px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            font-weight: 500;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #3A5A40;
            color: #F5F5DC;
            padding: 10px;
        }

        td {
            background-color: #FAF0E6;
            padding: 10px;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
            border: 1px solid #d9cbb8;
        }

        .print-header {
            display: none;
        }

        @media print {
            body {
                background: #ffffff;
                color: #000000;
                padding: 0;
            }

            .topnav,
            .no-print {
                display: none !important;
            }

            .box {
                max-width: 100%;
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
                background: #ffffff;
            }

            .print-header {
                display: block;
                text-align: center;
                margin-bottom: 25px;
                border-bottom: 2px solid #000;
                padding-bottom: 12px;
            }

            .print-header h1 {
                font-size: 22px;
                color: #000;
                margin-bottom: 4px;
            }

            .print-header p {
                font-size: 12px;
                color: #000;
            }

            h2, h3 {
                color: #000000;
                padding: 0;
                margin: 18px 0 8px;
            }

            .report-section {
                page-break-inside: avoid;
                margin-bottom: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 6px;
            }

            th, td {
                border: 1px solid #000000 !important;
                background-color: #ffffff !important;
                color: #000000 !important;
                padding: 6px 10px;
                text-align: left;
            }

            th {
                font-weight: bold;
                border-bottom: 2px solid #000000 !important;
            }
        }
    </style>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a class="active">Reports</a>
    </div>

    <div class="box">
        <h2>Business Reports</h2>

        <div class="no-print" style="padding: 0 10px 15px;">
            <button onclick="window.print()">Print / Save as PDF</button>
        </div>

        <div class="print-header">
            <h1>CMSC 127 Online Store — Business Report</h1>
            <p>Generated on <?= date('F j, Y') ?></p>
        </div>

        <div class="report-section">
            <h3>1. Revenue by Category</h3>
            <table>
                <tr>
                    <th>Category</th>
                    <th>Total Revenue (₱)</th>
                </tr>
                <?php if ($r1 && $r1->num_rows > 0): ?>
                    <?php while ($r = $r1->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['CategoryName']) ?></td>
                            <td>₱<?= number_format($r['TotalSales'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">No sales data available.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="report-section">
            <h3>2. Top 5 Best Customers</h3>
            <table>
                <tr>
                    <th>Customer Name</th>
                    <th>Total Orders</th>
                    <th>Total Spent (₱)</th>
                </tr>
                <?php if ($r2 && $r2->num_rows > 0): ?>
                    <?php while ($r = $r2->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['Customer']) ?></td>
                            <td><?= $r['TotalOrders'] ?></td>
                            <td>₱<?= number_format($r['TotalSpent'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No customer data available.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="report-section">
            <h3>3. Low Stock Alert</h3>
            <table>
                <tr>
                    <th>Product Name</th>
                    <th>Stocks Remaining</th>
                </tr>
                <?php if ($r3 && $r3->num_rows > 0): ?>
                    <?php while ($r = $r3->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['ProductName']) ?></td>
                            <td><?= $r['Stocks'] ?? $r['NumberStocks'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">All products are well-stocked.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

</body>
</html>
