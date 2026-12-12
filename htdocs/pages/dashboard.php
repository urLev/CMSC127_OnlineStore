<?php
    require_once __DIR__ . "/../config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    
    <button type = "button" onclick = "window.location.href = 'userList.php'">User List</button>
    <button type = "button" onclick = "window.location.href = 'supplierList.php'">Supplier List</button>
    <button type = "button" onclick = "window.location.href = 'categoryList.php'">Category List</button>
    <button type = "button" onclick = "window.location.href = 'productsList.php'">Product List</button>
    <button type = "button" onclick = "window.location.href = 'orderList.php'">Order List</button>
</body>
</html>