<?php
session_start();
require_once("connected.php");


if (isset($_SESSION["userId"])) {
    $user_id = $_SESSION["userId"];

    // Retrieve and display the current product count for the user
    $selectQuery = "SELECT COUNT(*) AS product_count FROM `cart` WHERE userId = '$user_id'";
    $result = mysqli_query($con, $selectQuery);

    if ($row = mysqli_fetch_assoc($result)) {
        $product_count = $row["product_count"];
        $_SESSION["productCount"] = $product_count;
    }

    if (isset($_POST['add-to-cart'])) {
        if (isset($_POST["addItem"])) {
            $product_id = $_POST["addItem"];

            // Check if the product already exists in the cart for the current user
            $checkQuery = "SELECT COUNT(*) AS product_exists FROM `cart` WHERE userId = '$user_id' AND productId = '$product_id'";
            $checkResult = mysqli_query($con, $checkQuery);
            $checkRow = mysqli_fetch_assoc($checkResult);
            $product_exists = $checkRow["product_exists"];

            if ($product_exists == 0) {
                // Product doesn't exist in the cart, increment the count by one
                $product_count++;                
            }
            $_SESSION["productCount"] = $product_count;
        }
    }
}

?>
