<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php"; 

    $search = isset($_GET['search']) ? trim($_GET['search']) : "";

    requireRole("Admin", "Employee", "Customer", "Supplier");
    $sql = "SELECT * FROM `Category`";

    if ($search !== "") {
    $sql .= " WHERE CategoryID LIKE ?
              OR CategoryName LIKE ?
              OR Description LIKE ?";
}

    $stmt = $connection->prepare($sql);


    if ($search !== "") {
        $like = "%{$search}%";
        $stmt->bind_param("sss", $like, $like, $like);
    }

    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a class="active">Category List</a>
        <a href="productsList.php">Product List</a>
        <a href = "orderList.php">Order List</a>
        <a href="reports.php">Reports</a>
    </div>

    <div class="box">
        <h2>Category List</h2>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search for a category"
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            
            <button type="button" onclick="window.location.href='categoryList.php'">
                Clear
            </button>
        </form>


        <p>Number of Categories: <?php echo $result->num_rows; ?></p>

        <div class="modButUL">
            <button type="button" onclick="window.location.href = 'createCategory.php'">Add Category</button>
            <button onclick="toggleMode('modify', 'categoryTable')">Modify</button>
            <button onclick="toggleMode('delete', 'categoryTable')">Delete</button>
        </div>

        <table class = "adminTable" id="categoryTable">
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th class="Modify">Action</th>
                <th class="Delete">Action</th>
            </tr>
            <?php
                if ($result->num_rows > 0){
                    while ($row = $result->fetch_assoc()){
                        $id = (int)$row['CategoryID'];
                        echo "<tr><td>" . $row["CategoryID"] . 
                        "</td><td>" . htmlspecialchars($row["CategoryName"]) . 
                        "</td><td>" . htmlspecialchars($row["Description"]) . 
                        "</td><td class='Modify'>" . 
                            "<button type='button' onclick=\"window.location.href='editCategory.php?id=$id'\"> Edit </button>" . 
                        "</td><td class='Delete'>" . 
                            "<button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=category&id=$id'\">Delete</button>" . 
                        "</td></tr>";
                    } 
                } else {
                    echo "0 results";
                } 
                $connection->close();
            ?>
        </table>
    </div>
</body>
</html>