<?php
    require_once __DIR__ . "/../phpFiles/auth.php";
    require_once __DIR__ . "/../config.php";

    requireRole("Admin", "Employee", "Customer", "Supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            -webkit-font-smoothing: antialiased;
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
            box-shadow: 0 2px 10px rgba(52, 78, 65, 0.06);
        }

        .topnav a {
            color: #344E41;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 999px;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .topnav a:hover {
            background-color: #DAD7CD;
            color: #344E41;
        }

        .topnav a.active {
            background-color: #3A5A40;
            color: #F5F5DC;
        }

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

        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }

        .greeting {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            font-size: 15px;
            color: #674F2D;
            font-weight: 500;
        }

        .greeting strong {
            display: block;
            font-size: 24px;
            font-weight: 800;
            color: #344E41;
            letter-spacing: -0.02em;
            margin-bottom: 2px;
        }

        .hero {
            background: #344E41;
            border-radius: 15px;
            padding: 40px 44px;
            color: #F5F5DC;
            margin-bottom: 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            box-shadow: 0 12px 28px rgba(52, 78, 65, 0.2);
            position: relative;
            overflow: hidden;
            border: 1px solid #3A5A40;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(245, 245, 220, 0.18);
            color: #F5F5DC;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 8px;
            color: #F5F5DC;
        }

        .hero p {
            font-size: 15px;
            color: #E4D5B4;
            margin-bottom: 22px;
            max-width: 440px;
        }

        .hero .btn {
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
            box-shadow: 0 4px 12px rgba(52, 78, 65, 0.25);
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .hero .btn:hover {
            background-color: #F5F5DC;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(52, 78, 65, 0.3);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-header h2 {
            font-size: 20px;
            font-weight: 800;
            color: #344E41;
            letter-spacing: -0.02em;
        }

        .section-header a {
            font-size: 14px;
            font-weight: 700;
            color: #5C7650;
            text-decoration: none;
        }

        .section-header a:hover {
            color: #344E41;
            text-decoration: underline;
        }
        
        .wrap {
            background-color: #e4d5b4;
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 4px 16px rgba(52, 78, 65, 0.07);
            border: 1px solid #D2B48C;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: #344E41;
            background-color: transparent;
            border-radius: 16px;
            transition: transform 0.2s ease;
        }

        .card-img-wrap {
            width: 50%;
            aspect-ratio: 1 / 1;
            background-color: #F5F5DC;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 12px;
            position: centering;
            border: 1px solid #D2B48C;
            transition: box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: scale-down;
            display: flow-root;
            transition: transform 0.35s ease;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.3;
            color: #344E41;
            transition: color 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card:hover .card-img-wrap {
            border-color: #5C7650;
            box-shadow: 0 10px 24px rgba(58, 90, 64, 0.18);
        }

        .card:hover img {
            transform: scale(1.06);
        }

        .card:hover .card-title {
            color: #5C7650;
        }

        .credit {
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid #D2B48C;
            font-size: 12px;
            color: #674F2D;
            text-align: center;
        }
        
        @media (max-width: 100px) {
            .topnav {
                padding: 0 14px;
                height: 60px;
            }
            .hero {
                padding: 28px 24px;
            }
            .hero h1 {
                font-size: 28px;
            }
            .wrap {
                padding: 20px;
            }
            .grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
        }
    </style>
    <script src="/../functions.js"></script>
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

    <div class="page-container">
        <div class="greeting">
            <div>
                <strong>Welcome back, <?= htmlspecialchars($_SESSION['FirstName'] ?? 'User') ?>!</strong>
                Enjoy your browsing and shop your daily essentials.
            </div>
        </div>

        <div class="hero">
            <div>
                <span class="hero-badge">Express Delivery</span>
                <h1>Shop Fresh &amp; Fast</h1>
                <p>Daily groceries, fresh produce, and household essentials delivered straight to your door.</p>
                <a href="productsList.php" class="btn">Shop Now &rarr;</a>
            </div>
        </div>

        <div class="wrap">
            <div class="section-header">
                <h2>Shop by Category</h2>
            </div>

            <div class="grid">
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/1ddcc7c3-31f4-4ddc-a7f4-2f341144802f.jpg?width=88" alt="Electronics">
                    </div>
                    <span class="card-title">Electronics</span>
                </a>

                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/c81a5aaf-5a0a-4ed6-a36d-945967ecfa1c.jpg?width=88" alt="Books">
                    </div>
                    <span class="card-title">Books</span>
                </a>

                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/458a7cda-c908-41b1-bd51-a1acc8e27027.jpg?width=88" alt="Home & Kitchen">
                    </div>
                    <span class="card-title">Home and Kitchen</span>
                </a>

                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/7eb9b28b-44e5-40af-9726-ddeadf7d258b.jpg?width=88" alt="Fresh Vegetables">
                    </div>
                    <span class="card-title">Fresh Vegetables</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/19cc87ad-8887-40af-a040-8f5c075cd496.jpg?width=88" alt="Fresh Fruits">
                    </div>
                    <span class="card-title">Fresh Fruits</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/d09d30bf-6e82-4286-9337-9fe35350f44a.jpg?width=88" alt="Meat">
                    </div>
                    <span class="card-title">Meat, Poultry, and Seafood</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/9db8124d-c283-4db7-844a-b08c0ed2a44b.jpg?width=88" alt="Dairy and Eggs">
                    </div>
                    <span class="card-title">Dairy and Eggs</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/27858a34-53fa-4929-a328-baf40d64b375.jpg?width=88" alt="Choc&Sweets">
                    </div>
                    <span class="card-title">Chocolates and Sweets</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/ad896b09-432c-45b5-9ee6-c30026a2bcb8.jpg?width=88" alt="Personal Care">
                    </div>
                    <span class="card-title">Personal Care</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/0f3ce9c6-56d9-4249-acad-b09227cfae26.jpg?width=88" alt="cannedGoods">
                    </div>
                    <span class="card-title">Canned and Dried Goods</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/be10fa79-8362-4514-9a38-02eb8b111451.jpg?width=88" alt="Pharmacy">
                    </div>
                    <span class="card-title">Pharmacy</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/6018a4a0-7e33-4859-a87d-ae7bf21684e6.jpg?width=88" alt="Beverages">
                    </div>
                    <span class="card-title">Beverages</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/5feb3b4f-ddfd-49ea-a506-930c264e5b4e.jpg?width=88" alt="Bakery">
                    </div>
                    <span class="card-title">Bakery and Breakfast</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/9e32765f-aec8-4507-9719-c849df4a00ff.jpg?width=88" alt="petNeeds">
                    </div>
                    <span class="card-title">Pet Needs</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/079e78c9-0b18-488e-a130-067996f07eaa.jpg?width=88" alt="Household">
                    </div>
                    <span class="card-title">Household Essentials</span>
                </a>
                
                <a href="productsList.php" class="card">
                    <div class="card-img-wrap">
                        <img src="https://foodpanda.dhmedia.io/image/darkstores/nv-global-catalog/ph/7599170f-1e40-4970-a242-ae08ca0143f9.jpg?width=88" alt="Laundry">
                    </div>
                    <span class="card-title">Laundry and Cleaning</span>
                </a>
                
            </div>
        </div>
    </div>

</body>
</html>
