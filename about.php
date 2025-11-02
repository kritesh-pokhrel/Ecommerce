<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Glamup</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer">


  <style>
    body {
    font-family: Arial, sans-serif;
  }
  .header {
    text-align: center;
    padding-left: 40px;
    padding-top: 40px;
    padding-bottom:40px;
    background-image: url();
    background-size: cover;
  }
  .sub-header {
    text-align: center;
    margin: 10px;
  }
  .header img {
    width: 97%; /* Make image responsive to the container size */
    height: 150%; /* Maintain aspect ratio */
    max-height: 400px; /* Set maximum height for the image */
    object-fit: cover; /* This will cover the area without stretching the image */
    border-radius: 10px; /* Optional: if you want rounded corners */
  }
  .content {
    display: flex;
    justify-content: space-around;
    margin: 20px;
  }
  .section {
    width: 45%;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 20px;
    margin: 10px;
    background-size: cover;
  }
  .section h2 {
    background-color: #f5f5f5;
    text-align: center;
    padding: 10px;
    margin: -20px -20px 20px -20px;
  }
  .button {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 20px 0;
    text-align: center;
    background-color: #000;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
  }

  * {
      box-sizing: border-box;
    }

    /* Style the body */
    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
    }

    .row {
      display: -ms-flexbox;
      display: flex;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      padding: 60px;
      margin-top: 80px;
    }

    .side {
      -ms-flex: 30%;
      flex: 30%;
      background-color: #f1f1f1;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Main column */
    .main {
      -ms-flex: 70%;
      flex: 70%;
      background-color: white;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Fake image, just for this example */
    .fakeimg {
      background-color: #aaa;
      width: 100%;
      padding: 20px;
      
    }

    @media screen and (max-width: 700px) {
      .row {
        flex-direction: column;
      }
    }

    @media screen and (max-width: 400px) {
      .navbar a {
        float: none;
        width: 100%;
      }
    }


    .container-fluid {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
            background-image: url('assets/bg.png'); /* Add your background image URL here */
            background-size: cover;
            background-attachment: fixed;
        }

        .container-fluid {
            padding: 5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 50vh;
        }

        .container {
            max-width: 800px;
            text-align: center;
        }

        .main-heading {
            font-size: 2.5rem;
            font-weight: bold;
            color: #fff;
        }

        .primary-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .primary-btn:hover {
            background-color: #0056b3;
        }

        .bi-arrow-right {
            margin-left: 0.5rem;
        }

        .text-white {
            color: #fff;
        }

        .text-decoration-none {
            text-decoration: none;
        }
  </style>
</head>

<body>
  <?php $page = "about";
  include('header.php') ?>
  <!-- About Us  -->
  <div class="header" >
  <img src="./assets/Gray Minimalist Fashion Big Sale Banner.png" alt="Clothing Display">
</div>
<div style="text-align: center; padding-top:80px; ">
<h1>About Us</h1>
<p>Know more about us and our product.</p>
</div>
<div class="content" style="padding-bottom: 80px; margin-top: 80px;">
  <div class="section">
    <h2>Our Vision</h2>
    <p>"Our vision is to become the leading online destination for sustainable, high-quality woolen apparel, redefining comfort and style for customers worldwide. We aim to foster a closer connection between nature and fashion, offering products that not only provide warmth and elegance but also promote ecological sustainability and ethical manufacturing practices."</p>
    <a href="#" class="button">Read More</a>
  </div>
  
  <div class="section">
    <h2>Our Mission</h2>
    <p>"Our mission is to provide our customers with an unparalleled selection of premium woolen clothing that combines contemporary fashion with traditional craftsmanship. We are committed to sourcing the finest natural fibers, supporting ethical production practices, and offering a seamless and engaging online shopping experience."</p>
    <a href="#" class="button">Read More</a>
  </div>
</div>



<div class="container-fluid">
        <div class="container">
            <div class="trib">
                <p id="tribute-info">
                    <h1 class="fw-bold text-white main-heading">
                    Fashioned for Tomorrow, Styled for Today.
                    </h1>
                    <!-- <div class="container">
                        <button class="btn p-3 mt-4 primary-btn"><a class="text-white text-decoration-none" href="#">Explore Now<i class="bi ms-2 bi-arrow-right"></i></a></button>
                    </div> -->
                </p>
            </div>
        </div>
    </div>

<div class="row">
  <div class="side">
    <h2>Glamup</h2>
    <h5 style="padding-bottom: 25px;">The Fashion Studio</h5>
    <div class="fakeimg" style="height:200px; ">Image
  </div>
 

  </div>
  <div class="main">
    <h2>Who We Are</h2><br/>
    <p>Welcome to GlamUp, where style meets substance, and every piece of clothing tells a story. At GlamUp, we're more than just a clothing store; we're your go-to destination for curated fashion that blends glamour with sustainability. Our commitment is to offer you a shopping experience that not only enhances your wardrobe but also aligns with your values.GlamUp isn't just a store; it's a lifestyle.<br/><br/>
     Join us on a journey where fashion, sustainability, and glamour converge. Step into GlamUp, where every piece tells a story, and your style becomes a statement.Elevate your wardrobe, redefine fashion, and let GlamUp be your trusted partner in the pursuit of timeless elegance and responsible living.Embrace the future of fashion with our tech-enhanced shopping experience. From virtual try-ons to personalized recommendations, GlamUp integrates cutting-edge technology to make your shopping journey seamless and enjoyable.
    </p>
    <br>
  


  </div>
</div>

  <?php include('footer.php') ?>
  <script src="app.js"></script>
</body>

</html>

