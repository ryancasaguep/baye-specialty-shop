<?php
// Start the session and connect to the database
session_start();
require_once("connected.php");

// Check if the request parameters are present
if (isset($_POST["productId"]) && isset($_POST["quantity"])) {
  $productId = $_POST["productId"];
  $quantity = $_POST["quantity"];

  // Update the quantity in the cart table
  $user_id = $_SESSION["userId"];
  $updateQuery = "UPDATE cart SET userQuantity = '$quantity' WHERE userId = '$user_id' AND productId = '$productId'";
  $result = mysqli_query($con, $updateQuery);

  if ($result) {
    // Quantity updated successfully
    http_response_code(200);
  } else {
    // Error updating quantity
    http_response_code(500);
  }
} else {
  // Invalid request parameters
  http_response_code(400);
}
?>
