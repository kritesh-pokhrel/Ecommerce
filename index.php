<?php
require('dbconnection.php');
session_start();
$login = false;
if (isset($_SESSION['userid'])) {
  $login = true;
}
// Check if the database connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM products LIMIT 8";
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | Glamup</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="message.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
  body, h2, p {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f2f5;
    color: #333;
    line-height: 1.6;
  }

  .services {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1250px;
    margin: 0 auto;
  }

  .service {
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease-in-out;
  }

  .service:hover {
    transform: translateY(-5px);
  }
  .service-title{
    margin-top: 100px;

  }

  .service i {
    font-size: 2em;
    margin-bottom: 10px;
    color: #007bff; /* Bootstrap primary color */
  }

  .service h2 {
    margin-bottom: 10px;
    color: #333;
  }

  .service p {
    margin-bottom: 15px;
    font-size: 1em;
    color: #666;
  }

  /* Responsive grid */
  @media (max-width: 960px) {
    .services {
      grid-template-columns: 1fr;
    }
  }
  .product {
  position: relative;
  overflow: hidden;
}

.product {
  position: relative;
  overflow: hidden;
}

.product .overlay-icons {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  display: flex;
  flex-direction: column;
  justify-content: center; /* Center content vertically */
  align-items: center;
  background-color: rgba(255, 255, 255, 0.9); /* Light background */
  height:50%; /* Make the overlay taller */
  transform: translateY(-100%);
  transition: transform 0.3s ease;
}

.product:hover .overlay-icons {
  transform: translateY(0);
}

.overlay-icons i {
  color: #333; /* Dark text color */
  font-size: 24px;
  margin: 5px;
  cursor: pointer;
}

.product-buttons {
  display: flex;
  flex-direction: column;
  justify-content: center; /* Center buttons vertically */
  align-items: center;
  margin-top: 20px; /* Add a gap between buttons and top of the overlay */
}

.button {
  /* padding: 10px 20px; Make the button size consistent */
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.button.add-to-cart {
  background-color: #4CAF50; /* Green */
  color: white;
  margin-bottom: 10px; /* Add gap between buttons */
}

.button.view {
  background-color: #2196F3; /* Blue */
  color: white;
}


    body {
      margin: 0;
      font-family: Arial;
      background-color: #f4f4f4;
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 20px;
      justify-content: center;
    }

    .column {
      flex: 0 1 calc(23% - 20px);
      max-width: calc(23% - 20px);
      overflow: hidden;
      text-align: center;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      /* Subtle box shadow */
      border-radius: 10px;
      transition: transform 0.3s ease-in-out;
    }

    .column:hover {
      transform: scale(1.05);
    }

    .product-container {
      position: relative;
      cursor: pointer;

    }

    .add-to-cart-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      opacity: 0;
      transition: opacity 0.3s ease-in-out;
      box-sizing: border-box;
    }

    .product-container:hover .add-to-cart-container {
      opacity: 1;
      
    }

    .add-to-cart-button {
      background-color: #4CAF50;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
    }

    .product-container:hover .add-to-cart-container {
      display: block;
    }

    .product-info {
      margin-top: 8px;
    }

    .product-name {
      font-weight: bold;
      font-size: 2rem;
    }

    .product-price {
      color: #888;
      font-weight: bold;
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .product-img {
      width: 100%;
      height: auto;
    }

    .header {
      text-align: center;
      margin: 40px;
    }

    .view-button {
      background-color: #3498db;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
      margin-top: 10px;
    }


    * {
      margin: 0;
      padding: 0;
      font-family: Arial, Helvetica, sans-serif;
    }

    .box-items {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 30px;
      margin-top: 30px;
      flex-wrap: wrap;
    }

    .box-item-1 {
      background-image: url(./assets/10\ outfits\ navideños\ cómodos\ y\ calientitos\ para\ estar\ en\ casa.jfif);
      width: 400px;
      height: 500px;
      border: 1px solid black;
    }

    .text-box {
      display: block;
      margin-left: 20px;
      margin-top: 50px;
      color: white;
    }
     .

    .text-box-1x {
      position: static;
      display: block;
      left: 20px;
      bottom: 20px;
      margin-left: 20px;
      margin-top: 50px;

    }

    .box-item-1 img {
      width: 100%;
      height: 100%;
    }

    .box-item-2 {
      background-image: url(./assets/download\ \(7\).jfif);
      width: 300px;
      height: 500px;
      border: 1px solid black;
    }


    .box-item-2 img {
      width: 100%;
      height: 100%;
    }

   .

    .box-item-3 .box-3 {
      background-image: url(./assets/viber_image_2023-11-23_17-37-37-586.jpg);
      width: 400px;
      height: 250px;
      margin-bottom: 10px;
    }

    .box-item-3 .box-3 img {
      width: 100%;
      height: 100%;
    }

    .box-item-3 .box-4 {
      background-image: url(./assets/download\ \(6\).jpg);
      width: 400px;
      height: 240px;
      background-color: aqua;
      border: 1px solid black;
      margin-top: 10px;
    }

    .box-item-3 .box-4 img {
      width: 100%;
      height: 100%;
    }

    .box-item-1,
    .box-item-2,
    .box-3,
    .box-4 {
      background-size: cover;
      border: 1px solid white;
    }

    #button-arrow {
    border: 1px solid white;
    background: transparent;
    width: 120px;
    text-align: center;
    height: 50px;
    font-size: 15px;
    margin-top: 10px;
    cursor: pointer;
    color: white;
    border-radius: 4px;
    transition: background-color 0.3s, color 0.3s; /* Added transition property */
}

