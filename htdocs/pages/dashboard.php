<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin", "Employee", "Customer", "Supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/../style.css">
    <script>
        window.IS_ADMIN = <?= hasRole("Admin") ? 'true' : 'false' ?>;

        function denyAccess(e) {
            if (!window.IS_ADMIN) {
                e.preventDefault();
                let p = document.getElementById('denied');
                if (!p) {
                    p = document.createElement('div');
                    p.id = 'denied';
                    p.innerText = 'Access Denied';
                    p.style.cssText = 'position:fixed;
                    top:20px;
                    left:50%;
                    transform:translateX(-50%);
                    background:#dc3545;
                    color:#fff;
                    padding:10px 20px;
                    border-radius:6px;
                    font-weight:bold;
                    z-index:9999;';
                    document.body.appendChild(p);
                }
                p.style.display = 'block';
                setTimeout(() => p.style.display = 'none', 2000);
                return false;
            }
            return true;
        }
    </script>

</head>
<body>

    <div class="topnav">
        <a class="active">Dashboard</a>

        <?php if (hasRole("Admin")): ?>
            <a href="adminDashboard.php">Admin Dashboard</a>
            <a href="userList.php" onclick="return denyAccess(event)">User List</a>
            <a href="supplierList.php" onclick="return denyAccess(event)">Supplier List</a>
        <?php endif; ?>

        <a href="categoryList.php" onclick="return denyAccess(event)">Category List</a>
        <a href="productsList.php">Product List</a>

        <?php if (hasRole("Admin", "Employee")): ?>
            <a href="orderList.php">Order List</a>
            <a href="reports.php">Reports</a>
        <?php endif; ?>

        <a class="right" href="/../phpFiles/logout.php">Log out</a>
    </div>

    <div class="greeting">
        Welcome back, <?= htmlspecialchars($_SESSION['FirstName'] ?? 'User') ?>! Enjoy your browsing!
    </div>

    <div class="hero">
        <div>
            <h1>Shop Fresh &amp; Fast</h1>
            <a href="productsList.php" class="btn">Shop Now</a>
        </div>
    </div>

    <div class="wrap">
        <div class="grid">
            <a href="productsList.php" class="card">
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400&q=80" alt="Electronics">
                Electronics
            </a>

            <a href="productsList.php" class="card">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&q=80" alt="Books">
                Books
            </a>

            <a href="productsList.php" class="card">
                <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=400&q=80" alt="Home & Kitchen">
                Home &amp; Kitchen
            </a>

            <a href="productsList.php" class="card">
                <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80" alt="Fresh Vegetables">
                Fresh Vegetables
            </a>
        </div>

        <p class="credit">Photos sourced from Unsplash (unsplash.com)</p>
    </div>

</body>
</html>