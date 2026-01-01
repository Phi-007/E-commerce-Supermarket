<!-- 

CONTENT:

1. Display Brands side navbar
2. Display Categories sid navbar
3. Getting main page products 'limit 0,6'
4. Show All Products
5. Show Only According to Specific Category
6. Show Only According to Specific Brand
7. Show Via Search 

-->


<?php
include "./includes/connect.php";

// Displaying Brands On The Side Navbar:
function displayBrands()
/*
global $conn;
$select_brands = "SELECT * FROM `BRANDS`";
$result_brands = mysqli_query($conn, $select_brands);
$row_data = mysqli_fetch_assoc($result_brands)

while($row_data = mysqli_fetch_assoc($result_brands)){
  $brand_title = $row_data['brand_title'];
  $brand_it = $row_data['brand_id'];
  echo "<li class='nav-item'><a href='index.php?brand=$brand_id' class='nav-item text-light'>$brand_title</a></li>";
  

}
*/
{
  global $conn;
  $select_brands = "Select * from `brands`";
  $result_brands = mysqli_query($conn, $select_brands);
  $row_data = mysqli_fetch_assoc($result_brands);

  while ($row_data = mysqli_fetch_assoc($result_brands)) {
    $brand_title = $row_data['brand_title'];
    $brand_id = $row_data['brand_id'];
    echo "<li class='nav-item'>
  <a href='index.php?brand=$brand_id' class='nav-item text-light'>$brand_title</a>
</li>";
  }
}


// Displaying Categories On The Side Navbar
function displayCategories()
{
  global $conn;
  $select_categories = "Select * from `categories`";
  $result_categories = mysqli_query($conn, $select_categories);
  $row_data_cat = mysqli_fetch_assoc($result_categories);

  while ($row_data_cat = mysqli_fetch_assoc($result_categories)) {
    $category_title = $row_data_cat['category_title'];
    $category_id = $row_data_cat['category_id'];
    echo "<li class='nav-item'>
  <a href='index.php?category=$category_id' class='text-light'>$category_title</a>
</li>";
  }
}


// Fetching RANDOM Products From DB (MAIN PAGE):
function getProducts()
{
  global $conn;
  // Check if the category and the brand are not isset then display the classic way
  if (!isset($_GET['category'])) {
    if (!isset($_GET["brand"])) {
      $select_query = "Select * from `products` order by rand() limit 0,6";
      $result_query = mysqli_query($conn, $select_query);
      // reading the array and assigning the data from DB to variables
      while ($row = mysqli_fetch_assoc($result_query)) {
        $product_id = $row['product_id'];
        $product_name = $row['product_name'];
        $product_description = $row['product_description'];
        $produtc_price = $row['product_price'];
        $category_id = $row['category_id'];
        $brand_id = $row['brand_id'];
        $product_image1 = $row['product_image1'];

        // displaying the card
        echo "<div class='col-md-4 mb-3'>
            <div class='card'>
              <img class='card-img-top' src='./product_images/$product_image1' alt='Card image cap'>
              <div class='card-body'>
                <h5 class='card-title'>$product_name</h5>
                <p class='card-text'>$product_description</p>
                <a href='#' class='btn btn-success'>Add to Cart</a>
                <a href='product_details.php?product_id=$product_id' class='btn btn-dark'>View More</a>
              </div>
            </div>
          </div>";
      }
    }
  }
}


// Function for showing all products without any filter (PRODUCTS PAGE)
function showAllProducts()
{
  global $conn;
  // Check if the category and the brand are not isset then display the classic way
  if (!isset($_GET['category'])) {
    if (!isset($_GET["brand"])) {
      $select_query = "Select * from `products` order by rand()";
      $result_query = mysqli_query($conn, $select_query);
      // reading the array and assigning the data from DB to variables
      while ($row = mysqli_fetch_assoc($result_query)) {
        $product_id = $row['product_id'];
        $product_name = $row['product_name'];
        $product_description = $row['product_description'];
        $produtc_price = $row['product_price'];
        $category_id = $row['category_id'];
        $brand_id = $row['brand_id'];
        $product_image1 = $row['product_image1'];

        // displaying the card
        echo "<div class='col-md-4 mb-3'>
            <div class='card'>
              <img class='card-img-top' src='./product_images/$product_image1' alt='Card image cap'>
              <div class='card-body'>
                <h5 class='card-title'>$product_name</h5>
                <p class='card-text'>$product_description</p>
                <a href='#' class='btn btn-success'>Add to Cart</a>
                <a href='#' class='btn btn-dark'>View More</a>
              </div>
            </div>
          </div>";
      }
    }
  }

}


