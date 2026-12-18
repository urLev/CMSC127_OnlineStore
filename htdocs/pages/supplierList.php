<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql = "SELECT s.SupplierID, s.CompanyName, s.ContactPerson, s.PhoneNumber, s.Email, u.FirstName, u.LastName
        FROM `Supplier` s
        JOIN `User` u ON s.UserID = u.UserID";

if ($search !== "") {
    $sql .= " WHERE s.SupplierID LIKE ?
              OR s.CompanyName LIKE ?
              OR s.ContactPerson LIKE ?
              OR s.PhoneNumber LIKE ?
              OR s.Email LIKE ?
              OR u.FirstName LIKE ?
              OR u.LastName LIKE ?";
}

$stmt = $connection->prepare($sql);

if ($search !== "") {
    $like = "%{$search}%";
    $stmt->bind_param("sssssss", $like, $like, $like, $like, $like, $like, $like);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a class="active">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a href="reports.php">Reports</a>
    </div>

    <div class="box">
        <h2>Supplier List</h2>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search for suppliers"
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            
            <button type="button" onclick="window.location.href='supplierList.php'">
                Clear
            </button>
        </form>

        <p class="sub">Number of Suppliers: <?= $result->num_rows ?></p>

        <div class="modButUL">
            <button type="button" onclick="window.location.href='createSupplier.php'">Add Supplier</button>
            <button type="button" onclick="toggleMode('modify', 'supplierTable')">Modify</button>
            <button type="button" onclick="toggleMode('delete', 'supplierTable')">Delete</button>
        </div>

        <table class = "adminTable" id="supplierTable">
            <tr>
                <th>Supplier ID</th>
                <th>Company Name</th>
                <th>Contact Person</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Account Owner</th>
                <th class="Modify">Action</th>
                <th class="Delete">Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $id = (int)$row["SupplierID"];
                    echo "<tr>
                        <td>{$row['SupplierID']}</td>
                        <td>" . htmlspecialchars($row["CompanyName"]) . "</td>
                        <td>" . htmlspecialchars($row["ContactPerson"]) . "</td>
                        <td>" . htmlspecialchars($row["PhoneNumber"]) . "</td>
                        <td>" . htmlspecialchars($row["Email"]) . "</td>
                        <td>" . htmlspecialchars($row["FirstName"] . " " . $row["LastName"]) . "</td>
                        <td class='Modify'>
                            <button type='button' onclick=\"window.location.href='editSupplier.php?id=$id'\">Edit</button>
                        </td>
                        <td class='Delete'>
                            <button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=supplier&id=$id'\">Delete</button>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>0 results</td></tr>";
            }
            $connection->close();
            ?>
        </table>
    </div>

</body>
</html>
