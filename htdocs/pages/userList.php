<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");

$sql = "SELECT UserID, FirstName, LastName, Email, AddressID, ContactNumber, Role, DateCreated FROM `User`";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src="/../functions.js"></script>
    <style>
        body {
            background: #fffdd1;
            color: #4a251d;
        }

        .box {
            max-width: 1200px;
            margin: 30px auto;
            border: 1.5px solid #5a3e36;
            border-radius: 12px;
            padding: 25px;
            background: #fff;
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
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 12px;
        }

        .modButUL {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 15px;
        }

        .modButUL button {
            padding: 8px 16px;
            border: 1px solid #4A2F24;
            border-radius: 4px;
            background: #4A2F24;
            color: #ffffff;
            cursor: pointer;
        }
        
        .modButUL button:hover {
            background: #331f17;
        }        

        th {
            background-color: #4A2F24;
            color: #fff8e7;
            border-color: #2b140a;
        }

        td {
            border-color: #d9cbb8;
        }

        tr:nth-child(even) {
            background-color: #f7f4ec;
        }
    </style>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a class="active">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productList.php">Product List</a>
        <a href="orderList.php">Order List</a>
    </div>

    <div class="box">
        <h2>User List</h2>
        <p class="sub">Number of Users: <?= $result->num_rows ?></p>

        <div class="modButUL">
            <button type="button" onclick="window.location.href='createUser.php'">Add User</button>
            <button type="button" onclick="toggleMode('modify')">Modify</button>
            <button type="button" onclick="toggleMode('delete')">Delete</button>
        </div>

        <table id="userTable">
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
