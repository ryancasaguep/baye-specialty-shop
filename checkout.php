<?php
    require_once("connected.php");
    require_once("function.php");
    session_start();
  
    if (!isset($_SESSION["userId"])) {
        header("Location: login.php");
        exit;
    }
    if ($_SESSION["productCount"] < 1){
            header("location: cart.php");
            exit;
    }


    $user_id = $_SESSION["userId"];
    $select = "SELECT * FROM `user` WHERE userId = $user_id";
    $result = mysqli_query($con, $select);
    $row = mysqli_fetch_assoc($result);
    $address = $row["userAddress"];
    $mobile = $row["contact"];
    $city = $row["city"];
    $zip = $row["zipcode"];
    $fName = $row["firstName"];
    $surName = $row["surName"];
    $name1 = ucwords(strtolower($fName));
    $name2 = ucwords(strtolower($surName));

    
 

    if (isset($_POST["order_submit"])){
    $selectQuery = "SELECT cart.*, product.productName, product.productPrice FROM cart INNER JOIN product ON cart.productId = product.productId WHERE cart.userId = '$user_id'";
    $result = mysqli_query($con, $selectQuery);
    if(empty($address) || empty($city) || empty($zip) || empty($mobile) || !ctype_digit($mobile)){
        $error[] = "Please fill in all address fields correctly."; //LINE 36
        $showInterface1 = true; 
    }else{
        if ($result && mysqli_num_rows($result) > 0) {
            $total_price = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['productId'];
                $quantity = $row['userQuantity'];
                $product_price = $row['productPrice'];
                $total_price += $product_price * $quantity;
                // Insert into the orders table
                $insert = "INSERT INTO `orders`(`userId`, `productId`, `orderQty` ,`orderPrice`) VALUES ('$user_id', '$product_id', '$quantity', '$total_price' )";
                mysqli_query($con, $insert);
            }
    
            // Remove the products from the cart table
            $delete = "DELETE FROM cart WHERE userId = '$user_id'";
            $deleteResult = mysqli_query($con, $delete);
    
            if (!$deleteResult) {
                echo "Error removing products from cart: " . mysqli_error($con);
                exit;
            }
        }else {
            echo "No products in the cart.";
        }
            // Redirect to account.php

                $msg = "We will contact you shortly to confirm the details of your order.";
                $redirectUrl = "account.php";
            messageConfirm($msg, $redirectUrl);
        }
    }



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <!-- BOOTSTRAP LINK -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Baye Speciality Shop</title>
    <style>
            /* MODAL USER LOGIN/REGISTER */
             .modal-body{
                width: 80%;
            } 
            .group-form {
                margin-top: 1.5rem;
            }

            .group-form label {
            padding: 0rem 0.8rem;
            font-weight: 600;
            }
            .group-form .control-form {
            border: 1.5px solid grey;
            border-radius: 11px;
            display: block;
            width: 100%;
            height: 55px;
            padding: 0 0.8rem;
            }

            .group-form .control-form:focus {
            border-color: #FFCC00;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
            }

            .group-form-button button {
            width: 150px;
            margin-top: 1.2rem;
            padding: 14px 14px;
            background-color: #FFDE5B;
            border: none;
            font-weight: 600;
            text-align: center;
            border-radius: 13px;
            cursor: pointer;
            }
            .group-form-center{
                margin-top: 1rem;
                text-align: center;
            }
            .group-form-center .register a{
                color: #FFCC00;
            }
            .box1 .errormsg{
                text-align: center;
                color: red;
                font-weight: 600;
                font-size: 1.2rem;
            }
            
        </style>
<style>
.navbar{
    padding: 0;
}
.cart-container .fa-cart{
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #FFCC00;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    padding: 0;
}
.cart-container .fa-user{
    color: #FFCC00;
}
.boxContainer_2{
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
}
        /* BOX 1 */
