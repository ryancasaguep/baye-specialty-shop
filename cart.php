<?php 
   require_once("product-count.php");
   require_once("connected.php");
   require_once("function.php");
 

if (!isset($_SESSION["userId"])) {
    header("Location: login.php");
    exit;
}else{
    $user_id = $_SESSION["userId"];
}

if (isset($_POST["checkoutBtn"])){
    header("location: checkout.php");
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">   
        <link rel="stylesheet" href="style.css">
        <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Baye Speciality Shop</title>
<style>
.container-index{
    background-color: #FBFBFB;
}
.navbar-option .cart-container {
    position: relative;
    display: inline-block;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #FFCC00;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    padding: 0;
}
.navbar-option .cart-container img {
    width: 16px;
    height: auto;
    cursor: pointer;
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
        font-weight: 500;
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
    .box2 button {
        display: flex;
        align-items: center;
        justify-content: space-between;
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
        outline: none;
    }
    .box2 button:hover {
        background-color: #ffe787;
    }
    .box2 h3{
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

    .EmptyCartMsg {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 10vh;
    }
    
    @media (max-width: 588px) {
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
        width: 100%;
        height: auto;
        flex: 2;
        overflow-y: auto;
        margin: 0;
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
        width: 150px;
        height: 180px;
        object-fit: cover;
        border-radius: 1rem;
        mix-blend-mode: multiply;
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
.form-rectangle .rectangle {
        height: 20px;
        width: 80px; /* Adjust the width as needed */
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
        font-size: 12px;
        padding: 4px;
        outline: none;
    }
    .prod-info .remove-link {
        position: absolute;
        bottom: 0.1rem;
        right: 0.5rem;
        margin: 0.5rem;
        color: black;
        text-decoration: none;
        font-size: 0.7rem;
    }
}
</style>
    </head>
    <body>
    <!-- NAVBAR -->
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
                    <a href="cart.php"><img id="cartImage" src="./uploads/main_categories/Vector-white.png" alt=""  onclick="hideNotif()"></a>
                </div>
                </div>
            </div>
    </nav>
    <!-- NAVBAR -->
                <!-- CODE FOR INSERTING THE PRODUCT THAT THE USER CLICK -->
    <?php
        if (isset($_POST["search-button"])) {
            searchProduct();
            exit;
        }else{
            ?>
            <h1 class="title">My Cart</h1>
        <div class="boxContainer_2">
            <?php
            if (isset($_SESSION["userId"])) {
                $user_id = $_SESSION["userId"];
                $selectQuery = "SELECT cart.*, product.productName, product.productPrice, product.productImage FROM cart INNER JOIN product ON cart.productId = product.productId WHERE cart.userId = '$user_id'";
                $result = mysqli_query($con, $selectQuery);
                
                if (mysqli_num_rows($result) > 0){  
                    ?>
                    <div class="box1">
                        <?php 
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Display cart item details
                            $product_image = $row['productImage'];
                            $product_name = $row['productName']; 
                            $product_price = $row['productPrice'];
                            $product_id = $row['productId'];
                            $format_price = number_format($product_price);
                            $cartQuery = "SELECT userQuantity FROM cart WHERE userId = '$user_id' AND productId = '$product_id'";
                            $cartResult = mysqli_query($con, $cartQuery);
                            $cartRow = mysqli_fetch_assoc($cartResult);
                            $quantity = $cartRow ? $cartRow['userQuantity'] : 0;
                            
                        ?>
                        <div class="prod">
                            <div class="prod-img">
                                <img src="./uploads/products/<?php echo $product_image; ?>" alt="">
                            </div>
                            <div class="prod-info">
                                <p class="prod-name"><?php echo $product_name; ?></p>
                                <p class="prod-variety">Sizes: 550ml</p>
                                <p class="prod-price"><?php echo "₱" . $format_price;  ?></p>

                                <form  class="form-rectangle" method="post">
                                <div class="rectangle">
                                        <button name="minusBtn" class="minusBtn" data-product-id="<?php echo $product_id; ?>"><span>-</span></button>
                                            <?php
                                                    if (isset($_POST["minusBtn"]) || isset($_POST["plusBtn"])) {
                                                        echo '<span class="quantityCount" data-product-id="' . $product_id . '">' . $quantity . '</span>';
                                                    } else {
                                                        echo '<span class="quantityCount"> ' .  $quantity  . ' </span>';
                                                    }  
                                            ?>
                                        <button name="plusBtn" class="plusBtn" data-product-id="<?php echo $product_id; ?>"><span>+</span></button>
                                </div>
                                </form>
                                <a href="remove-item-cart.php?removeProductId=<?php echo $product_id; ?>" class="remove-link" onclick="resetQuantityCount('<?php echo $product_id; ?>')">Remove <i class="fa-regular fa-trash-can"></i></a>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="box2">
                        <h3>Cart Summary</h3>
                        <?php
                            $selectQuery2 = "SELECT cart.*, product.productName, product.productPrice, product.productImage FROM cart INNER JOIN product ON cart.productId = product.productId WHERE cart.userId = '$user_id'";
                            $result2 = mysqli_query($con, $selectQuery2);
                            $total = 0;
                            while ($row2 = mysqli_fetch_assoc($result2)) {
                                // Display cart item details
                                
                                $quantity=  $row2['userQuantity'];
                                $product_id = $row2['productId'];
                                $product_name = $row2['productName']; 
                                $product_price = $row2['productPrice'];
                                $format_price = number_format($product_price);
                                echo "<div class='product-row'>";
                                echo "<span class='product-name'>$product_name (<span class='quantity' id='quantity-$product_id'>$quantity</span>)</span>";
                                $sub_total = $product_price * $quantity;
                                $format_sub_total = number_format($sub_total);

                                echo "<span class='product-total' id='total-$product_id' data-product-price='$product_price'>$format_sub_total</span>";
                                echo "</div>";
                                $total += $sub_total;
                        
                            }
                            $format_total = number_format($total);
                            echo "<form action='' method='post'>";
                            echo "<button name='checkoutBtn' class='checkoutBtn'>Checkout  <span id='total'>$format_total</span></button>";
                            echo "</form>";
                        ?>
                    </div>
                    <?php
                }else{
                    $error[] = "Keep shopping and add something.";
                }
            }       
        }
        ?>
        </div>
                    <!-- DISPLAYING EMPTY MESSAGE -->
        <?php
        if (!empty($error)) {
            foreach ($error as $errorMessage) {
                echo '<h1 class="EmptyCartMsg">' . $errorMessage . '</h1>';
            }
        }
        ?> 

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


<script>
                const plusButtons = document.querySelectorAll(".plusBtn");
    const minusButtons = document.querySelectorAll(".minusBtn");

    plusButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const quantityCount = button.parentElement.querySelector(".quantityCount");
            const productId = button.getAttribute("data-product-id");
            let quantity = parseInt(quantityCount.textContent.trim()) || 0;
            quantity += 1;
            quantityCount.textContent = quantity;
            updateQuantity(productId, quantity);
        });
    });

    minusButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const quantityCount = button.parentElement.querySelector(".quantityCount");
            const productId = button.getAttribute("data-product-id");
            let quantity = parseInt(quantityCount.textContent.trim()) || 0;
            if (quantity > 1) {
                quantity -= 1;
            } else {
                quantity = 1;
            }
            quantityCount.textContent = quantity;
            updateQuantity(productId, quantity);
        });
    });

    function updateQuantity(productId, quantity) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "update-quantity.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Quantity updated successfully
                    console.log("Quantity updated");
                } else {
                    // Error updating quantity
                    console.error("Error updating quantity");
                }
            }
        };
        xhr.send("productId=" + productId + "&quantity=" + quantity);
    }

        
</script>

        








    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>



