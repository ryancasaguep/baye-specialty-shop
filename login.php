<?php
    require_once("connected.php");
    require_once("function.php");
    require_once("product-count.php");
    if(isset($_SESSION["user"])){
        header("location: index.php");
    }
    if (isset($_POST["loginBtn"])){
        $email = $_POST["email"];

        $pass = md5($_POST["password"]);
        $select1 = "SELECT * FROM `user` WHERE userId = 1 AND userEmail = '$email' AND userPassword = '$pass'";
        $result1 = mysqli_query($con, $select1);
        $row1 = mysqli_fetch_assoc($result1);
        if ($row1) {
            $error[] = "Email does not matched!";
        }else{
        $select = "SELECT * FROM `user` WHERE userEmail = '$email'";
        $result = mysqli_query($con, $select);
        $row = mysqli_fetch_assoc($result);
        if ($row){
            if($pass === $row["userPassword"]){
              $_SESSION["user"] = "login";
              $_SESSION["fName"] = $row["firstName"];
              $_SESSION["userId"] = $row["userId"];
              header("location: index.php");
            }else{
                $error[] = "Password does not matched!";
            }
        }else{
            $error[] = "Email does not matched!";
        }
    } 
        
    }
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <!-- BOOTSTRAP LINK -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">


    <!-- Bootstrap CSS -->

    <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Login | Baye Speciality Shop</title>   
    <style>
                        body{
                            background-color: #fbfbfb;
                            padding: 0;
                            margin: 0;
                            box-sizing: border-box;
                        }
                        .contain{
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            margin: 1rem 0;
                            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        }
                        .custom-modal {
                            background-color: #ffff;
                            width: 500px; /* Customize the width of the modal */
                            height: auto; /* Customize the height of the modal */
                            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
                            border-radius: 26px;
                            }
                            .modal-title {
                            text-align: center;
                            margin-top: 1.8rem;
                            color: #FFCC00;
                            }

                            .modal-sub {
                            text-align: center;
                            color: grey;
                            }

                            .modal-body {
                            margin: 0 2rem 0 2rem;
                            }
                            .group-form:not(:first-child) {
                            margin-top: 1.5rem;
                            }

                            .group-form:first-child {
                            margin-top: 0;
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
                            height: 45px;
                            padding: 0 0.8rem;
                            }

                            .group-form .control-form:focus {
                            border-color: #FFCC00;
                            outline: none;
                            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
                            }

                            .group-form .terms_privacy {
                            color: #FFCC00;
                            font-size: 0.9rem;
                            }

                            .group-form span {
                            color: grey;
                            font-size: 0.9rem;
                            }

                            .group-form-button {
                            margin-top: 3rem;
                            }

                            .group-form-button button {
                            width: 100%;
                            padding: 10px 0px;
                            background-color: #FFDE5B;
                            border: none;
                            font-weight: 600;
                            text-align: center;
                            border-radius: 50px;
                            cursor: pointer;
                            }
                            .group-form-button button:hover{
                            background-color: #ffe787;
                            }
                            .group-form-center{
                                margin-top: 1rem;
                                text-align: center;
                            }
                            .group-form-center .register a{
                                color: #FFCC00;
                            }
                            .errormsg{
                                text-align: center;
                                color: red;
                                font-weight: 600;
                                font-size: 1.2rem;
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
                <a href="cart.php"><img id="cartImage" src="./uploads/main_categories/VECTOR.png" alt=""  onclick="hideNotif()"></a>
                <span id="notificationCount"></span>
            </div>
            </div>
        </div>
    </nav>
      <?php
        if (isset($_POST["search-button"])){
        searchProduct();
        }else{
      ?>
        <div class="contain">
            <div class="custom-modal">
              <h3 class="modal-title">We’re thrilled to have you back!</h3>
              <p class="modal-sub">Please enter your details</p>
              <?php
                if (isset($error)){
                    foreach($error as $error){
                        echo "<div class=errormsg>$error</div>";
                    }
                }
              ?>
              <div class="modal-body">
                <form action="" method="POST">
                  <div class="group-form">

                    <input type="email"  name="email" class="control-form" id="email" placeholder="Enter Email">
                  </div>
                  <div class="group-form">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="control-form" id="password" placeholder="Enter Password">
                  </div>
                  <div class="group-form-button">
                    <button name="loginBtn">Login</button>
                  </div>
                  <div class="group-form-center">
                    <span>Don't have an account?</span><span class="register"><a href="register.php">Register</a></span>
                  </div>
                </form>
              </div>
            </div>
        </div>
    <?php
          }
    ?>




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

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
    -->
  </body>
</html>