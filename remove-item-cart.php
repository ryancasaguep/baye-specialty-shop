<?php
session_start(); // Start the session
require_once("connected.php");

if (isset($_GET["removeProductId"]) && isset($_SESSION["userId"])) {
    $product_id = $_GET["removeProductId"];
    $user_id = $_SESSION["userId"];

    // Remove the product from the cart table for the specific user ID
    $deleteQuery = "DELETE FROM cart WHERE userId = '$user_id' AND productId = '$product_id'";
    // Execute the delete query
    if (mysqli_query($con, $deleteQuery)) {
        // Remove the product from the session variables
       
    } else {
        echo "Error deleting product from cart: " . mysqli_error($con);
    }
}
// Redirect back to the cart page
header("Location: cart.php");
exit;
?>
