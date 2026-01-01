<?php
include("../includes/connect.php");

if (isset($_POST['insert_product_specs'])) {
    // accessing the input data
    $product_title = $_POST['product_title'];
    $description = $_POST['description'];
    $keyword = $_POST['keyword'];
    $categories_select = $_POST['categories_select'];
    $brands_select = $_POST['brands_select'];
    $product_price = $_POST['product_price'];
    $product_status = 'true';


    // accessing images
    $image1 = $_FILES['image1']['name'];
    $image2 = $_FILES['image2']['name'];
    $image3 = $_FILES['image3']['name'];

    // accessing images temp name
    $temp_image1 = $_FILES['image1']['tmp_name'];
    $temp_image2 = $_FILES['image2']['tmp_name'];
    $temp_image3 = $_FILES['image3']['tmp_name'];

    move_uploaded_file($temp_image1, "../product_images/$image1");
    move_uploaded_file($temp_image2, "../product_images/$image2");
    move_uploaded_file($temp_image3, "../product_images/$image3");

    // Insert Query
    $query = "Insert into `products` (product_name, product_description, product_keywords, category_id, brand_id, product_image1, product_image2, product_image3, product_price, date, status) values('$product_title', '$description', '$keyword', '$categories_select', '$brands_select', '$image1', '$image2', '$image3',  '$product_price', NOW(), '$product_status')";

    // Execute Query
    $result_query = mysqli_query($conn, $query);
    if ($result_query) {
        echo "<script>alert('Data Has Been Inserted Into the Database Successfully!')</script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products - Admin Dashboard</title>
    <!-- Stylesheet Link -->
    <link rel="stylesheet" href="../style.css">
    <!-- Bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>


<body style="background-color: rgb(220, 220, 222)">
    <div class="container mt-4">
        <h1 class="text-center mb-5" style="color: rgb(77, 50, 92)">Insert Products:</h1>
        <!-- Insert Products Form -->
        <form action="" method="post" enctype="multipart/form-data">
            <!--  Name Field -->
            <div class="form-outline mb-4 m-auto w-50">
                <label for="product_title" class="form-label">Product Name:</label>
                <input type="text" id="product_title" name="product_title" class="form-control"
                    placeholder="type the product name" required autocomplete="off">
            </div>

            <!-- Description -->
            <div class="form-outline mb-4 m-auto w-50">
                <label for="description" class="form-label">Description:</label>
                <input type="text" id="description" name="description" class="form-control"
                    placeholder="type the product description" required autocomplete="off">
            </div>

            <!-- Product Keyword -->
            <div class="form-outline mb-4 m-auto w-50">
                <label for="keyword" class="form-label">Product Keyword:</label>
                <input type="text" id="keyword" name="keyword" class="form-control"
                    placeholder="type the product keyword" required autocomplete="off">
            </div>
            <br>

            <!-- Categories Dropdown Menu -->
            <div class="form-outline mb-4 m-auto w-50">
                <select name="categories_select" id="" class="form-select">
                    <option value="">Select a Category:</option>
                    <!-- Fetching CATEGORIES Data From DB -->
                    <?php
                    $select_query = "Select * from `categories`";
                    $result_query = mysqli_query($conn, $select_query);
                    while ($row_data = mysqli_fetch_assoc($result_query)) {
                        $category_title = $row_data['category_title'];
                        $category_id = $row_data['category_id'];
                        echo "<option value='$category_id'>$category_title</option>";
                    }
                    ?>

                </select>
            </div>
            <!-- Brands Dropdown Menu -->
            <div class="form-outline mb-4 m-auto w-50">
                <select name="brands_select" id="" class="form-select">
                    <option value="">Select a Brand:</option>
                    <!-- Fetchin BRANDS Data From DB -->
                    <?php
                    $select_Query = "Select * from `brands`";
                    $result_Query = mysqli_query($conn, $select_Query);
                    while ($row_Data = mysqli_fetch_assoc($result_Query)) {
                        $brand_title = $row_Data['brand_title'];
                        $brand_id = $row_Data['brand_id'];
                        echo "<option value='$brand_id'>$brand_title</option>";
                    }
                    ?>
                </select>
            </div>
            <br>

            <!-- Image 1 -->
            <div class="form-outline mb-2 m-auto w-50">
                <label for="image1" class="form-label">Image 1:</label>
                <input type="file" id="image1" name="image1" class="form-control" autocomplete="off" required>
            </div>
            <!-- Image 2 -->
            <div class="form-outline mb-2 m-auto w-50">
                <label for="image2" class="form-label">Image 2:</label>
                <input type="file" id="image2" name="image2" class="form-control" autocomplete="off">
            </div>
            <!-- Image 3 -->
            <div class="form-outline mb-2 m-auto w-50">
                <label for="image3" class="form-label">Image 3:</label>
                <input type="file" id="image3" name="image3" class="form-control" autocomplete="off">
            </div>
            <br>

            <!-- Product Price -->
            <div class="form-outline mb-4 m-auto w-50">
                <label for="product_price" class="form-label">Product Price:</label>
                <input type="text" id="product_price" name="product_price" class="form-control"
                    placeholder="Enter the product price:" required autocomplete="off">
            </div>

            <!-- Submit Button -->
            <div class="form-outline mb-4 m-auto w-50">
                <input type="submit" name="insert_product_specs" class="btn btn-info mb-3" value="submit info"
                    style="position: relative; left: 40%; transform: translateX(-40)">
            </div>
        </form>

    </div>

</body>

</html>