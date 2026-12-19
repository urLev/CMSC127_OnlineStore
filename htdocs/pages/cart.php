<?php
require_once __DIR__ . "/../phpFiles/auth.php";
require_once __DIR__ . "/../config.php";

requireRole("Admin", "Employee", "Customer", "Supplier");

$uid = (int)($_SESSION["UserID"] ?? $_SESSION["user_id"] ?? 0);
$msg = "";
$lastOrderID = 0;

if (isset($_GET["remove"])) {
    $removeId = (int)$_GET["remove"];
    $connection->query("DELETE ci FROM `CartItems` ci
                        JOIN `Cart` c ON ci.CartID = c.CartID
                        WHERE ci.CartItemID = $removeId AND c.UserID = $uid");
    header("Location: cart.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["checkout"])) {
    $cartRes = $connection->query("SELECT CartID FROM `Cart` WHERE UserID = $uid AND CartID > 0 LIMIT 1");
    $cart = ($cartRes && $cartRes->num_rows > 0) ? $cartRes->fetch_assoc() : null;

    if (!$cart) {
        $msg = "Your cart is empty.";
    } else {
        $cartID = (int)$cart["CartID"];

        $itemsRes = $connection->query("SELECT ci.ProductID, ci.Quantity, p.Price, p.ProductName
                                        FROM `CartItems` ci
                                        JOIN `Product` p ON ci.ProductID = p.ProductID
                                        WHERE ci.CartID = $cartID");

        if (!$itemsRes || $itemsRes->num_rows === 0) {
            $msg = "Your cart is empty.";
        } else {
            $items = [];
            $total = 0;

            while ($r = $itemsRes->fetch_assoc()) {
                $qty = (int)$r["Quantity"];
                $price = round((float)$r["Price"], 2);
                $lineTotal = round($qty * $price, 2);
                $total += $lineTotal;

                $items[] = [
                    "ProductID" => (int)$r["ProductID"],
                    "Quantity" => $qty,
                    "UnitPrice" => $price,
                    "TotalAmount" => $lineTotal
                ];
            }

            $total = round($total, 2);

            $nextOrderRes = $connection->query("SELECT IFNULL(MAX(OrderID), 0) + 1 AS next_id FROM `Order`")->fetch_assoc();
            $orderID = (int)$nextOrderRes["next_id"];

            $addrRes = $connection->query("SELECT AddressID FROM `User` WHERE UserID = $uid LIMIT 1")->fetch_assoc();
            $addressID = ($addrRes && $addrRes["AddressID"] !== null) ? (int)$addrRes["AddressID"] : "NULL";

            $orderOk = $connection->query("INSERT INTO `Order` (OrderID, UserID, OrderDate, TotalAmount, OrderStatus, AddressID, Remarks)
                                           VALUES ($orderID, $uid, CURDATE(), $total, 'Pending', $addressID, 'Checked out from cart')");

            if (!$orderOk) {
                $orderOk = $connection->query("INSERT INTO `Order` (OrderID, UserID, OrderDate, TotalAmount, OrderStatus)
                                               VALUES ($orderID, $uid, CURDATE(), $total, 'Pending')");
            }

            if (!$orderOk) {
                $msg = "Order error: " . $connection->error;
            } else {
                $itemError = "";

                foreach ($items as $it) {
                    $pid = $it["ProductID"];
                    $qty = $it["Quantity"];
                    $unit = $it["UnitPrice"];
                    $line = $it["TotalAmount"];

                    $nextItemRes = $connection->query("SELECT IFNULL(MAX(OrderItemID), 0) + 1 AS next_id FROM `OrderItems`")->fetch_assoc();
                    $orderItemID = (int)$nextItemRes["next_id"];

                    $ins = $connection->query("INSERT INTO `OrderItems` (OrderItemID, OrderID, ProductID, Quantity, UnitPrice, TotalAmount)
                                               VALUES ($orderItemID, $orderID, $pid, $qty, $unit, $line)");

                    if (!$ins) {
                        $ins = $connection->query("INSERT INTO `OrderItems` (OrderItemID, OrderID, ProductID, Quantity, UnitPrice, TotalAmount)
                                                   VALUES ($orderItemID, $orderID, $pid, $qty, $unit, $line)");
                    }

                    if (!$ins) {
                        $itemError = "OrderItems error: " . $connection->error;
                    }

                    $connection->query("UPDATE `Product` SET NumberStocks = GREATEST(0, NumberStocks - $qty) WHERE ProductID = $pid");
                }

                $connection->query("DELETE FROM `CartItems` WHERE CartID = $cartID");
                $connection->query("UPDATE `Cart` SET CartStatus = 'Completed' WHERE CartID = $cartID");

                if ($itemError !== "") {
                    $msg = "Order #$orderID created, but: " . $itemError;
                } else {
                    $msg = "Order #$orderID placed successfully!";
                    $lastOrderID = $orderID;
                }
            }
        }
    }
}

$receiptItems = [];
$receiptTotal = 0;

if ($lastOrderID > 0) {
    $recRes = $connection->query("SELECT oi.Quantity, oi.UnitPrice, oi.TotalAmount, p.ProductName
                                  FROM `OrderItems` oi
                                  JOIN `Product` p ON oi.ProductID = p.ProductID
                                  WHERE oi.OrderID = $lastOrderID");

    if ($recRes) {
        while ($r = $recRes->fetch_assoc()) {
            $receiptItems[] = $r;
            $receiptTotal += (float)$r["TotalAmount"];
        }
    }
}

$sql = "SELECT ci.CartItemID, ci.Quantity, p.ProductName, p.Price, (ci.Quantity * p.Price) AS Subtotal
        FROM `CartItems` ci
        JOIN `Cart` c ON ci.CartID = c.CartID
        JOIN `Product` p ON ci.ProductID = p.ProductID
        WHERE c.UserID = $uid AND c.CartID > 0";
$result = $connection->query($sql);
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link rel="stylesheet" href="/../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fffdd1;
            color: #344E41;
        }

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
        }

        .topnav a {
            color: #344E41;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .topnav a:hover {
            background-color: #DAD7CD;
        }

        .topnav a.active {
            background-color: #3A5A40;
            color: #F5F5DC;
        }

        .box {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border: 1.5px solid #5a3e36;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .msg {
            padding: 10px 0;
            font-weight: 700;
            color: #344E41;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #3A5A40;
            color: #F5F5DC;
            padding: 10px;
            text-align: center;
        }

        td {
            background: #FAF0E6;
            padding: 10px;
            text-align: center;
            border: 1px solid #d9cbb8;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #344E41;
            color: #fff;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-checkout {
            background: #3A5A40;
        }
    </style>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="productsList.php">Product List</a>
        <a class="active" href="cart.php">My Cart</a>
        <a href="orderList.php">Order List</a>
    </div>

    <div class="box">
        <h2><?= $lastOrderID > 0 ? "Order #{$lastOrderID} Receipt" : "My Cart" ?></h2>

        <?php if ($msg !== ""): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <?php if ($lastOrderID > 0): ?>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                <?php if (count($receiptItems) > 0): ?>
                    <?php foreach ($receiptItems as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r["ProductName"]) ?></td>
                            <td>₱<?= number_format((float)$r["UnitPrice"], 2) ?></td>
                            <td><?= (int)$r["Quantity"] ?></td>
                            <td>₱<?= number_format((float)$r["TotalAmount"], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" style="font-weight:800; text-align:right;">Total:</td>
                        <td style="font-weight:800;">₱<?= number_format($receiptTotal, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No OrderItems found for this order.</td>
                    </tr>
                <?php endif; ?>
            </table>

            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <a href="productsList.php" class="btn">Continue Shopping</a>
                <a href="orderList.php" class="btn btn-checkout">View Order List</a>
            </div>
        <?php else: ?>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>

                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($r = $result->fetch_assoc()): ?>
                        <?php $total += (float)$r["Subtotal"]; ?>
                        <tr>
                            <td><?= htmlspecialchars($r["ProductName"]) ?></td>
                            <td>₱<?= number_format($r["Price"], 2) ?></td>
                            <td><?= (int)$r["Quantity"] ?></td>
                            <td>₱<?= number_format($r["Subtotal"], 2) ?></td>
                            <td>
                                <a href="cart.php?remove=<?= (int)$r['CartItemID'] ?>"
                                   onclick="return confirm('Remove item?')">Remove</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <tr>
                        <td colspan="3" style="font-weight:800; text-align:right;">Total:</td>
                        <td style="font-weight:800;">₱<?= number_format($total, 2) ?></td>
                        <td></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Your cart is empty.</td>
                    </tr>
                <?php endif; ?>
            </table>

            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <a href="productsList.php" class="btn">Continue Shopping</a>

                <?php if ($result && $result->num_rows > 0): ?>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="checkout" class="btn btn-checkout">Checkout</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
