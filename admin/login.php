<?php
    require_once("../connected.php");
    session_start();
    if (!empty($_SESSION["admin"])){
      header("location: index.php");
    }
    if (isset($_POST["loginBtn"])) {
        $email = $_POST["email"];
        $pass = md5($_POST["password"]);
    
        $select = "SELECT * FROM `user` WHERE userId = 1 AND userEmail = '$email' AND userPassword = '$pass'";
        $result = mysqli_query($con, $select);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            $_SESSION["admin"] = "login";
            header("location: index.php");
        } else {
            $error[] = "Invalid email or password!";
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
    <link rel="icon" type="image/x-icon" href="img/bayeheart.png">
    <title>Admin Login</title>
    <style>
        body{
            background-color: #fbfbfb;
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        .contain{
            height: 100vh;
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
            .custom-modal img {
              width: 200px;
              height: auto;
              display: block;
              margin: 0 auto;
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
            border: none;
            border-bottom: 1.5px solid grey;
            display: block;
            width: 100%;
            height: 45px;
            padding: 0 0.8rem;
            background-color: transparent;
            transition: border-color 0.3s;
            }

            .group-form .control-form:focus {    
            border-color: #ffcc00;
            outline: none;
            box-shadow: none;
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
            border-radius: 12px;
            cursor: pointer;
            outline: none;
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
      <?php
        if (isset($_POST["search-button"])){
        searchProduct();
        }else{
      ?>
        <div class="contain">
            <div class="custom-modal">
            <img src="../IMAGE/baye-logo3.2.png" alt="">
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
                    <label for="email">Email</label>
                    <input type="email"  name="email" class="control-form" id="email" placeholder="Enter Email">
                  </div>
                  <div class="group-form">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="control-form" id="password" placeholder="Enter Password">
                  </div>
                  <div class="group-form-button">
                    <button name="loginBtn">Login</button>
                  </div>
                </form>
              </div>
            </div>
        </div>
    <?php
          }
    ?>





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