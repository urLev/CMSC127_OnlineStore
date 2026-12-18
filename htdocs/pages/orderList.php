<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin", "Employee");

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql = "SELECT o.OrderID, o.OrderDate, o.TotalAmount, o.OrderStatus, u.FirstName, u.LastName
        FROM `Order` o
        JOIN `User` u ON o.UserID = u.UserID";

if ($search !== "") {
    $sql .= " WHERE o.OrderID LIKE ?
              OR o.OrderDate LIKE ?
              OR o.TotalAmount LIKE ?
              OR o.OrderStatus LIKE ?
              OR u.FirstName LIKE ?
              OR u.LastName LIKE ?";
}

$stmt = $connection->prepare($sql);

if ($search !== "") {
    $like = "%{$search}%";
    $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order List Screen</title>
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

        .sub {
            padding: 5px;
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

        h1 {
            font-weight: 999;
        }

        h2 {
            font-weight: 999;
            padding: 10pt;
        }

        button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #E4D5B4;
            color: #344E41;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            padding: 12px 26px;
            border-radius: 999px;
            cursor: pointer;
        }

        table {
            font-weight: 500;
            display: table;
            box-sizing: border-box;
            border-collapse: collapse;
            text-indent: initial;
            unicode-bidi: isolate;
            border-spacing: 2px;
            width: 100%;
        }

        th {
            background-color: #3A5A40;
        }

        td {
            background-color: #FAF0E6;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
            padding: 10px;
        }

        input[type="text" i] {
            padding-block: 10px;
            padding-inline: 10px;
            font-size: 1rem;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 5px 10px;
        }
    </style>
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a class="active">Order List</a>
        <a href="reports.php">Reports</a>
    </div>

    <div class="box">
        <h2>Order List</h2>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search for orders"
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>

            <button type="button" onclick="window.location.href='orderList.php'">
                Clear
            </button>
        </form>

        <p class="sub">Number of Orders: <?= $result->num_rows ?></p>

        <div class="modButUL">
            <button type="button" onclick="toggleMode('modify', 'orderTable')">Modify</button>
            <button type="button" onclick="toggleMode('delete', 'orderTable')">Delete</button>
        </div>

        <table class="adminTable" id="orderTable">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th class="Modify">Action</th>
                <th class="Delete">Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($r = $result->fetch_assoc()) {
                    $id = (int)$r["OrderID"];
                    echo "<tr>
                        <td>{$r['OrderID']}</td>
                        <td>" . htmlspecialchars($r['FirstName'] . ' ' . $r['LastName']) . "</td>
                        <td>{$r['OrderDate']}</td>
                        <td>₱" . number_format($r['TotalAmount'], 2) . "</td>
                        <td>" . htmlspecialchars($r['OrderStatus']) . "</td>
                        <td class='Modify'>
                            <button type='button' onclick=\"window.location.href='editOrder.php?id=$id'\">Edit</button>
                        </td>
                        <td class='Delete'>
                            <button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=order&id=$id'\">Delete</button>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>0 results</td></tr>";
            }
            $connection->close();
            ?>
        </table>
    </div>

</body>
</html>