// Displaying products according to a specific CATEGORY
function showCategoryProduct()
{
  global $conn;
  if (isset($_GET['category'])) {

    $category_id = $_GET['category'];
    $select_query = "Select * from `products` where category_id=$category_id";
    $result_query = mysqli_query($conn, $select_query);
    // Checking if there is no data in this category:
    $num_of_rows = mysqli_num_rows($result_query);
    if ($num_of_rows == 0) {
      echo "<h2 class='text-center text-danger'>Sorry! No Products Found For This Category, Maybe Later</h2>";
    }
    // reading the array and assigning the data from DB to variables
    while ($row = mysqli_fetch_assoc($result_query)) {
      $product_id = $row['product_id'];
      $product_name = $row['product_name'];
      $product_description = $row['product_description'];
      $produtc_price = $row['product_price'];
      $category_id = $row['category_id'];
      $brand_id = $row['brand_id'];
      $product_image1 = $row['product_image1'];

      // displaying the card
      echo "<div class='col-md-4 mb-3'>
            <div class='card'>
              <img class='card-img-top' src='./product_images/$product_image1' alt='Card image cap'>
              <div class='card-body'>
                <h5 class='card-title'>$product_name</h5>
                <p class='card-text'>$product_description</p>
                <a href='#' class='btn btn-success'>Add to Cart</a>
                <a href='#' class='btn btn-dark'>View More</a>
              </div>
            </div>
          </div>";
    }
  }
}


// Displaying Products according to a specific BRAND
function showBrandProduct()
{
  global $conn;
  if (isset($_GET['brand'])) {

    $brand_id = $_GET['brand'];
    $select_query = "Select * from `products` where brand_id=$brand_id";
    $result_query = mysqli_query($conn, $select_query);

    // Checking if there is no data in this brand:
    $num_of_rows = mysqli_num_rows($result_query);
    if ($num_of_rows == 0) {
      echo "<h2 class='text-center text-danger'>Sorry! No Products Found For This Brand, Maybe Later</h2>";
    }

    // reading the array and assigning the data from DB to variables
    while ($row = mysqli_fetch_assoc($result_query)) {
      $product_id = $row['product_id'];
      $product_name = $row['product_name'];
      $product_description = $row['product_description'];
      $produtc_price = $row['product_price'];
      $category_id = $row['category_id'];
      $brand_id = $row['brand_id'];
      $product_image1 = $row['product_image1'];

      // displaying the card
      echo "<div class='col-md-4 mb-3'>
            <div class='card'>
              <img class='card-img-top' src='./product_images/$product_image1' alt='Card image cap'>
              <div class='card-body'>
                <h5 class='card-title'>$product_name</h5>
                <p class='card-text'>$product_description</p>
                <a href='#' class='btn btn-success'>Add to Cart</a>
                <a href='#' class='btn btn-dark'>View More</a>
              </div>
            </div>
          </div>";
    }
  }
}



function showViaSearch()
{
  global $conn;

  if (isset($_GET['search_data_product'])) {
    $search_value = $_GET['search_data'];
    $search_query = "Select * from `products` where product_keywords like '%$search_value%'";
    $result_query = mysqli_query($conn, $search_query);

    // Checking if there is no data in this category:
    $num_of_rows = mysqli_num_rows($result_query);
    if ($num_of_rows == 0) {
      echo "<h2 class='text-center text-danger'>No Matches</h2>";
    }
    // reading the array and assigning the data from DB to variables
    while ($row = mysqli_fetch_assoc($result_query)) {
      $product_id = $row['product_id'];
      $product_name = $row['product_name'];
      $product_description = $row['product_description'];
      $produtc_price = $row['product_price'];
      $category_id = $row['category_id'];
      $brand_id = $row['brand_id'];
      $product_image1 = $row['product_image1'];

      // displaying the card
      echo "<div class='col-md-4 mb-3'>
            <div class='card'>
              <img class='card-img-top' src='./product_images/$product_image1' alt='Card image cap'>
              <div class='card-body'>
                <h5 class='card-title'>$product_name</h5>
                <p class='card-text'>$product_description</p>
                <a href='#' class='btn btn-success'>Add to Cart</a>
                <a href='#' class='btn btn-dark'>View More</a>
              </div>
            </div>
          </div>";
    }
  }
}

?>