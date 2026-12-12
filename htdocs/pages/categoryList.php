<?php
require_once __DIR__ . "/../config.php";
$result = $connection->query("SELECT * FROM `Category`");
?>
<!DOCTYPE html>
<html>
<head><title>Category List</title><link rel="stylesheet" href="../style.css"></head>
<body>
    <h1>Category List</h1>
    <button onclick="window.location.href='dashboard.php'">Back to Dashboard</button>
    <table>
        <tr><th>ID</th><th>Category Name</th><th>Description</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['CategoryID'] ?></td>
            <td><?= htmlspecialchars($row['CategoryName']) ?></td>
            <td><?= htmlspecialchars($row['Description']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
