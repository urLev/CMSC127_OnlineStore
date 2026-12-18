<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql = "SELECT UserID, FirstName, LastName, Email, AddressID, ContactNumber, Role, DateCreated FROM `User`";

if ($search !== "") {
    $sql .= " WHERE UserID LIKE ?
              OR FirstName LIKE ?
              OR LastName LIKE ?
              OR Email LIKE ?
              OR AddressID LIKE ?
              OR ContactNumber LIKE ?
              OR Role LIKE ?
              OR DateCreated LIKE ?";
}

$stmt = $connection->prepare($sql);


if ($search !== "") {
    $like = "%{$search}%";
    $stmt->bind_param("ssssssss", $like, $like, $like, $like, $like, $like, $like, $like);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a class="active">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href="orderList.php">Order List</a>
        <a href="reports.php">Reports</a>
    </div>

    <div class="box">
        <h2>User List</h2>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search for users"
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            
            <button type="button" onclick="window.location.href='userList.php'">
                Clear
            </button>
        </form>

        <p class="sub">Number of Users: <?= $result->num_rows ?></p>

        <div class="modButUL">
            <button onclick="toggleMode('modify', 'userTable')">Modify</button>
            <button onclick="toggleMode('delete', 'userTable')">Delete</button>
        </div>

        <table class = "adminTable" id="userTable">
            <tr>
                <th>User ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>AddressID</th>
                <th>Contact Number</th>
                <th>Role</th>
                <th>Date Created</th>
                <th class="Modify">Action</th>
                <th class="Delete">Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $id = (int)$row["UserID"];
                    echo "<tr>
                        <td>{$row['UserID']}</td>
                        <td>{$row['FirstName']}</td>
                        <td>{$row['LastName']}</td>
                        <td>{$row['Email']}</td>
                        <td>{$row['AddressID']}</td>
                        <td>{$row['ContactNumber']}</td>
                        <td>{$row['Role']}</td>
                        <td>{$row['DateCreated']}</td>
                        <td class='Modify'>
                            <button type='button' onclick=\"window.location.href='editUser.php?id=$id'\">Edit</button>
                        </td>
                        <td class='Delete'>
                            <button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=user&id=$id'\">Delete</button>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='10'>0 results</td></tr>";
            }
            $connection->close();
            ?>
        </table>
    </div>

</body>
</html>
