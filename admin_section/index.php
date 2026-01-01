<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Stylesheet Link -->
    <link rel="stylesheet" href="../style.css">
    <!-- Bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>




<body>
    <!-- Main Navbar -->
    <div class="conatainer-fluid p-0">
        <!-- First Child Main Navbar -->
        <nav class="navabr navbar-expand-lg navbar-light bg-info">
            <div class="conatainer-fluid">
            <img src="../images/Logo.jpg" alt="Logo Image" width="65px" height="65px" style="margin-left: 5px; padding-top: 3px; object-fit: contain">
            <nav class="nanvbar navbar-expand-lg">
            <ul class="navbar-nav">
                <li class="nav-item" style="padding-left: 3px">
                    <a href="#" class="nav-link"><b>Welcome Admin</b></a>
                </li>
            </ul>
            </nav>
            </div>
        </nav>

        <!-- Second Child (manage details navbar)  -->
        <div class="bg-light">
            <h2 class="p-2 w-50 mx-auto">Manage Details:</h2>
        </div>
    </div>


    <!-- Third Child (admin profile picture + manage list) -->
        <div class="row">
            <!-- Parent Div for 2 Childs -->
            <div class="col-md-12 bg-secodary p-3 d-flex align-items-center">
            <!-- (1) div for image and admin name -->
                <div class="p-3">
                <a href="#"><img class="Admin_Image" src="../images/apple.jpg" style="width: 100px; object-fit: contain" alt="Coconut Image"></a>
                <p class="text-dark">Admin_Name</p>
                </div>
            <!-- (2) div for buttons list -->
            <div class="button text-center p-5" style="">
                <button><a href="insert_products.php" class="nav-link text-dark bg-info my-1 p-1">Insert Products</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">View Products</a></button>
                <button><a href="index.php?insert_category" class="nav-link text-dark bg-info my-1 p-1">Insert Categories</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">View Categories</a></button>
                <button><a href="index.php?insert_brand" class="nav-link text-dark bg-info my-1 p-1">Insert Brands</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">View Brands</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">All Orders</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">All Payments</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">Users List</a></button>
                <button><a href="" class="nav-link text-dark bg-info my-1 p-1">Logout</a></button>
            </div>
        </div>
        </div>




    <!-- Fourth Child -->
    <div class="container my-3">
        <?php 
        if(isset($_GET['insert_category'])){
            include('insert_categories.php');
        }
        elseif (isset($_GET["insert_brand"])) {
            include("insert_brands.php");
        }
        ?>

    </div>





        <!-- Footer -->
    <div class="bg-info p-3 text-dark text-center fixed-bottom">
    <p>This website was created by Laozan Essmael - All Rights Reserved &copy;</p>
    </div>
    <!-- Bootstrap JS Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>