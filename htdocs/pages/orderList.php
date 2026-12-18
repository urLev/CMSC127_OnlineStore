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
            <button onclick="toggleMode('modify', 'orderTable')">Modify</button>
            <button onclick="toggleMode('delete', 'orderTable')">Delete</button>
        </div>

        <table class = "adminTable" id = "orderTable">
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
