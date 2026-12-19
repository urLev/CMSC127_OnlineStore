<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin", "Employee", "Customer", "Supplier");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $uid = (int)($_SESSION["UserID"] ?? $_SESSION["user_id"] ?? 0);
    $pid = (int)$_POST["product_id"];
    $qty = max(1, (int)$_POST["quantity"]);

    if ($uid <= 0) {
        $msg = "Please log in first.";
    } else {
        $pRes = $connection->query("SELECT ProductName, NumberStocks FROM `Product` WHERE ProductID = $pid LIMIT 1");
        $prod = $pRes ? $pRes->fetch_assoc() : null;

        if (!$prod) {
            $msg = "Product not found.";
        } elseif ((int)$prod["NumberStocks"] < 1) {
            $msg = "Sorry, this product is out of stock.";
        } elseif ($qty > (int)$prod["NumberStocks"]) {
            $msg = "Only " . (int)$prod["NumberStocks"] . " left in stock.";
        } else {
            $cartRes = $connection->query("SELECT CartID FROM `Cart` WHERE UserID = $uid LIMIT 1");
            $cart = ($cartRes && $cartRes->num_rows > 0) ? $cartRes->fetch_assoc() : null;

            if ($cart) {
                $cartID = (int)$cart["CartID"];
            } else {
                $maxRes = $connection->query("SELECT IFNULL(MAX(CartID), 0) + 1 AS next_id FROM `Cart`")->fetch_assoc();
                $cartID = (int)$maxRes["next_id"];

                $connection->query("INSERT INTO `Cart` (CartID, UserID, CartStatus) VALUES ($cartID, $uid, 'Active')");
            }

            if ($cartID <= 0) {
                $msg = "Could not create cart: " . $connection->error;
            } else {
                $check = $connection->query("SELECT CartItemID FROM `CartItems` WHERE CartID = $cartID AND ProductID = $pid LIMIT 1");

                if ($check && $check->num_rows > 0) {
                    $itemID = (int)$check->fetch_assoc()["CartItemID"];
                    $connection->query("UPDATE `CartItems` SET Quantity = Quantity + $qty WHERE CartItemID = $itemID");
                } else {
                    $maxItemRes = $connection->query("SELECT IFNULL(MAX(CartItemID), 0) + 1 AS next_id FROM `CartItems`")->fetch_assoc();
                    $newItemID = (int)$maxItemRes["next_id"];

                    $connection->query("INSERT INTO `CartItems` (CartItemID, CartID, ProductID, Quantity, DateMade) VALUES ($newItemID, $cartID, $pid, $qty, CURDATE())");
                }

                $msg = "Added {$qty}x " . htmlspecialchars($prod["ProductName"]) . " to your cart!";
            }
        }
    }
}

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

$sql = "SELECT p.*, c.CategoryName, s.CompanyName AS SupplierName
        FROM `Product` p
        LEFT JOIN `Category` c ON p.CategoryID = c.CategoryID
        LEFT JOIN `Supplier` s ON p.SupplierID = s.SupplierID";

if ($search !== "") {
    $sql .= " WHERE p.ProductID LIKE ?
              OR p.ProductName LIKE ?
              OR c.CategoryName LIKE ?
              OR s.CompanyName LIKE ?
              OR p.ProductStatus LIKE ?";
}

$stmt = $connection->prepare($sql);

if ($search !== "") {
    $like = "%{$search}%";
    $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
}

$queryFailed = false;

if ($stmt === false || !$stmt->execute()) {
    $queryFailed = true;
    $result = false;
} else {
    $result = $stmt->get_result();
}