.boxContainer_2 .box1{
    width: 200px;
    height: auto;
    flex: 2;
    overflow-y: auto;
    margin-left: 2rem;
}
.title{
    font-family: Arial, Helvetica, sans-serif;
    font-size: 3rem;
    margin: 2rem 0 0 2rem;
    font-weight: 400;
}
.box1 .title-box1{
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
}
.billing-details{
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    padding: 2rem;
    border-radius: 16px;
    line-height: 1.4;
}
.billing-details .name{
    font-weight: 600;
    font-size: 1.1rem;
    line-height: 1.4;
} 
.billing-details .container{
    display: flex;
    justify-content: space-between;
}
.billing-details .container button{
    margin-top: 1rem;
    padding:8px 12px;
    font-size: 1rem;
    font-weight: 100;
    background-color: transparent;
    border: 1px solid  black;
    border-radius: 13px;
    cursor: pointer;
}
.box1 .sub-title-box1{
    font-size:1.4rem;
    font-weight: 600;
}
.box1 .prod{
    width: 100%;
    height: auto;
    display: flex;
    padding-bottom: 1.2rem;
    border-bottom: 1.4px solid #E2DFE8;
    margin-top: 1.4rem;
}
.box1 .prod .prod-img{
    padding-right: 1rem;
    flex: 1;
}
.box1 .prod .prod-img img{
    width: 160px;
    height: 180px;
    object-fit: cover;
    border-radius: 1rem;
    mix-blend-mode: multiply;
}
.box1 .prod .prod-info{
    flex: 3;
    width: 300px;
    height: auto;
    padding-right: 5rem;
    position: relative;
    display: flex;
    flex-direction: column;
}
.box1 .prod .prod-info .prod-name{
    font-size: 1.5625rem;
    line-height: 30px;
    font-weight: 500;
    letter-spacing: -0.3px;
}
.box1 .prod .prod-info .prod-variety{
    font-size: 1.10rem;
    font-weight: 500;
    line-height: 24px;
    letter-spacing: -0.3px;
}
.box1 .prod .prod-info .prod-price{
    font-size: 1.20rem;
    font-weight: 600;
    line-height: 24px;
    letter-spacing: -0.3px;
}
.form-rectangle {
    padding: 0;
    margin: 0;
}
.form-rectangle .rectangle {
    height: 30px;
    width: 100px; /* Adjust the width as needed */
    border-radius: 8px; /* Adjust the border radius as needed */
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 17px 8px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    position: relative; /* Add position relative */
    margin-top: 1rem;
}
.rectangle button{
    background-color: transparent;
    border: none;
    cursor: pointer;
    font-size: 16px;
    padding: 8px;
    outline: none;
}
.prod-info .remove-link {
    position: absolute;
    bottom: 0.1rem;
    right: 0.5rem;
    margin: 0.5rem;
    color: black;
    text-decoration: none;
}
.prod-info .remove-link:hover{
    color: red;
}
.form-rectangle .rectangle .quantityCount{
    margin: 0 8px;
}

        /* BOX 2 */
.boxContainer_2 .box2{
    margin-right: 1.5rem;
    border-radius: 12px;
    flex: 1;
    width: 200px;
    height: auto;
    background-color: #FFFEF5;
    padding: 1.5rem;
}
.boxContainer_2 .box2 h3{
    font-size: 2rem;
}
.box2 .title-box2{
    text-align: center;
}
.product-row {
display: flex;
justify-content: space-between;
padding: 0.6rem 0;
}
.product-name {
    flex: 1;
}
.product-total {
    margin-left: 20px;
}
.prod{
    width: 100%;
    height: auto;
    display: flex;
    padding-bottom: 1.2rem;
    border-bottom: 1.4px solid #E2DFE8;
    margin-top: 1.4rem;
}
.prod .prod-img{
    position: relative;
    display: inline-block;
    margin-right: 1rem;
} 

.prod .prod-img .notifs {
position: absolute;
top: 0;
right: 0;
background-color: rgba(255, 222, 91, 0.8);
font-weight: 600;
color: black;
width: 20px;
height: 20px;
border-radius: 50%;
font-size: 12px;
text-align: center;
line-height: 20px;
}
.prod .prod-img img{
    width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 1rem;
    border: 1px solid #E2DFE8;
}
.prod .prod-info{
    flex: 3;
    width: 300px;
    height: auto;
    padding-right: 5rem;
    position: relative;
    display: flex;
    flex-direction: column;
}
.prod .prod-info .prod-name{
    font-size: 1rem;
    line-height: 1.4;
    font-weight: 500;
}
.prod .prod-info .prod-qty{
    margin: 0;
    font-size: 0.9rem;
    line-height: 30px;
    font-weight: 600;
}
.prod .prod-price{
    margin-top: 1.5rem;
    font-size: 0.9rem;
    font-weight:600;
    line-height: 1.4;
}
.prod .prod-sub {
    margin: 2rem 0;
}
.prod .prod-total{
    font-size: 1.1rem;
}
.order-container {
margin-top: auto;
}

    .EmptyCartMsg {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 10vh;
    }
    .prod-order {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    height: auto;
    display: flex;
    padding-bottom: 1.2rem;
    margin-top: 1.4rem;
}

