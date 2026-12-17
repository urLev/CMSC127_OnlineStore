<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php"; 

    requireRole("Admin");

    //Read database
    $sql = "SELECT UserID, FirstName, LastName, Email,
            AddressID, ContactNumber, Role, DateCreated
        FROM `User`";
    $result = $connection -> query($sql);
?>



<!DOCTYPE html>
<html lang = "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src = "/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href = "dashboard.php">Dashboard</a>
        <a class = 'active'>User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a href="productList.php">Product List</a>
        <a href = "orderList.php">Order List</a>
        <a href = "reports.php">Reports</a>
    </div>

    <h2>User List</h2>

    <p>Number of Users: <?php echo $result -> num_rows;?></p>

    <div class = "modButUL">
        <button type = "button" onclick = "window.location.href = 'createUser.php'">
            Add User
        </button>
        <button type = "button" onclick = "toggleMode('modify')">
            Modify 
        </button>
        <button type = "button" onclick = "toggleMode('delete')">
            Delete
        </button>
    </div>

    <table id = "userTable">
        <tr>
            <th>User ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>AddressID</th>
            <th>Contact Number</th>
            <th>Role</th>
            <th>Date Created</th>
            <th class = 'Modify'>Action</th>
            <th class = 'Delete'>Action</th>
        </tr>
        <?php
            if ($result -> num_rows > 0){
                while ($row = $result -> fetch_assoc()){
                    $id = (int)$row['UserID'];
                    echo "<tr><td>" . $row["UserID"] . 
                    "</td><td>" . $row["FirstName"] . 
                    "</td><td>" . $row["LastName"] . 
                    "</td><td>" . $row["Email"] . 
                    "</td><td>" . $row["AddressID"] . 
                    "</td><td>" . $row["ContactNumber"] . 
                    "</td><td>" . $row["Role"] .
                    "</td><td>" . $row["DateCreated"] . 
                    "</td><td class = 'Modify'>" . 
                        "<button type = 'button' onclick = \"window.location.href='editUser.php?id=$id'\"> Edit </button>" . 
                    "</td><td class='Delete'>" . 
                        "<button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=user&id=$id'\">Delete</button>" . 
                    "</td></tr>";
                } 
            } else {
                echo "0 results";
            } 
            $connection -> close();
        ?>
    </table>
</body>
</html>
