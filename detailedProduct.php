<?php
require('dbconnection.php');
session_start();
$login = false;
if (isset($_SESSION['userid'])) {
  $login = true;
}

if (isset($_GET['product_id'])) {
  $product_id = $_GET['product_id'];

  // Fetch detailed product information from the database based on the product_id
  $sql = "SELECT * FROM products WHERE product_id = '$product_id' ";
  $result = mysqli_query($conn, $sql);
  ?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Product Description | GlamUp Store</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="message.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />
  </head>
  <style>
  .card-image img {
    max-height: 100px; /* Set your desired height here */
    width: auto;  /* Maintain aspect ratio */
  }
</style>

  <body>

    <?php $page = "products";
    include('header.php') ?>
    <div id="alertContainer">
      <?php include('message.php') ?>
    </div>

    <!-- Product Description -->
    <?php

    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['product_id'];
        $name = $row['name'];
        $category = $row['category'];
        $price = $row['price'];
        $quantity = $row['quantity'];
        $desc = $row['description'];
        $img = $row['img_main'];
        $img2 = $row['img2'];
        $img3 = $row['img3'];
        $img4 = $row['img4'];
        ?>

        <div class="detailedProduct">
          <div class="detailedProduct-image">
            <div class="image-list">
              <img src="./assets/<?= $img; ?>" alt="<?php echo "$img" ?>" class="image-link active-image" />
              <img src="./assets/<?= $img2; ?>" alt="<?php echo "$img2" ?>" class="image-link " />
              <img src="./assets/<?= $img3; ?>" alt="<?php echo "$img3" ?>" class="image-link" />
              <img src="./assets/<?= $img4; ?>" alt="<?php echo "$img4" ?>" class="image-link" />
            </div>

            <div class="main-image">
              <img src="./assets/<?= $img; ?>" alt="<?php echo "$img" ?>" class="main-image-link active-main-image"
                id="product-image" />
              <img src="./assets/<?= $img2; ?>" alt="<?php echo "$img2" ?>" class="main-image-link" />
              <img src="./assets/<?= $img3; ?>" alt="<?php echo "$img3" ?>" class="main-image-link" />
              <img src="./assets/<?= $img4; ?>" alt="<?php echo "$img4" ?>" class="main-image-link" />
            </div>
          </div>

          <div class="detailedProduct-desc">
            <h2 class="product-name">
              <?php echo $name ?>
            </h2>
            <div class="rating">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star-half-stroke"></i>
            </div>
            <h4 class="product-price">Rs
              <?php echo $price; ?>
            </h4>

            <div class="line"></div>

            <div class="detailedProduct-desc_info">
              <p>
                <?php echo $desc; ?>
              </p>
            </div>


            <div class="detailedProduct-btns">
              <?php if ($login) {
                echo '<a style="background-color:#007Bff;" href="addtoCart.php?product_id=' . $row["product_id"] . '" class="addCart-btn">Add to Cart</a>';
              } else {
                echo '<a style="background-color:#007Bff;" href="login.php" class="addCart-btn" >Add to Cart</a>';
              }

              ?>

            </div>

            <div class="more-info">
              <h3>Category: <span>
                  <?php echo $category ?>
                </span></h3>
            </div>
          </div>
        </div>
      <?php }
    } else {
      echo "Product not found.";
    }
} else {
  echo "Invalid request.";
}
?>

 <!-- Recommended Products Section -->
<div class="recommended-products">
  <div class="recommended-products-title">
    <h1>Recommended Products</h1>
  </div>

  <div class="products-wrapper">
    <i id="left" class="fa-solid fa-angle-left change"></i>
    <div class="product-slider">
      <!-- Fetch recommended products from the database and dynamically generate HTML -->
      <?php
      $sql_recommend = "SELECT * FROM recommended_products LIMIT 8";
      $result_recommend = mysqli_query($conn, $sql_recommend);

      if ($result_recommend) {
        while ($row_recommend = mysqli_fetch_assoc($result_recommend)) {
          echo '<a href="recommended.php?product_id=' . $row_recommend['product_id'] . '" class="product-link">';
          echo '<div class="product-card">';
          echo '<div class="card-image">';
          echo '<img src="./assets/' . $row_recommend['img'] . '" alt="' . $row_recommend['name'] . '" draggable="false" />';
          echo '</div>';
          echo '<div class="card-content">';
          echo '<h3>' . $row_recommend['category'] . '</h3>';
          echo '<h4>' . $row_recommend['name'] . '</h4>';
          echo '<div class="rating">';
          echo '<i class="fa-solid fa-star"></i>';
          echo '<i class="fa-solid fa-star"></i>';
          echo '<i class="fa-solid fa-star"></i>';
          echo '<i class="fa-solid fa-star"></i>';
          echo '<i class="fa-solid fa-star"></i>';
          echo '</div>';
          echo '<p>Rs ' . $row_recommend['price'] . '</p>';
          echo '</div>';
          echo '</div>';
          echo '</a>';
        }
      } else {
        echo "NO DATA FOUND";
      }
      ?>
    </div>
    <i id="right" class="fa-solid fa-angle-right change"></i>
  </div>
</div>
  <?php include('footer.php') ?>


  <script src="app.js"></script>
  <script src="message.js"></script>
 
  <script src="imageSlider.js" defer></script>