.prod-sub-order {
    margin-right: auto;
}

.prod-total-text {
    margin-left: auto;
}
.box2 button {
    display: flex;
    align-items: center;
    justify-content:center;
    background-color: #ffff;
    border: none;
    cursor: pointer;
    font-size: 17px;
    font-weight: 600;
    padding: 16px 22px;
    border-radius: 16px;
    margin-top: 2rem;
    width: 100%;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease;
}
.box1  .group-form-button button:hover{
    background-color: rgba(255,222,91, 0.8);
    transition: background-color 0.3s ease;
}

.inline{
    display: flex;
}
.inline .group-form{
    margin-right: 2rem;
}
@media (max-width: 768px) {
    .navbar {
    background-color: white;
    padding: 0;
    height: 70px;
    position: relative;
    border-bottom: 1.4px solid #FFCC00;
}
.navbar .navbar-logo {
    top: 0;
    margin: 0;
    padding: 0;
    /* Set the desired width and height for the logo container */
    width: 80px;
    height: 80px;
    margin-left: 0.1rem;
}
.navbar .navbar-logo img{
    width: 80px;
}
.navbar-options {
        margin-right: 0.1rem;
        margin-bottom: 0.8rem;
        flex-wrap: wrap;
    }
.navbar-option {
        margin-right: 1rem;
        margin-bottom: 0.5rem;
    }
    .navbar-option-search{
        margin-right: 0.8rem;
        margin-bottom: 0.5rem;
    }

    .navbar-option-search form input {
        width: 180px;
        margin-right: 0rem;
    }

    .navbar-option-search form i {
        color: #FFCC00;
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        cursor: pointer;
    }
    .navbar-option-search:hover form input,
.navbar-option-search.show form input {
width: 180px;
height: 38px;
padding: 3px 12px;
border: 1.2px solid #FFCC00;
font-size: 0.9rem;
}
    .searchMsg .search-result{
font-size: 1.6rem;
font-weight: 500;
}
.searchMsg .search-result .search{
font-style: italic;
}
.searchMsg p{
    text-align: center;
    margin-top: 2rem;
    font-size: 0.9rem;
    font-style: normal;
}
.boxContainer_2{
    display: block;
    flex-wrap: wrap;
    align-items: flex-start;
}
.boxContainer_2 .box1{
    width: 100% ;
    height: auto;
    flex: 2;
    overflow-y: auto;
    margin-left: 0;
}
.boxContainer_2 .box2{
    margin-right: 1.5rem;
    border-radius: 12px;
    flex: 1;
    width: 100%;
    height: auto;
    background-color: #FFFEF5;
    padding: 1.5rem;
}
footer{
  background-color: #fbfbff;
  border-top: 1.4px solid #FFCC00;
  background-color: #fbfbff;
  border-top: 1.4px solid #FFCC00;
  position: absolute;
  top: 100%;
  right: 0;
  left: 0;
  bottom: 0;
  margin: 0;
}
.container-footer{
  display: flex;
  justify-content: space-between;
  margin: 1rem;
}
.container-footer .container-footer1{
  color: #808080;
  font-size: 0.6rem;
  font-weight: 600;
  margin: 0;
  padding: 0;
  text-transform: capitalize;
  text-align: start;
}
.container-footer .container-footer1 .title-footer{
  font-weight: 600;
  color: black;
  font-size: 0.8rem;

}
.container-footer .container-footer3{
  color: #808080;
  font-size: 0.6rem;
  font-weight: 600;
  margin: 0;
  padding: 0;
  text-transform: capitalize;
  text-align: start;
}
.container-footer .container-footer3 .title-footer{
  font-weight: 600;
  font-size: 0.8rem;
  color: black;
}

.footer-logo{
  width: 100px;
}
.footer-logo img{
  margin-left: 0.8rem;
  width: 100%;
  object-fit: contain;
}
.container-footer .social-logo{
  display: flex;
  align-items: center;
  justify-content:flex-start;
  margin-top: 1rem;
  cursor: pointer;
  color: black;
}
.container-footer .social-logo i{
    font-size: 1rem;
    margin-left: 0.8rem;
}
.container-footer-justify h3{
  text-align:right;
}
.space-between{
  display: flex;
  justify-content:space-between;
  margin: 0 1rem;
  padding: 0;
}
.space-between p{
  font-size: 0.5rem;
  color: #808080;
}
}

