<?php  
        require_once("connected.php");
        require_once("function.php");
        require_once("product-count.php");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <!-- BOOTSTRAP LINK -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        
        <link rel="stylesheet" href="style.css">
        <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Baye Speciality Shop</title>
<style>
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
        .hero-section{
        width: 100%;
        height: 300px;
    }
    .hero-section img{
        width: 100%;
        height: 100%;
        object-fit: cover;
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
    /* Customize scrollbar for .prod-row-scroll */
    .prod-row-scroll {
      overflow-x: auto;
      white-space: nowrap;
      padding-bottom: 1.5rem;
      scrollbar-width: none;
    }
    .container-more {
      display: flex;
      align-items: center;
      flex-direction: column;
    }
    .left-side {
      padding: 0;
      margin: 0;
      display: flex;
      align-items: flex-end; /* Align items at the bottom */
      width: 550px;
      position: relative;
    }
    .left-side .image-container {
      position: relative; /* Added position relative */
      width: 100%;
    }
    .left-side .image-container .title-mc{
        margin-bottom: 2rem;
        margin-right: 0.2rem;
        font-size: 2.2rem;
        font-weight: 500;
        display: inline-block;
        vertical-align: middle;    
    }
    .left-side .image-container .logo-heart{
        margin-bottom: 2rem;
        padding: 0;
        display: inline-block;
        width: 60px;
        height: auto;
        vertical-align: middle; 
    }
    .left-side .image-container img {
      width: 100%;
      height: auto;
      object-fit: contain;
      transition: transform 0.3s;
      border-radius: 18px;
    }

    .left-side .image-container .brand {
      position: absolute; /* Added position absolute */
      bottom: 0; /* Adjust the bottom position as needed */
      left: 0; /* Adjust the left position as needed */
      margin: 0; /* Remove the default margin */
      color: white;
      font-size: 16px;
      font-weight: bold;
      background-color: #FF455E;
      padding: 3px 12px;
    }

                            /* RIGHT SIDE OF CONTAINER MORE */
    .right-side {
        width: 500px;
        display: flex;
        flex-wrap: wrap;
        margin-top: 1rem;
        }

        .right-side .row {
        width: 100%;
        display: flex;
        margin-bottom: 2rem;
        }
        .right-side .row .column {
        width: 50%;
        padding: 10px;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        }
        .column .image-container{
            width: 70px;
            height: 70px;
            margin-left: 1rem;
        }
        .column .image-container img{
            padding: 0;
            width: 100%;
            height: auto;
        }
        .column .sc-title{
            margin-top: 2rem;
            margin-left: 0.2rem;
            font-weight: 500;
            font-size:0.9rem;
            line-height: 1.4;
            max-width: 100%;
            word-wrap: break-word;
            text-transform: capitalize;
        }
        .column a{
            text-decoration: none;
            color: black;
        }
        .right-side .link-skin{
            width: 100%;
        }
        a .skincare{
            width: 100%;
            height: 50px;
            margin: 0;
            padding: 10px 12px;
            border: none;
            outline: none;
            border-radius: 12px;
            font-weight: 600;
            background-color: #fcdc5f;
            cursor: pointer;
            line-height: 1.5;
        }
        .skincare:hover{
            background-color: #fce86d;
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
    .container-more {
      display: flex;
      align-items: center;
      flex-direction: column;
    }
    .left-side {
      padding: 0;
      margin: 0;
      display: flex;
      align-items: flex-end; /* Align items at the bottom */
      width: 100%;
      position: relative;
    }
    .right-side {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        margin-top: 1rem;
        }

        .carousel .title-carousel{
    font-size: 1.5rem;
    font-weight: 500;
    }

    .carousel-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 0 0.2rem;
        text-align: center;
        width: 120px;
        height: 180px;
        overflow: hidden;
        border-radius: 0px;
        transition: transform 0.3s, box-shadow 0.3s;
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
      .prod-row .prod-card{
        margin-right: 2.2rem;
        width: 200px;
        height: 300px;
        align-items:flex-start;
      }
      .head-row .see-all-button {
        padding: 0.5rem 1rem;
        padding: 7px 14px;
        font-size: 0.8375rem;
        background-color: #fcdc5f;
        border: none;
        border-radius: 9px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
        outline: none;
      }
      
      .see-all-button:hover {
        background-color: #fce86d;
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






    @media (min-width: 901px) {
      .carousel-sm {
        display: none;
      }

    }

    @media (max-width: 900px) {
      .carousel-lg {
        display: none;
      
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

    <div class="container-index">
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
            }else if(isset($_GET["main_category_id"])){
                $mc_id = $_GET["main_category_id"];
                
                require_once("main-category-details.php");
            }else if(isset($_GET["sub_category_id"])){
                $sc_id = $_GET["sub_category_id"];
                require_once("sub-category-details.php");
            }else{       
                echo '<div class="hero-section">
                <img src="./uploads/main_categories/index-hero.png" alt="">
                    </div>';
                    echo '<div class="carousel-lg">';
                    trendingCarouselLg();
                    echo '</div>';

                    // Display the carousel for screens less than 768px width
                    echo '<div class="carousel-sm">';
                    trendingCarouselSm();
                    echo '</div>';
                    allProduct();
                    containerMore();
            }
        ?>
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
 

    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- NOTIFICATION COUNT  -->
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
    <!-- BOOSTRAP LINK -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>