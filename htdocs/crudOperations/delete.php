<?php
require_once __DIR__ . "/../config.php";

$tables = [
    'user' => ['table' => 'User', 'pk' => 'UserID', 'redirect' => '../pages/userList.php'],
    'category' => ['table' => 'Category', 'pk' => 'CategoryID', 'redirect' => '../pages/categoryList.php'],
    'supplier' => ['table' => 'Supplier', 'pk' => 'SupplierID', 'redirect' => '../pages/supplierList.php'],
    'product' => ['table' => 'Product', 'pk' => 'ProductID', 'redirect' => '../pages/productsList.php']
];

if (isset($_GET['type'], $_GET['id']) && isset($tables[$_GET['type']])) {
    $cfg = $tables[$_GET['type']];
    $id  = (int)$_GET['id'];

    $sql = "DELETE FROM `{$cfg['table']}` WHERE `{$cfg['pk']}` = $id";

    if ($connection->query($sql) === TRUE) {
        header("Location: " . $cfg['redirect']);
        exit;
    } else {
        echo "Error deleting record: " . $connection->error;
    }
} else {
    echo "Invalid request.";
}

$connection->close();
?>
