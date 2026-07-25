<?php
    require_once("function.php");  
    require_once("connected.php");  
    require_once("product-count.php");
    if(!isset($_SESSION["user"])){
        header("location: login.php");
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
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://kit.fontawesome.com/4cb72d543c.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <link rel="icon" type="image/x-icon" href="./admin/img/bayeheart.png">
        <title>Baye Speciality Shop</title>
<style>
                            /* NAVBAR SECTION */
.navbar{
    padding: 0;
}
.navbar-option .user-container .fa-user {
    color: #ffff;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #FFCC00;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    padding: 0;
}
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

            .group-form-button .save-button{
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
            .errormsg{
                text-align: center;
                color: red;
                font-weight: 600;
                font-size: 1.2rem;
            }
            .group-form-button button:hover{
    background-color: rgba(255,222,91, 0.8);
    transition: background-color 0.3s ease;
}

.inline{
    display: flex;
}
.inline .group-form{
    margin-right: 2rem;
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
                    <a href="account.php?account"><i class="fa-regular fa-user fa-lg"></i></a>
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
                <!-- CODE FOR INSERTING THE PRODUCT THAT THE USER CLICK -->
                <!-- <a href="logout.php">Logout</a> -->
                
<?php
    // Check if a button is clicked
    if (isset($_GET['dashboard'])) {
        $selectedDashboard = $_GET['dashboard'];
    } else {
        $selectedDashboard = ''; // Default selected dashboard
    }
?>

<style>
    .user-dashboard {
        display: flex;
        height: 500px;
        width: auto;
    }

    .dashboard-1 {
        width: 30%;
        height: auto;
        margin-top: 1rem;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 16px;
    }
    .dashboard-1 button {
        width: 100%;
        padding: 8px;
        border-radius: 16px;
        margin-top: 0.6rem;
        background-color: transparent;
        border: none;
        font-size: 1.1rem;
        font-weight: 500;
        line-height: 1.5;
        color: black;
    }
    .dashboard-1 button i {
        margin-right: 1rem;
    }
    .dashboard-1 button.active {
        outline: none;
        background-color: #ffe787;
    }
    .dashboard-2 {
        width: 100%;
        height: auto;
        margin: 1rem;
    }
    .dashboard-2 button {
        background-color: transparent;
        border: none;
        margin-left: 1.5rem;
        border: none;
        border: 4px solid transparent; /* Add transparent border */
        transition: border-radius 0.3s;
    }
    .dashboard-2 button.active {
        border-radius: 4px;
   border-bottom: 4px solid #FFCC00;
    }
    .dashboard-2 .pending {
        width: 80%;
        height: auto;
        margin-top: 1rem;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 13px;
        padding: 5px 10px;
        padding: 10px;
    }
    .pending .order{
        font-size: 1.5rem;
        font-weight: 500;
        color: grey;
        display: inline;
    }
    .dashboard-2 .pending i{
        color: grey;
        margin-right:0.2rem;
    }
    .pending .order-id{
        margin-left: 0.5rem;
        font-size: 1.5rem;
        font-weight: 600;
        color: black;
        display: inline;
    }
    .pending .order-date{
        margin-left: 0.5rem;
        font-weight: 400;
        color: #7C8483;
        display: inline;
    }
    .dashboard-2 .pending img{
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #E2DFE8;
        margin: 0;
        padding: 0;
    } 
    .dashboard-2 .pending .wews {
    display: flex;
    align-items: center;
    margin-top: 1rem;
    margin-left: 0.5rem;
}

.dashboard-2 .pending .wews img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid #E2DFE8;
    margin-right: 1rem;
}

.dashboard-2 .pending .wews .order-info {
    display: flex;
    flex-direction: column;
}

.dashboard-2 .pending .wews .order-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
}

.dashboard-2 .pending .wews .order-qty {
    font-size: 0.9rem;
    font-weight: 500;
    color: grey;
    margin: 0;
}

.dashboard-2 .pending .wews .order-price {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
}


.container-pending{
    overflow-y: auto; /* Enable vertical scrolling */
    max-height: 400px; /* Set a maximum height for the container */
    margin-top: 1rem;
    margin-left: 1.5rem;
    margin-right: 5rem;
    scrollbar-width: none;
    scrollbar-color: red green;
}
.container-pending::-webkit-scrollbar {
  width: 8px;
  border-radius: 16px;
}
.container-pending::-webkit-scrollbar-thumb {
  background-color: #ffe787;
  border-radius: 10px;
}

.container-pending::-webkit-scrollbar-thumb:hover {
  background-color: #FFCC00;
}
.no-orders{
    text-align: center;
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
.user-dashboard {
        display: flex;
        height: 500px;
        width: auto;
    }
    .dashboard-2 {
        width: 100%;
        height: auto;
        margin: 0.5rem;
    }
    .dashboard-2 .pending {
        width: 100%;
        height: auto;
        margin-top: 1rem;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 13px;
        padding: 5px 10px;
        padding: 10px;
    }
    .container-pending{
    overflow-y: auto; /* Enable vertical scrolling */
    max-height: 400px; /* Set a maximum height for the container */
    margin-top: 1rem;
    margin-left: 1.5rem;
    margin-right: 1rem;
    scrollbar-width: none;
    scrollbar-color: red green;
}
}

</style>

<div class="user-dashboard">
    <div class="dashboard-1">
        <a href="account.php?dashboard=orders">
            <button <?php if ($selectedDashboard === 'orders' || isset($_GET['account']) || isset($_GET['status'])) echo 'class="active"'; ?>><i class="fa-solid fa-cart-shopping fa-lg"></i>Orders</button>
        </a>
        <a href="account.php?dashboard=account">
            <button <?php if ($selectedDashboard === 'account') echo 'class="active"'; ?>><i class="fa-regular fa-user fa-lg"></i>Account</button>
        </a>
        <a href="logout.php">
            <button <?php if ($selectedDashboard === 'logout') echo 'class="active"'; ?>><i class="fa-solid fa-arrow-right-from-bracket fa-lg"></i>Logout</button>
        </a>
    </div>
    <div class="dashboard-2">
        <!-- Content for Dashboard 2 based on the selectedDashboard value -->
        <?php
            if ($selectedDashboard === 'account') {
                // Content for Account dashboard
                echo "<h2>Account Dashboard</h2>";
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
                        echo '<button type="submit" name="saveChanges" class="save-button">Save Changes</button>';
                        echo '</div>';
                        echo '</form>';
                        echo '</div>';
            }else{
                  // Content for Orders dashboard
                  echo "<h2 class=order>Orders Dashboard</h2>";
                  echo '<a href="account.php?dashboard=orders&status=pending">
                      <button';
                      if ((isset($_GET['status']) && $_GET['status'] === 'pending') || isset($_GET['account']) || $selectedDashboard === 'orders') {
                        echo ' class="active"';
                    }
                  echo '>Pending</button>
                      </a>';
  
                  echo '<a href="account.php?status=ship">
                      <button';
                      if ((isset($_GET['status']) && $_GET['status'] === 'ship')) {
                        echo ' class="active"';
                    }
                  echo '>To Ship</button>
                      </a>';
  
                      echo '<a href="account.php?status=history">
                      <button';
                      if ((isset($_GET['status']) && $_GET['status'] === 'history')) {
                        echo ' class="active"';
                    }
                  echo '>History</button>
                      </a>';
            if (isset($_GET['status']) && $_GET['status'] === 'ship') {
                      // Query to retrieve the orders
        $sql = "SELECT o.orderId, o.productId, o.orderQty, o.orderPrice, DATE_FORMAT(o.timestamp, '%M %d, %Y at %l:%i %p') AS formatted_date, p.productName, p.productImage
        FROM orders AS o
        INNER JOIN product AS p ON o.productId = p.productId
        WHERE o.userId = $user_id AND o.isChecked = 1
        ORDER BY o.timestamp DESC";





// Execute the query
$result = $con->query($sql);

// Check if the query executed successfully
if ($result === false) {
    echo "Error executing query: " . $con->error;
} else {
    // Check if the user has any pending orders
    if ($result->num_rows === 0) {
        echo "<div class='container-pending'>";
                    echo "<p class='no-orders'>You have no orders to ship</p>";
        echo "</div>";
    } else {
        // Fetch the result and display the pending orders
        echo "<div class='container-pending'>";  
        while ($row = $result->fetch_assoc()) {
            $total = number_format($row["orderPrice"]);
            echo "<div class='pending'>";
            echo "<p class='order'>Order</p>";
            echo "<span class='order-id'>#" . $row["orderId"] . "</span>";
            echo "<br>";
            echo '<i class="fa-regular fa-calendar"></i>';
            echo '<span class="order-date">'.$row["formatted_date"].'</span>';
            echo "<br>";
            echo "<div class='wews'>";
            echo '<img src="./uploads/products/' . $row["productImage"] . '" alt="">';
            echo "<div class='order-info'>";
                echo "<p class='order-name'>" . $row["productName"] . "</p>";
                echo "<p class='order-qty'>Quantity: " . $row["orderQty"] . "</p>";
                echo "<p class='order-price'>Price: " . $total. "</p>";
                echo "</div>";
            echo "</div>";

            echo "</div>";
        }
        echo "</div>";
    }
}
                  }else if (isset($_GET['status']) && $_GET['status'] === 'history') {
                      // Query to retrieve the orders
        $sql = "SELECT o.orderId, o.productId, o.orderQty, o.orderPrice, DATE_FORMAT(o.timestamp, '%M %d, %Y at %l:%i %p') AS formatted_date, p.productName, p.productImage
        FROM orders AS o
        INNER JOIN product AS p ON o.productId = p.productId
        WHERE o.userId = $user_id AND o.isChecked = 2
        ORDER BY o.timestamp DESC";





// Execute the query
$result = $con->query($sql);

// Check if the query executed successfully
if ($result === false) {
    echo "Error executing query: " . $con->error;
} else {
    // Check if the user has any pending orders
    if ($result->num_rows === 0) {
        echo "<div class='container-pending'>";
                    echo "<p class='no-orders'>No order history found.</p>";
        echo "</div>";
    } else {
        // Fetch the result and display the pending orders
        echo "<div class='container-pending'>";  
        while ($row = $result->fetch_assoc()) {
            $total = number_format($row["orderPrice"]);
            echo "<div class='pending'>";
            echo "<p class='order'>Order</p>";
            echo "<span class='order-id'>#" . $row["orderId"] . "</span>";
            echo "<br>";
            echo '<i class="fa-regular fa-calendar"></i>';
            echo '<span class="order-date">'.$row["formatted_date"].'</span>';
            echo "<br>";
            echo "<div class='wews'>";
            echo '<img src="./uploads/products/' . $row["productImage"] . '" alt="">';
            echo "<div class='order-info'>";
                echo "<p class='order-name'>" . $row["productName"] . "</p>";
                echo "<p class='order-qty'>Quantity: " . $row["orderQty"] . "</p>";
                echo "<p class='order-price'>Price: " . $total. "</p>";
                echo "</div>";
            echo "</div>";

            echo "</div>";
        }
        echo "</div>";
    }
}
                  }else{

// Query to retrieve the orders
        $sql = "SELECT o.orderId, o.productId, o.orderQty, o.orderPrice, DATE_FORMAT(o.timestamp, '%M %d, %Y at %l:%i %p') AS formatted_date, p.productName, p.productImage
        FROM orders AS o
        INNER JOIN product AS p ON o.productId = p.productId
        WHERE o.userId = $user_id AND o.isChecked = 0
        ORDER BY o.timestamp DESC";





// Execute the query
$result = $con->query($sql);

// Check if the query executed successfully
if ($result === false) {
    echo "Error executing query: " . $con->error;
} else {
    // Check if the user has any pending orders
    if ($result->num_rows === 0) {
        echo "<div class='container-pending'>";
                    echo "<p class='no-orders'>You have no pending orders</p>";
        echo "</div>";
    } else {
        // Fetch the result and display the pending orders
        echo "<div class='container-pending'>";  
        while ($row = $result->fetch_assoc()) {
            $total = number_format($row["orderPrice"]);
            echo "<div class='pending'>";
            echo "<p class='order'>Order</p>";
            echo "<span class='order-id'>#" . $row["orderId"] . "</span>";
            echo "<br>";
            echo '<i class="fa-regular fa-calendar"></i>';
            echo '<span class="order-date">'.$row["formatted_date"].'</span>';
            echo "<br>";
            echo "<div class='wews'>";
            echo '<img src="./uploads/products/' . $row["productImage"] . '" alt="">';
            echo "<div class='order-info'>";
                echo "<p class='order-name'>" . $row["productName"] . "</p>";
                echo "<p class='order-qty'>Quantity: " . $row["orderQty"] . "</p>";
                echo "<p class='order-price'>Price: " . $total. "</p>";
                echo "</div>";
            echo "</div>";

            echo "</div>";
        }
        echo "</div>";
    }
}

                    }
                }
        ?>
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



