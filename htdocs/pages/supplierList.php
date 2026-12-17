<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin");

$sql = "SELECT s.SupplierID, s.CompanyName, s.ContactPerson, s.PhoneNumber, s.Email, u.FirstName, u.LastName
        FROM `Supplier` s
        JOIN `User` u ON s.UserID = u.UserID";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier List Screen</title>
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
        <a href="userList.php">User List</a>
        <a class="active">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productList.php">Product List</a>
        <a href="orderList.php">Order List</a>
    </div>

    <div class="box">
        <h2>Supplier List</h2>
        <p class="sub">Number of Suppliers: <?= $result->num_rows ?></p>

        <div class="modButUL">
            <button type="button" onclick="window.location.href='createSupplier.php'">Add Supplier</button>
            <button type="button" onclick="toggleMode('modify', 'supplierTable')">Modify</button>
            <button type="button" onclick="toggleMode('delete', 'supplierTable')">Delete</button>
        </div>

        <table id="supplierTable">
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
