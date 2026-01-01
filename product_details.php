<?PHP

include "includes/connect.php";
include "functions/common_functions.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecommerce Supermarket website</title>
  <!-- Awesome Fonts -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Bootstrap CSS Link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>




<body>
  <!-- Navigation Bar -->
  <div class="container-fluid" style="padding: 0">
    <!-- First Child -->
    <nav class="navbar navbar-expand-lg navbar-light bg-success">
      <!-- for the inspection makes it responsive -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto p-3">
          <li class="nav-item">
            <img src="./images/Logo.jpg" alt="Logo Icon" id="logo">
          </li>
          <li class="nav-item active">
            <a class="nav-link" href="index.php">Home<span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="display_all.php">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Cart</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Total Price</a>
          </li>
        </ul>
        <form class="d-flex" action="search_product.php" method="get">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
          <!-- <button class="btn btn-outline-light" type="submit">Search</button> -->
          <input type="submit" value="Search" name="search_data_product" class="btn btn-outline-light" style="border-radius: 5px">
        
        </form>
      </div>
    </nav>
    <!-- Second child -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:  #4CAF01">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">Welcome Guest</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Login</a>
        </li>
      </ul>
    </nav>

    <!-- Third Child -->
    <div class="bg-light mb-4">
      <h1 class="text-center"><i>Supermarket Texas</i></h1>
      <p class="text-center">If you're from Texas you're lucky, Otherwise welcome between us!</p>
    </div>


    <!-- Fourth Child -->
    <div class="row px-1">
      <div class="col-md-10">
        <!-- Displaying Products Cards -->
        <div class="row">
            <!-- main card -->
            <div class="col-md-4">
            
            </div>

            <!-- related images -->
            <div class="col-md-8">

            </div>




          <!-- Fetching Dynamic cards from DB -->
          <?php
          

          // showing specific category of products
          showCategoryProduct();

          // showing specific brand of products
          showBrandProduct();
          ?>

        </div>
      </div>


      <!-- Side Navbar -->
      <div class="col-md-2 bg-secondary p-0">
        <!-- Displaying Brands -->
        <ul class="navbar-nav me-auto text-center">
          <li class="nav-item bg-success p-3">
            <a href="#" class="nav-item text-light">
              <h4>Delivery Brands</h4>
            </a>
          </li>
          <?php
          displayBrands();
          ?>


        </ul>
        <!-- Displaying Categories -->
        <ul class="navbar-nav me-auto text-center">
          <li class="nav-item bg-success p-3">
            <a href="#" class="nav-item text-light">
              <h4>Categories</h4>
            </a>
          </li>

          <!-- Including Categories from the DB -->
          <?php
          displayCategories();
          ?>

        </ul>
      </div>
    </div>


    <!-- Displaying the FOOTER -->
    <?php include './includes/footer.php' ?>


  </div>
  <!-- JavaScript Link -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <!-- <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script> -->
</body>

</html>