<?php
require('dbconnection.php');
session_start();

if (isset($_GET['product_id'])) {
  $product_id = $_GET['product_id'];

  // Fetch detailed product information from the database based on the product_id
  $sql = "SELECT * FROM recommended_products WHERE product_id = '$product_id'";
  $result = mysqli_query($conn, $sql);
  ?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Recommended Product | GlamUp Store</title>
    <link rel="stylesheet" href="style.css" />
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 0;
      }

      header {
        background-color: #333;
        color: white;
        padding: 10px;
        text-align: center;
      }

      #alertContainer {
        text-align: center;
        margin-top: 20px;
      }

      .recommendedProduct {
        max-width: 600px;
        margin: 20px auto;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
      }

      .recommendedProduct img {
        max-width: 100%;
        height: auto;
        border-radius: 5px;
        margin-bottom: 10px;
      }
    </style>
  </head>

  <body>
    <?php include('header.php') ?>
    <div id="alertContainer">
      <?php include('message.php') ?>
    </div>

    <!-- Recommended Product Description -->
    <?php

    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        // Display product details here as needed
        echo '<div class="recommendedProduct">';
        echo '<img src="./assets/' . $row['img'] . '" alt="' . $row['name'] . '">';
        echo '<h2>' . $row['name'] . '</h2>';
        echo '<p>Category: ' . $row['category'] . '</p>';
        echo '<p>Price: Rs ' . $row['price'] . '</p>';
        // Add other product details as needed
        echo '</div>';
      }
    } else {
      echo "Product not found.";
    }
    ?>

    <?php include('footer.php') ?>
  </body>

  </html>
<?php
} else {
  echo "Invalid request.";
}
?>
