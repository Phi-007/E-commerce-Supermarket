<?php
include("../includes/connect.php");

if (isset($_POST['insert_cat'])) {
  $category_title = $_POST['cat_title'];
  // select from DB
  $select_query = "select * from `categories` where category_title='$category_title'";
  $result_select = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($result_select);
  if ($number > 0) {
    echo "<script>alert('This Category Already Exists!')</script>";

  } else {
    $insert_query = "insert into `categories` (category_title) values ('$category_title')";
    $result = mysqli_query($conn, $insert_query);

    if ($result) {
      echo "<script>alert('New Category Has Been Inserted Successfully!')</script>";
    }
  }
}
?>


<h3 class="text-center">Insert Categories Below</h3>
<form action="" method="post" class="mb-3">
  <div class="input-group w-90 mb-2">
    <span class="input-group-text bg-info" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
    <input type="text" class="form-control" placeholder="insert a category" name="cat_title" aria-label="Categories"
      aria-describedby="basic-addon1">
  </div>

  <div class="input-group w-10 mb-2 m-auto">
    <input type="submit" class="bg-info p-2 my-3 border-0" value="Click to Insert" name="insert_cat"
      style="border-radius: 5px">
    <!-- <button class="bg-info p-2 my-2 border-0" style="border-radius: 4px">Insert Category</button> -->
  </div>
</form>