</style>
</head>
<body>
    <nav class="navbar">
            <a href="index.php">
                <div class="navbar-logo">
                    <img src="./uploads/main_categories/baye-logo3.2.png" alt="">
                </div>
            </a>
            <div class="navbar-options">
                <div class="navbar-option-search">
                    <form action="" autocomplete="off" method="post">
                            <input type="text" name="search" placeholder="Search">
                            <button name="search-button" id="search-button"><i class="fa-solid fa-magnifying-glass fa-lg"></i></button>       
                    </form>
                </div>

                <div class="navbar-option">
                    <div class="user-container">
                    <a href="account.php?account"><i class="fa-regular fa-user fa-xl"></i></a>
                    </div>
                </div>
                <div class="navbar-option">
                <div class="cart-container">
                    <a href="cart.php"><img id="cartImage" src="./uploads/main_categories/Vector.png" alt=""  onclick="hideNotif()"></a>
                </div>
                </div>
            </div>
    </nav>

    <h1 class="title">My Address</h1>
    <div class="boxContainer_2">
        <div class="box1">
            <?php
                // Flag variable to track the current state
                $showInterface1 = false;
                $showInterface2 = false;
                $showInterface3 = false;

                $error = []; // Array to store error messages

                if (!empty($address)) {
                    if (!isset($_POST['saveChanges']) && !isset($_POST['changeAddress'])) {
                        $showInterface2 = true;
                    }
                } else {
                    if (!isset($_POST['insertAddress'])) {
                        $showInterface1 = true;
                    }
                }
                // Check if the insert address form is submitted
                if (isset($_POST['insertAddress'])) {
                    $newAddress = $_POST['newAddress'];
                    $newMobile = $_POST['newMobile'];
                    $newCity = $_POST['newCity'];
                    $newZip = $_POST['newZip'];


                    // Check if the input field is empty
                    if (empty($newAddress) || empty($newMobile) || empty($newCity) || empty($newZip)) {
                        $error[] = "All field are required!";
                        $showInterface1 = true; // Retain Address Interface 1
                    }else if(!ctype_digit($newMobile)){
                        $error[] = "Invalid Mobile Number!";
                        $showInterface1 = true; // Retain Address Interface 1
                    }else {
                        // Save the new address in the user table
                        // ... (your code to update the user table with the new address)
                        $InsertAddress = "UPDATE `user` SET `userAddress`='$newAddress',`city`='$newCity',`zipcode`='$newZip' , `contact`='$newMobile' WHERE userId = '$user_id'";
                        $resultAddress = mysqli_query($con, $InsertAddress);
                            if ($resultAddress){
                                $address = $newAddress;
                                $mobile = $newMobile;
                                $city = $newCity;
                                $zip = $newZip;
                                $showInterface2 = true;
                            }
                    }
                }
                // Check if the save changes button is clicked
                if (isset($_POST['saveChanges'])) {
                    $updatedAddress = $_POST['updatedAddress'];
                    $updatedMobile = $_POST['updatedMobile'];
                    $updatedCity = $_POST['updatedCity'];
                    $updatedZip = $_POST['updatedZip'];


                    // Update the address in the user table
                    // ... (your code to update the user table with the updated address)

                    // Check if the input field is empty
                    if (empty($updatedAddress) || empty($updatedMobile) || empty($updatedCity) || empty($updatedZip)) {
                        $error[] = "All field are required!";
                        $showInterface3 = true; // Retain Address Interface 3
                    }else if(!ctype_digit($updatedMobile)){
                        $error[] = "Invalid Mobile Number!";
                        $showInterface3 = true; // Retain Address Interface 3
                    }else {
                        // Save the new address in the user table
                        // ... (your code to update the user table with the new address)
                        $UpdateAddress = "UPDATE `user` SET `userAddress`='$updatedAddress',`city`='$updatedCity',`zipcode`='$updatedZip' , `contact`='$updatedMobile' WHERE userId = '$user_id'";
                        $resultAddress = mysqli_query($con, $UpdateAddress);
                            if ($resultAddress){
                                $address = $updatedAddress;
                                $mobile = $updatedMobile;
                                $city = $updatedCity;
                                $zip = $updatedZip;
                                $showInterface2 = true;
                            }
                        }
                    }

                    // Check if the change button is clicked
                    if (isset($_POST['changeAddress'])) {
                        $showInterface3 = true;
                    }

                    // Display the address interfaces based on the flag variables
                    if ($showInterface1) {
                        // Address Interface 1
                        echo '<div class="modal-body">';
                            if (!empty($error)) {
                                echo '<div class="errormsg">';
                                foreach ($error as $errorMsg) { //LINE 565
                                    echo $errorMsg . '<br>';
                                }
                                echo '</div>';
                            }
                        echo '
                                <form action="" method="post">
                                    <div class="group-form">
                                        <label for="address">Address</label>
                                        <input type="text" name="newAddress" class="control-form" id="address" placeholder="Enter Street / Subdivision / Village*">
                                    </div>
                                    <div class="group-form">
                                        <label for="contact">Mobile</label>
                                        <input type="text" name="newMobile" class="control-form" id="contact" placeholder="Enter Mobile Number*">
                                    </div>
                                    <div class="inline">
                                        <div class="group-form">
                                            <label for="city">City</label>
                                            <input type="text" name="newCity" class="control-form" id="city" placeholder="Enter City*">
                                        </div>
                                        <div class="group-form">
                                            <label for="zip">Zipcode</label>
                                            <input type="text" name="newZip" class="control-form" id="zip" placeholder="Enter Zipcode*">
                                        </div>
                                    </div>
                                    <div class="group-form-button">
                                        <button name="insertAddress">Save Address</button>
                                    </div>
                                </form>';
                        echo '</div>';
                    }
                    if ($showInterface2) {
                        // Address Interface 2
                        echo '<div class="modal-body">';
                            echo '<div class="billing-details">
                                    <h3 class="title-box1">Where do you want this to be delivered?</h3>
                                    <p class="sub-title-box1">Billing Details</p>
                                    <div class="container">
                                        <div class="containe1">
                                            <p class="name">' . $name1 . ' ' . $name2 . '</p>
                                            <p class="name">' . $mobile . '</p>
                                            <p class="address">' . $address . ' ' . $city . ' ' .$zip . '</p>
                                        </div>
                                        <form action="" method="post">
                                            <div class="contain2">
                                                <button type="submit" name="changeAddress">Change</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>';     
                        echo '</div>';
                    } elseif ($showInterface3) {
                        // Address Interface 3
                        
                        echo '<div class="modal-body">';
                            if (!empty($error)) {
                                echo '<div class="errormsg">';
                                foreach ($error as $errorMsg) {
                                    echo $errorMsg . '<br>';
                                }
                                echo '</div>';
                            }

                            echo '<form method="post" action="">';
                        echo '<div class="group-form">';
                        echo '<label for="address">Address</label>';
                        echo '<input type="text" name="updatedAddress"   class="control-form" value="' . (isset($_POST['updatedAddress']) ? $_POST['updatedAddress'] : $address) . '"  placeholder="Enter Address*">';
                        echo '</div>';
                        echo '<div class="group-form">';
                        echo '<label for="contact">Mobile</label>';
                        echo '<input type="text" name="updatedMobile"   class="control-form" value="' . (isset($_POST['updatedMobile']) ? $_POST['updatedMobile'] : $mobile) . '"  placeholder="Enter Mobile Number*">';
                        echo '</div>';
                        echo '<div class="inline">';
                        echo '<div class="group-form">';
                        echo '<label for="city">City</label>';
                        echo '<input type="text" name="updatedCity"   class="control-form" value="' . (isset($_POST['updatedCity']) ? $_POST['updatedCity'] : $city) . '"  placeholder="Enter City*">';
                        echo '</div>';
                        echo '<div class="group-form">';
                        echo '<label for="zip">Zipcode</label>';
                        echo '<input type="text" name="updatedZip"  class="control-form" value="' . (isset($_POST['updatedZip']) ? $_POST['updatedZip'] : $zip) . '"  placeholder="Enter Zipcode*">';
                        echo '</div>';
                        echo '</div>';
                        echo '<div class="group-form-button">';
                        echo '<button type="submit" name="saveChanges">Save Changes</button>';
                        echo '</div>';
                        echo '</form>';
                        echo '</div>';

                        
                    }
                    // JavaScript function to show the address update form (Address Interface 3)
                    echo '<script>';
                    echo 'function showAddressForm() {';
                    echo 'document.getElementById("address-form").style.display = "block";';
                    echo '}';
                    echo '</script>';
                ?>
        </div>


                        <!-- BOX2 -->
        <div class="box2">
            <h3 class="title-box2">Order Summary</h3>
            <?php
                $selectQuery2 = "SELECT cart.*, product.productName, product.productPrice, product.productImage FROM cart INNER JOIN product ON cart.productId = product.productId WHERE cart.userId = '$user_id'";
                $result2 = mysqli_query($con, $selectQuery2);
                $total = 0;
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    // Display cart item details/
                    $quantity=  $row2['userQuantity'];
                    $product_image=  $row2['productImage'];
                    $product_id = $row2['productId'];
                    $product_name = $row2['productName']; 
                    $product_price = $row2['productPrice'];
                    $price = $product_price * $quantity;
                    $sub_total = number_format($price);
                    ?>
                        <div class="prod">
                            <div class="prod-img">
                                <img src="./uploads/products/<?php echo $product_image; ?>" alt="">
                                <span class="notifs"><?php echo "$quantity"; ?></span>
                            </div>
                            <div class="prod-info">
                                <p class="prod-name"><?php echo $product_name; ?></p>
                            </div>
                                <p class="prod-price"><?php echo "PHP $sub_total"; ?></p>
                                
                        </div>   
                    <?php
                     $total += $price;
                     $format_total = number_format($total);
                }
            ?> 
            <div class="prod">
                <div class="prod-info">
                    <p class="prod-sub">Subtotal</p>
                </div>
                <p class="prod-sub"><?php echo "PHP $format_total"; ?></p>
            </div>
            <div class="prod-order">
                <p class="prod-sub-order">Total</p>
                <p class="prod-total-order"><b><?php echo "PHP $format_total"; ?></b></p>
            </div>
            <?php 
                if (empty($address) || empty($city) || empty($zip) || empty($mobile) || !ctype_digit($mobile)){
                    echo '<style>                   
                    .box2 button:hover {
                        cursor:not-allowed;
                    }
                    </style>';
                }else{
                    echo '<style>                   
                    .box2 button:hover {
                        background-color:#ffe787;
                        cursor: pointer;
                    }
                    </style>';
                }
            ?>
            <form action="" method="post">
                <button class="order_submit" name="order_submit">Place Order</button>
            </form>

        </div>
    </div>

    <footer>
            <div class="container-footer">
            <div class="container-footer1">
                <p class="title-footer">company</p>
                <p>about</p>
                <p>carreers</p>
                <p>FAQ</p>
                <p>brand drectory</p>
                <p>brand guidelines</p>

            </div>
            <div class="container-footer2">
                <div class="footer-logo">
                    <img src="./uploads/main_categories/baye-logo3.2.png" alt="">
                </div>
                <div class="social-logo">
                    <i class="fa-brands fa-instagram fa-xl"></i>
                    <i class="fa-brands fa-facebook-f fa-xl"></i>
                    <i class="fa-brands fa-twitter fa-xl"></i> 
                    <i class="fa-brands fa-tiktok fa-xl"></i>            
                </div>
            </div>
            <div class="container-footer3">
            <p class="title-footer">customer service</p>
                <p>contact us</p>
                <p>way to shop</p>
                <p>return policy</p>
                <p>feedback</p>
            </div>
            </div>
        
            <div class="space-between">
                <p>Terms of Use  |  Privacy Policy</p>
                <p>Copyrights © 2023 Baye Specialty Shop. All Rights Reserved.</p>
            </div>
    </footer>


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
</body>
</html>