$productCount = $queryFailed ? 0 : $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List Screen</title>
    <link rel="stylesheet" href="/../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fffdd1;
            color: #344E41;
            -webkit-font-smoothing: antialiased;
        }

        .sub { padding: 5px; }

        .topnav {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: #E4D5B4;
            border-bottom: 1px solid #D2B48C;
            padding: 0 24px;
            height: 68px;
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(52, 78, 65, 0.06);
        }

        .topnav a {
            color: #344E41;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 999px;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .topnav a:hover { background-color: #DAD7CD; color: #344E41; }
        .topnav a.active { background-color: #3A5A40; color: #F5F5DC; }

        .topnav a.right {
            margin-left: auto;
            border: 1.5px solid #9D825D;
            color: #674F2D;
            background-color: #F5F5DC;
        }

        .topnav a.right:hover {
            border-color: #3A5A40;
            color: #F5F5DC;
            background-color: #3A5A40;
        }

        h2 { font-weight: 800; padding: 10pt; }

        button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #E4D5B4;
            color: #344E41;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            padding: 12px 26px;
            border-radius: 999px;
            cursor: pointer;
        }

        .qty-input {
            width: 55px;
            padding: 6px;
            border: 1px solid #9D825D;
            border-radius: 6px;
            text-align: center;
            font-family: inherit;
        }

        .small-btn {
            padding: 7px 14px;
            font-size: 13px;
            background-color: #3A5A40;
            color: #F5F5DC;
            border: none;
        }

        table {
            font-weight: 500;
            display: table;
            width: 100%;
            box-sizing: border-box;
            border-collapse: collapse;
        }

        th { background-color: #3A5A40; color: #F5F5DC; }
        td { background-color: #FAF0E6; }

        th, td {
            text-align: center;
            vertical-align: middle;
            padding: 10px;
            border: 1px solid #d9cbb8;
        }

        input[type="text" i] {
            padding-block: 10px;
            padding-inline: 10px;
            font-size: 1rem;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 5px 10px;
        }

        .msg { padding: 10px 15px; font-weight: 600; color: #344E41; }
    </style>
    <script src="/../functions.js"></script>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="userList.php">User List</a>
        <a href="supplierList.php">Supplier List</a>
        <a href="categoryList.php">Category List</a>
        <a class="active">Product List</a>
        <a href="orderList.php">Order List</a>
        <a href="reports.php">Reports</a>
        <a href="cart.php">My Cart</a>
    </div>

    <div class="box">
        <h2>Product List</h2>

        <?php if ($msg !== ""): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search for products"
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            <button type="button" onclick="window.location.href='productsList.php'">Clear</button>
        </form>

        <p>Number of Products: <?= $productCount ?></p>

        <div class="modButUL">
            <button type="button" onclick="window.location.href='cart.php'">View Cart</button>
            <button type="button" onclick="window.location.href='createProduct.php'">Add Product</button>
            <button type="button" onclick="toggleMode('modify', 'productTable')">Modify</button>
            <button type="button" onclick="toggleMode('delete', 'productTable')">Delete</button>
        </div>

        <table class="adminTable" id="productTable">
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Price</th>
                <th>Stocks</th>
                <th>Status</th>
                <th>Order</th>
                <th class="Modify">Action</th>
                <th class="Delete">Action</th>
            </tr>
            <?php
            if ($queryFailed) {
                echo "<tr><td colspan='10'>Unable to load products.</td></tr>";
            } elseif ($productCount > 0) {
                while ($row = $result->fetch_assoc()) {
                    $id = (int)$row["ProductID"];
                    $stocks = (int)$row["NumberStocks"];

                    echo "<tr>
                        <td>{$id}</td>
                        <td>" . htmlspecialchars($row["ProductName"] ?? '') . "</td>
                        <td>" . htmlspecialchars($row["CategoryName"] ?? 'N/A') . "</td>
                        <td>" . htmlspecialchars($row["SupplierName"] ?? 'N/A') . "</td>
                        <td>₱" . number_format((float)$row["Price"], 2) . "</td>
                        <td>{$stocks}</td>
                        <td>" . htmlspecialchars($row["ProductStatus"] ?? '') . "</td>
                        <td>
                            <form method='POST' style='display:flex; gap:6px; justify-content:center; align-items:center;'>
                                <input type='hidden' name='product_id' value='{$id}'>
                                <input type='number' name='quantity' value='1' min='1' max='{$stocks}' class='qty-input' required>
                                <button type='submit' name='add_to_cart' class='small-btn' " . ($stocks < 1 ? "disabled" : "") . ">Add</button>
                            </form>
                        </td>
                        <td class='Modify'>
                            <button type='button' onclick=\"window.location.href='editProduct.php?id={$id}'\">Edit</button>
                        </td>
                        <td class='Delete'>
                            <button type='button' onclick=\"if(confirm('Delete this record?')) window.location.href='../crudOperations/delete.php?type=product&id={$id}'\">Delete</button>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='10'>No products found.</td></tr>";
            }

            $connection->close();
            ?>
        </table>
    </div>

</body>
</html>
