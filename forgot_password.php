<?php
session_start();
require('dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $useremail = filter_input(INPUT_POST, "email", FILTER_SANITIZE_SPECIAL_CHARS);
  $sql = "SELECT * from customers where email='$useremail'";
  $result = mysqli_query($conn, $sql);
  $num = mysqli_num_rows($result);

  if ($num == 1) {
    // Generate and send OTP (You may need to use a mailing library like PHPMailer for this)
    $otp = mt_rand(100000, 999999);
    $_SESSION['reset_otp'] = $otp;
    $_SESSION['reset_email'] = $useremail;

    // Update the customer table with the generated OTP
    $updateSql = "UPDATE customers SET otp='$otp' WHERE email='$useremail'";
    mysqli_query($conn, $updateSql);

    // Mail the OTP to the user's email address
    // Example using PHPMailer (you need to include the PHPMailer library)
    /*
        require 'PHPMailer/PHPMailerAutoload.php';
        $mail = new PHPMailer;
        $mail->isSMTP();
        $mail->Host = 'your-smtp-server.com';
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'tls';
        $mail->Username = 'your-email@example.com';
        $mail->Password = 'your-email-password';
        $mail->setFrom('your-email@example.com', 'Your Name');
        $mail->addAddress($useremail);
        $mail->Subject = 'Password Reset OTP';
        $mail->Body = 'Your OTP is: ' . $otp;
        $mail->send();
        */

    // Redirect to the OTP verification page
    header("location: verify_otp.php");
  } else {
    $_SESSION['message'] = "User doesn't exist";
  }
}
?>
<!-- Your HTML code for the Forgot Password form goes here -->


<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="message.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-top: 50px;
    }

    form {
      max-width: 400px;
      margin: 20px auto;
      padding: 20px;
      padding-top: 50px;
      padding-bottom: 50px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      box-sizing: border-box;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      background-color: #047BC3;
      color: #fff;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      border: 1px solid #047BC3
    }

    button:hover {
      background-color: #ffff;
      color: #047BC3;
      border: 1px solid #047BC3
    }
  </style>
</head>

<body>
  <?php include('header.php') ?>

  <h2>Forgot Password</h2>
  <?php include('message.php'); ?>
  <form action="forgot_password.php" method="POST">
    <label for="email">Enter your email:</label>
    <input type="email" name="email" required>
    <button type="submit">Send OTP</button>
  </form>

  <?php include('footer.php') ?>

</body>

</html>