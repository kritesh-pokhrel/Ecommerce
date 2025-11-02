<?php
require('dbconnection.php');
session_start();

if (isset($_GET['customer_id']) && isset($_GET['order_id']) && isset($_GET['new_status'])) {
    $customer_id = $_GET['customer_id'];
    $order_id = $_GET['order_id'];
    $new_status = $_GET['new_status'];

    // Update the order status in the database using prepared statements
    $sql = "UPDATE orders SET status = ? WHERE customer_id = ? AND order_id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $new_status, $customer_id, $order_id);

    if (mysqli_stmt_execute($stmt)) {
        // Respond with success message or appropriate response
        echo "Order status updated successfully to $new_status";
        exit();
    } else {
        // Respond with an error message
        echo "Error updating order status: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
