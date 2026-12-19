<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";
    
    requireRole("Admin", "Employee", "Customer", "Supplier");

    $uid = (int)$_SESSION["UserID"];
    
    $error = "";
    $success = "";
    
    //Update info
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_profile"])) {
        $firstName     = trim($_POST["FirstName"] ?? "");
        $lastName      = trim($_POST["LastName"] ?? "");
        $email         = trim($_POST["Email"] ?? "");
        $contactNumber = trim($_POST["ContactNumber"] ?? "");
        $country       = trim($_POST["Country"] ?? "");
        $address       = trim($_POST["Address"] ?? "");
        $city          = trim($_POST["City"] ?? "");
        $zipcode       = trim($_POST["Zipcode"] ?? "");
        $newPassword   = $_POST["NewPassword"] ?? "";
        $confirmPass   = $_POST["ConfirmPassword"] ?? "";
    
        if ($firstName === "" || $lastName === "" || $email === "") {
            $error = "First name, last name and email are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif ($newPassword !== "" && strlen($newPassword) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($newPassword !== $confirmPass) {
            $error = "New password and confirmation do not match.";
        } else {
            // Is the email already used by someone else?
            $chk = $connection->prepare("SELECT UserID FROM `User` WHERE Email = ? AND UserID != ?");
            $chk->bind_param("si", $email, $uid);
            $chk->execute();
            $taken = $chk->get_result()->num_rows > 0;
            $chk->close();
    
            if ($taken) {
                $error = "Another user already uses this email.";
            } else {
                // Update the User row. Role is intentionally NOT editable here.
                if ($newPassword !== "") {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $connection->prepare(
                        "UPDATE `User` SET FirstName = ?, LastName = ?, Email = ?, ContactNumber = ?, Password = ? WHERE UserID = ?"
                    );
                    $stmt->bind_param("sssssi", $firstName, $lastName, $email, $contactNumber, $hash, $uid);
                } else {
                    $stmt = $connection->prepare(
                        "UPDATE `User` SET FirstName = ?, LastName = ?, Email = ?, ContactNumber = ? WHERE UserID = ?"
                    );
                    $stmt->bind_param("ssssi", $firstName, $lastName, $email, $contactNumber, $uid);
                }
    
                if (!$stmt->execute()) {
                    $error = "Update failed: " . $stmt->error;
                } else {
                    // Update or create the Address row
                    $cur = $connection->prepare("SELECT AddressID FROM `User` WHERE UserID = ?");
                    $cur->bind_param("i", $uid);
                    $cur->execute();
                    $addrID = $cur->get_result()->fetch_assoc()["AddressID"] ?? null;
                    $cur->close();
    
                    $hasAddressInput = ($country . $address . $city . $zipcode) !== "";
    
                    if ($addrID !== null) {
                        $a = $connection->prepare(
                            "UPDATE `Address` SET Country = ?, Address = ?, City = ?, Zipcode = ? WHERE AddressID = ?"
                        );
                        $a->bind_param("ssssi", $country, $address, $city, $zipcode, $addrID);
                        $a->execute();
                        $a->close();
                    } elseif ($hasAddressInput) {
                        $a = $connection->prepare(
                            "INSERT INTO `Address` (UserID, Country, Address, City, Zipcode) VALUES (?, ?, ?, ?, ?)"
                        );
                        $a->bind_param("issss", $uid, $country, $address, $city, $zipcode);
                        $a->execute();
                        $newAddrID = $connection->insert_id;
                        $a->close();
    
                        $l = $connection->prepare("UPDATE `User` SET AddressID = ? WHERE UserID = ?");
                        $l->bind_param("ii", $newAddrID, $uid);
                        $l->execute();
                        $l->close();
                    }
    
                    $_SESSION["FirstName"] = $firstName; // keep greeting in sync
                    $success = "Profile updated successfully.";
                }
                $stmt->close();
            }
        }
    }
    
    //Load user info
    $stmt = $connection->prepare(
        "SELECT u.*, a.Country, a.Address, a.City, a.Zipcode
        FROM `User` u
        LEFT JOIN `Address` a ON u.AddressID = a.AddressID
        WHERE u.UserID = ?"
    );
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$user) {
        die("User not found.");
    }
    
    $val = function (string $field) use ($user, $error) {
        if ($error !== "" && isset($_POST[$field])) {
            return $_POST[$field];
        }
        return $user[$field] ?? "";
    };
    
    //Load user cart
    $cartStmt = $connection->prepare(
        "SELECT ci.CartItemID, ci.Quantity, p.ProductName, p.Price, (ci.Quantity * p.Price) AS Subtotal
        FROM `CartItems` ci
        JOIN `Cart` c ON ci.CartID = c.CartID
        JOIN `Product` p ON ci.ProductID = p.ProductID
        WHERE c.UserID = ? AND c.CartID > 0"
    );
    $cartStmt->bind_param("i", $uid);
    $cartStmt->execute();
    $cartItems = $cartStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $cartStmt->close();
    
    $cartTotal = 0;
    foreach ($cartItems as $it) {
        $cartTotal += (float)$it["Subtotal"];
    };
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
        }

        .topnav {
            position: sticky; top: 0; z-index: 100;
            background-color: #E4D5B4;
            border-bottom: 1px solid #D2B48C;
            padding: 0 24px; height: 68px;
            display: flex; align-items: center; gap: 6px; overflow-x: auto;
        }
        .topnav a {
            color: #344E41; text-decoration: none;
            font-size: 14px; font-weight: 600;
            padding: 9px 14px; border-radius: 999px; white-space: nowrap;
        }
        .topnav a:hover { background-color: #DAD7CD; }
        .topnav a.active { background-color: #3A5A40; color: #F5F5DC; }

        .box {
            max-width: 900px; margin: 30px auto;
            background: #fff; border: 1.5px solid #5a3e36;
            border-radius: 12px; padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .box h2 { margin-bottom: 16px; }

        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        label { font-weight: 700; font-size: 0.9rem; }
        input[type=text], input[type=email], input[type=password] {
            padding: 10px 12px; border: 1.5px solid #D2B48C; border-radius: 8px;
            font-family: inherit; font-size: 0.95rem; background: #FAF0E6; color: #344E41;
        }
        input:focus { outline: 2px solid #3A5A40; }
        input[readonly] { opacity: 0.7; cursor: not-allowed; }

        .section-title { margin: 24px 0 10px; font-size: 1.05rem; border-top: 1px solid #d9cbb8; padding-top: 18px; }
        .hint { font-size: 0.8rem; opacity: 0.75; }

        .alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .alert.ok  { background: #dff0d8; color: #2d5a1e; }
        .alert.err { background: #f8d7da; color: #842029; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #3A5A40; color: #F5F5DC; padding: 10px; text-align: center; }
        td { background: #FAF0E6; padding: 10px; text-align: center; border: 1px solid #d9cbb8; }

        .btn {
            display: inline-block; padding: 10px 20px; background: #344E41; color: #fff;
            border-radius: 999px; text-decoration: none; font-weight: 700;
            border: none; cursor: pointer; font-family: inherit; font-size: 0.95rem;
        }
        .btn-checkout { background: #3A5A40; }
        .actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }

        @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="topnav">
        <a href="dashboard.php">Dashboard</a>
        <a href="productsList.php">Product List</a>
        <a href="cart.php">My Cart</a>
        <a href="orderList.php">Order List</a>
        <a class="active" href="userInfo.php">My Profile</a>
    </div>

    <!-- ===================== PROFILE ===================== -->
    <div class="box">
        <h2>My Profile</h2>

        <?php if ($success !== ""): ?>
            <div class="alert ok"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <div class="alert err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="userInfo.php">
            <div class="grid">
                <div class="field">
                    <label for="FirstName">First Name</label>
                    <input type="text" id="FirstName" name="FirstName" required
                           value="<?= htmlspecialchars($val("FirstName")) ?>">
                </div>
                <div class="field">
                    <label for="LastName">Last Name</label>
                    <input type="text" id="LastName" name="LastName" required
                           value="<?= htmlspecialchars($val("LastName")) ?>">
                </div>
                <div class="field">
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="Email" required
                           value="<?= htmlspecialchars($val("Email")) ?>">
                </div>
                <div class="field">
                    <label for="ContactNumber">Contact Number</label>
                    <input type="text" id="ContactNumber" name="ContactNumber"
                           value="<?= htmlspecialchars($val("ContactNumber")) ?>">
                </div>
                <div class="field">
                    <label>Role</label>
                    <input type="text" value="<?= htmlspecialchars($user["Role"]) ?>" readonly>
                </div>
                <div class="field">
                    <label>Member Since</label>
                    <input type="text" value="<?= htmlspecialchars($user["DateCreated"]) ?>" readonly>
                </div>
            </div>

            <h3 class="section-title">Address</h3>
            <div class="grid">
                <div class="field full">
                    <label for="Address">Street Address</label>
                    <input type="text" id="Address" name="Address"
                           value="<?= htmlspecialchars($val("Address")) ?>">
                </div>
                <div class="field">
                    <label for="City">City</label>
                    <input type="text" id="City" name="City"
                           value="<?= htmlspecialchars($val("City")) ?>">
                </div>
                <div class="field">
                    <label for="Zipcode">Zip Code</label>
                    <input type="text" id="Zipcode" name="Zipcode"
                           value="<?= htmlspecialchars($val("Zipcode")) ?>">
                </div>
                <div class="field full">
                    <label for="Country">Country</label>
                    <input type="text" id="Country" name="Country"
                           value="<?= htmlspecialchars($val("Country")) ?>">
                </div>
            </div>

            <h3 class="section-title">Change Password <span class="hint">(leave blank to keep your current one)</span></h3>
            <div class="grid">
                <div class="field">
                    <label for="NewPassword">New Password</label>
                    <input type="password" id="NewPassword" name="NewPassword" autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="ConfirmPassword">Confirm New Password</label>
                    <input type="password" id="ConfirmPassword" name="ConfirmPassword" autocomplete="new-password">
                </div>
            </div>

            <div class="actions">
                <button type="submit" name="save_profile" class="btn btn-checkout">Save Changes</button>
            </div>
        </form>
    </div>

    <!-- ===================== CART ===================== -->
    <div class="box">
        <h2>My Cart</h2>

        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php if (count($cartItems) > 0): ?>
                <?php foreach ($cartItems as $it): ?>
                    <tr>
                        <td><?= htmlspecialchars($it["ProductName"]) ?></td>
                        <td>₱<?= number_format((float)$it["Price"], 2) ?></td>
                        <td><?= (int)$it["Quantity"] ?></td>
                        <td>₱<?= number_format((float)$it["Subtotal"], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="font-weight:800; text-align:right;">Total:</td>
                    <td style="font-weight:800;">₱<?= number_format($cartTotal, 2) ?></td>
                </tr>
            <?php else: ?>
                <tr><td colspan="4">Your cart is empty.</td></tr>
            <?php endif; ?>
        </table>

        <div class="actions">
            <a href="productsList.php" class="btn">Continue Shopping</a>
            <?php if (count($cartItems) > 0): ?>
                <a href="cart.php" class="btn btn-checkout">Go to Cart / Checkout</a>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>