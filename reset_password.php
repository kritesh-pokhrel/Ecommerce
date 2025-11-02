<?php
session_start();
require('dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_password = filter_input(INPUT_POST, "new_password", FILTER_SANITIZE_SPECIAL_CHARS);
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $useremail = $_SESSION['reset_email'];

    // Update the password in the database
    $sql = "UPDATE customers SET password='$hashed_password' WHERE email='$useremail'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['message'] = "Password reset successfully. You can now log in with your new password.";
        // Clear session variables
        unset($_SESSION['reset_otp']);
        unset($_SESSION['reset_email']);
        header("location: login.php");
    } else {
        $_SESSION['message'] = "Password reset failed. Please try again.";
    }
}
?>



<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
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
<?php  include ('header.php') ?>

    <h2>Password Reset</h2>
    <?php include('message.php'); ?>
    <form action="reset_password.php" method="POST">
        <label for="new_password">Enter your new password:</label>
        <input type="password" name="new_password" required>
        <button type="submit">Reset Password</button>
    </form>
</body>
<?php include('footer.php') ?>


</html>