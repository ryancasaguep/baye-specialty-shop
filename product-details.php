<?php
    require_once("product-count.php");
    require_once("function.php");
    require_once("connected.php");
    $product_id = $_GET["productId"];
    $select = "SELECT * FROM `product` where productId = '$product_id'";
    $result = mysqli_query($con, $select);
    while ($row = mysqli_fetch_assoc($result)){
        $product_id = $row["productId"];
        $product_name = $row["productName"];
        $product_brand = $row["productBrand"];
        $product_price = $row["productPrice"];
        $format_price = number_format($product_price);
        $product_image = $row["productImage"];
        $sc_id = $row["sub_category_id"];
    }
    if (isset($_POST['add-to-cart'])) {
        if (!isset($_SESSION["user"])) {
            header("location: login.php");
        }else {
            if (isset($_POST["addItem"])) {
                // User wants to add a product to their cart
                $product_id = $_POST["addItem"];
                $user_id = $_SESSION["userId"];
    
                // Check if the product already exists in the cart for the current user
                $selectQuantityQuery = "SELECT userQuantity FROM cart WHERE userId = '$user_id' AND productId = '$product_id'";
                $result = mysqli_query($con, $selectQuantityQuery);
                if ($row = mysqli_fetch_assoc($result)) {
                    $quantity = $row['userQuantity'] + 1; // Increment the quantity if the product exists
                    $updateQuantityQuery = "UPDATE cart SET userQuantity = '$quantity' WHERE userId = '$user_id' AND productId = '$product_id'";
                    mysqli_query($con, $updateQuantityQuery);
                } else {
                    $quantity = 1; // Set the quantity to 1 if the product doesn't exist in the cart
                    $insertQuery = "INSERT INTO cart (userId, productId, userQuantity) VALUES ('$user_id', '$product_id', '$quantity')";
                    mysqli_query($con, $insertQuery);
                }
            }
        }
    }
    
    
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
        <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Baye Speciality Shop</title>
        <style>
                *{
                    padding: 0;
                    margin: 0;
                    box-sizing: border-box;
                    font-family: 'Inter', sans-serif;
                }
                .navbar-option .user-container {
  position: relative;
}
                #activeUser {
  display: flex;
  justify-content: center;
  align-items: center;
  position: absolute;
  text-align: center;
  top: 0;
  right: 0;
  transform: translate(50%, -50%); /* Center horizontally and vertically */
  width: 10px;
  height: 10px;
  background-color:#22AA00;
  color: white;
  border-radius: 50%;
  font-size: 10px;
}
                .product-board {
                display: flex;
                margin: 1rem 4rem;
                }
                .product-board .box1 {
                flex: 1;
                width: 250px;
                height: 450px;
                margin: 0 auto;
                }
                .product-board .box1 img{
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    border-radius: 16px;
                    
                }
                .product-board .box2 {
                flex: 1;
                width: 500px;
                height: auto;
                margin-top: 1rem;
                }
                .product-board .box2 .brand-name{
                    color:#FF455E;
                    font-weight: 600;
                    font-size: 1.2rem;
                }
                .product-board .box2 .product-name{
                    font-weight: 500;
                    font-size: 1.875rem;
                    line-height: 1.4;
                }
                .product-board .box2 .product-price{
                    font-weight: 700;
                    font-size: 	1.375rem;
                    line-height: 32px;
                }
                .product-board .box2 .add-to-cart{
                    background-color: #ffda27;
                    padding: 5px 150px;
                    font-weight: 600;
                    font-size: 	1rem;
                    line-height: 32px;
                    border-radius: 50px;
                    outline: none;
                    border: none;
                }
                .product-board .box2 .add-to-cart:hover{
                    background-color: #FFCC00;
                    padding: 5px 150px;
                    font-weight: 600;
                    font-size: 	1rem;
                    line-height: 32px;
                    border-radius: 50px;
                    outline: none;
                    border: none;
                }
                @media (max-width: 768px) {
                    .searchMsg .search-result{
  margin: 2rem 0 0 1rem;
}
.searchMsg .search-result .search{
  font-style: italic;
}
.searchMsg p{
    text-align: center;
    margin-top: 2rem;
    font-size: 1.4rem;
    font-style: normal;
}
.search-container{
  margin: 2rem 4rem 0 4rem;
}

    .navbar {
        height: 80px;
        padding: 10px;
    }

    .navbar .navbar-logo {
        margin-left: 1rem;
    }

    .navbar-options {
        margin-right: 0.5rem;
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
        width: 220px;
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
  margin: 1rem 2rem;
}
.container-footer .container-footer1{
  color: #808080;
  font-size: 0.8rem;
  font-weight: 600;
  margin: 0;
  padding: 0;
  text-transform: capitalize;
  text-align: start;
}
.container-footer .container-footer1 .title-footer{
  font-weight: 600;
  color: black;
  font-size: 1rem;

}
.container-footer .container-footer3{
  color: #808080;
  font-size: 0.8rem;
  font-weight: 600;
  margin: 0;
  padding: 0;
  text-transform: capitalize;
  text-align: start;
}
.container-footer .container-footer3 .title-footer{
  font-weight: 600;
  font-size: 1rem;
  color: black;
}

.footer-logo{
  width: 120px;
}
.footer-logo img{
  margin-left: 0.8rem;
  width: 100%;
  object-fit: contain;
}
.container-footer .social-logo{
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: 1rem;
  cursor: pointer;
  color: black;
}
.container-footer-justify h3{
  text-align:right;
}
.space-between{
  display: flex;
  justify-content:space-between;
  margin: 0 2rem;
  padding: 0;
}
.space-between p{
  font-size: 0.6rem;
  color: #808080;
}

    .mainCat .mc-row-scroll{
      overflow-x: auto;
      white-space: nowrap;
      padding-bottom: 2rem;
      scrollbar-width: none;
    }
    .mainCat{
    display: flex;
    justify-content:center;
    padding:0.4rem 0 0 0 ;
}
.mainCat button{
    margin-left: 2rem;
}
    .mc-row-scroll::-webkit-scrollbar {
  display: none;
}
.product-board {
                display: block;
                margin: 1rem 2rem;
                align-items: center;
                }

                .product-board .box1 {
                flex: 1;
                width: 100%;
                height: 450px;
                }
                .product-board .box1 img{
                    width:100%;
                    height: 100%;
                    object-fit: contain;
                    border-radius: 16px; 
                }
    .product-board .box2 {
                width: 100%;
                height: auto;
                margin-top: 1rem;
                }
    .product-board .box2 .add-to-cart{
                    background-color: #ffda27;
                    padding: 12px;
                    font-weight: 600;
                    font-size: 	1rem;
                    line-height: 32px;
                    border-radius: 50px;
                    outline: none;
                    border: none;
                    width: 100%;
                    margin: 2rem 0 1rem 0;
                }
                .prod-row {
    display: flex;
    flex-wrap: nowrap;
  }

  .prod-row .prod-card {
    width: 200px;
    height: 300px;
    align-items: center;
    flex-shrink: 0;
  }

  .prod-row .prod-card .prod-name {
    font-size: 0.9rem;
    font-weight: 500;
    line-height: 1.4;
    max-width: 100%;
    word-wrap: break-word;
    margin: 0.2rem 0 0.2rem 0.2rem;
    white-space: normal; /* Allow text to wrap normally */
  }
  .prod-row .prod-card .brand-name{
    color: #FF455E;
    font-weight: 600;
    font-size:1rem;
    line-height: 1.4;
    max-width: 100%;
    word-wrap: break-word;
    text-transform: uppercase;
    margin:0.2rem 0 0 0.2rem;   
    white-space: normal; /* Allow text to wrap normally */

  }   
  .prod-row-scroll {
  overflow-x: auto;
  white-space: nowrap;
  padding-bottom: 1.5rem;
  scrollbar-width: none;
}
}

    @media (max-width: 588px) {
      .navbar {
    background-color: white;
    padding: 0;
    height: 60px;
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
    margin-left: 1rem;
}
.navbar .navbar-logo img{
    width: 80px;
}
.navbar-options {
        margin-right: 0.5rem;
        margin-bottom: 0.8rem;
        flex-wrap: wrap;
    }
.navbar-option {
        margin-right: 1rem;
        margin-bottom: 0.5rem;
    }
    .navbar-option-search{
        margin-right: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .navbar-option-search form input {
        width: 100px;
        margin-right: 0rem;
    }

    .navbar-option-search form i {
        font-size:1rem ;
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
.navbar-option .user-container .fa-user {
    color: #FFCC00;
    font-size: 1.2rem;
}
.navbar-option .cart-container img {
width: 16px;
height: auto;
cursor: pointer;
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
.head-row .categories .category{
      font-weight: 600;
      font-size: 1.5rem;
      margin: 0;
      padding: 0;
  }
  .head-row .categories img{
    margin-bottom: 0.5rem;
    padding: 0;
    display: inline-block;
    width: 20px;
    height: auto;
    vertical-align: middle; /* Add this line to align the image vertically */    
}
.head-row .categories .sub-category{
  margin-top: 0.2rem;
  display: inline-block;
  vertical-align: middle;
  font-size: 1rem;
  font-weight: 600;
  color: #FFCC00;
  margin-left: 0.2rem;
}
.container-row{
      margin: 0 1rem;
      display: flex;
      flex-direction: column;
      height: auto;
      border-top: 1.5px solid #E2DFE8;
  }
  .product-board .box1 {
                flex: 1;
                width: 100%;
                height: 450px;
                }
                .product-board .box2 .add-to-cart{
                    background-color: #ffda27;
                    padding: 10px;
                    font-weight: 600;
                    font-size: 	1rem;
                    line-height: 32px;
                    border-radius: 50px;
                    outline: none;
                    border: none;
                    width: 100%;
                    margin: 2rem 0 1rem 0;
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
                <a href="account.php?account">
                    <i class="fa-regular fa-user fa-xl"></i>
                    <?php
                        if(isset($_SESSION["userId"])){
                            echo "<span id='activeUser'></span>";
                        }
                    ?>
                </a>
                </div>
            </div>
            <div class="navbar-option">
            <div class="cart-container">
                <a href="cart.php"><img id="cartImage" src="./uploads/main_categories/VECTOR.png" alt=""  onclick="hideNotif()"></a>
                <span id="notificationCount"></span>
            </div>
            </div>
        </div>
    </nav>
    <!-- NAVBAR -->
        <div class="mainCat">
        <?php
                $select = "SELECT * FROM `main_category`";
                $result = mysqli_query($con,$select);
                echo "<div class='mc-row-scroll'>";

                while ($row = mysqli_fetch_assoc($result)){
                    $mc_id = $row["main_category_id"];
                    $mc_name = $row["main_category_name"];
                    echo "<a href=index.php?main_category_id=$mc_id><button type='button'>$mc_name</button></a>";
                  }
                  echo "</div>";

            ?>
        </div>
            <?php
                
                    if (isset($_POST["search-button"])){
                        searchProduct();
                    } else {
                        echo '<div class="product-board">';
                        echo '<div class="box1">';
                            echo "<img src='./uploads/products/$product_image'>";
                        echo '</div>';
                        echo '<div class="box2">';
                        echo "<p class='brand-name'>$product_brand</p>";
                        echo "<p class='product-name'>$product_name</p>";
                        echo "<p class='product-price'>PHP $format_price.00</p>";

                        

                        
                    echo "<form method='post' action='product-details.php?productId=$product_id'>
                    <input type='hidden' name='addItem' value='$product_id'>
                    <button id='reservedBtn' class='add-to-cart' name='add-to-cart' type='submit'>ADD TO CART</button>
                    </form>";
                    

                      echo '</div>';
                    echo '</div>';

                    relatedProduct();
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




        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            // Update the notificationCount element
            const notificationCount = document.getElementById('notificationCount');
            const productCount = <?php echo isset($_SESSION["productCount"]) ? $_SESSION["productCount"] : 0; ?>;
            notificationCount.textContent = productCount;

            if (productCount > 0) {
                notificationCount.style.display = 'inline-block'; // Display the notification count if count is greater than 0
            } else {
                notificationCount.style.display = 'none'; // Hide the notification count if count is 0
            }
        </script>


        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>