#button-arrow:hover {
    background-color: #ffff;
    color: black;
}



</style>  
<body>
  <?php $page = "index";
  include('header.php') ?>

  <div id="alertContainer">
    <?php include('message.php') ?>
  </div>
  <!-- Header Section -->
  <div class="header section-padding">
    <div class="header-content">
      <h1>Elevate <span style="color: #047BC3;">Your Style </span> Cozy Elegance! 

</h1>
      <p>
       

Discover the perfect blend of warmth and fashion with our exquisite collection of women's woolen clothes. Embrace the chilly days in style while staying comfortably snug in our luxurious range.
      </p>

      <div class="explore-button">
        <a href="products.php">Explore Now <i id="right-arrow" class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>

    <div class="header-image">
      <img src="./assets/Brown Grey Minimalist Fashion Sale Instagram Story.png" alt="groceries" />
    </div>
  </div>


  <!-- Products Section -->
  <div class="product-page">

    <div class="explore-category">
      <h2>OUR PRODUCTS</h2>
      <span>
Explore a diverse range of products that promise to satisfy your cravings and enhance your culinary journey with delightful offerings.</span>

      <!-- All Category -->
      <div  class="explore-products active-tab" id="all">

        <?php
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $product_id = $row['product_id'];
            $name = $row['name'];
            $category = $row['category'];
            $price = $row['price'];
            $desc = $row['description'];
            $img = $row['img_main'];
        ?>

            <div class="product" >
              <div class="product-image">
                <img src="assets/<?= $img; ?>" alt="<?php echo "$name" ?>" />
                <div class="overlay-icons">
                <div class="product-buttons">
  <?php
  if ($login) {
    echo '<a href="addtoCart.php?product_id=' . $row["product_id"] . '" class="addCart-btn button"><i class="fas fa-cart-plus"></i> Add to Cart</a>';
  } else {
    echo '<a href="login.php" class="addCart-btn button"><i style="color:white" class="fas fa- fa-cart-plus"></i> Add to Cart</a>';
  }
  ?>
<button style="margin-top: 5px; padding: 5px ; width: 180px; " onclick="window.location.href='detailedProduct.php?product_id=<?php echo $product_id; ?>'" class="button view"><i style="color:white;" class="fas fa- fa-eye"></i>View</button>
</div>

      
     
    </div>
              </div>
              <div class="product-content">
                <h3><?php echo $category ?></h3>
                <h4><?php echo $name; ?></h4>
                <!-- Rating Star Icons -->
                <div class="rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <p>Rs <?php echo $price; ?></p>
                
              </div>
            </div>

        <?php
          }
        } else {
          echo "NO DATA FOUND";
        } ?>

      </div>
    </div>
  </div>

  <section style="padding-top: 120px;" class="box-items">
      <div class="box-item-1">
        <!-- <img src="images.jpg" alt="">  -->
        <div class="text-box">
          <p class="text-box-1">On sale</p>
        <p >Discover a variety of stylish <br/> options to elevate your wardrobe.</p>
          <button onclick="myfunction()" type="button" id="button-arrow">Shop Now<i class="bx bx-right-arrow-alt"></i></button>
        </div>

        <div>

        </div>
      </div>

      <div class="box-item-2">
        <!-- <img src="images.jpg" alt=""> -->

        <div class="text-box-1x">
          <p  style="color: white;" class="text-box-1">On sale</p>
          
          <p style="color: white;">Explore our curated collection of clothing that combines comfort and fashion.</p>

          <button onclick="myfunction()" type="button" id="button-arrow">Shop Now<i class="bx bx-right-arrow-alt"></i></button>
        </div>
      </div>

      <div class="box-item-3">
        <div class="box-3">
          <!-- <img src="images.jpg" alt=""> -->
          <div class="text-box">
            <p class="text-box-1">On sale</p>
      
            <p class="text-box-2">Indulge in a world of <br/> fashionable clothing choices,</p>
            <button onclick="myfunction()" type="button" id="button-arrow">Shop Now<i class="bx bx-right-arrow-alt"></i></button>
          </div>
        </div>

        <div class="box-4">
          <!-- <img src="images.jpg" alt=""> -->
          <div class="text-box">
            <p class="text-box-1">On sale</p>
            <p class="text-box-2">Embark on a style journey with our <br/> diverse collection of trendy clothing options.</p>
            <button onclick="myfunction()" type="button" id="button-arrow">Shop Now<i class="bx bx-right-arrow-alt"></i></button>
          </div>
        </div>
      </div>
    </section>


  
<div class="service-title">
      <h1>Our Services</h1>
    </div>
<div class="services">
  <div class="service" id="pay">
    <i class="fas fa-wallet"></i>
    <h2>Pay Better</h2>
    <p>Speed through checkout and offset delivery emissions.</p>
  </div>

  <div class="service" id="track">
    <i class="fas fa-map-marker-alt"></i>
    <h2>Track Better</h2>
    <p>Get real-time delivery updates from cart to home in one place.</p>
  </div>

  <div class="service" id="shop">
    <i class="fas fa-shopping-cart"></i>
    <h2>Shop Better</h2>
    <p>Upgrade yourself with personal recommendations from the store.</p>
  </div>

  <div class="service" id="Device Optimization">
  <i class="fa fa-mobile" aria-hidden="true"></i>
    <h2>Device Optimization</h2>
    <p>Get the suitbale formate according to the capability of your devices.</p>
  </div>
</div>






  <?php include('footer.php') ?>
  <script src="app.js"></script>
  <script src="message.js"></script>

</body>

</html>