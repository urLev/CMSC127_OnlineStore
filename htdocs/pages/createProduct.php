// Basis: https://www.geeksforgeeks.org/php/build-a-grocery-store-web-app-using-php-with-mysql/
<?php
    require_once __DIR__ . "/../config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" 
        content="text/html; charset=UTF-8">

    <title>Add List</title>

    <link rel="stylesheet" href=
"https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container mt-5">
        <h1>Add Product List</h1>
        <form action="add.php" method="POST">
            <div class="form-group">
                <label>Product name</label>
                <input type="text" 
                    class="form-control" 
                    placeholder="Product name" 
                    name="pname" />
            </div>

            <div class="form-group">
                <label>Product status</label>
                <select class="form-control" 
                    name="product">
                    <option value="0">
                        PENDING
                    </option>
                    <option value="1">
                        BOUGHT
                    </option>
                    <option value="2">
                        NOT AVAILABLE
                    </option>
                </select>
            </div>
          
            <div class="form-group">
                <label>Date</label>
                <input type="date" 
                    class="form-control" 
                    placeholder="Date" 
                    name="dateadd">
            </div>
            <div class="form-group">
                <input type="submit" 
                    value="Add" 
                    class="btn btn-danger" 
                    name="btn">
            </div>
        </form>
    </div>

    <?php
        if(isset($_POST["btn"])) {
            include("connect.php");
            $ProductName=$_POST['pname'];
            $ProductStatus=$_POST['pstatus'];
            $DateAdded=$_POST['dateadd'];
    
            $q="insert into Product(ProductName,ProductStatus,DateAdded)
            values('$ProductName','$ProductStatus','$DateAdded')";

            mysqli_query($connection,$q);
            header("location:index.php");
        }
        
    ?>
</body>

</html>
