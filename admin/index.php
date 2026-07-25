<?php
    require_once('adminclass.php');
    if (empty($_SESSION["admin"])){
        header("location: login.php");
      }
    $order_pending_total = $store->display_order_pending_for_dashboard();
    $order_to_ship_total = $store->display_order_to_ship_for_dashboard();
    $order_completed_total = $store->display_order_completed_for_dashboard();
    $products_total = $store->display_product_for_dashboard();
    $main_categories_total = $store->display_main_category_for_dashboard();
    $sub_categories_total = $store->display_sub_categories_for_dashboard();
    $users_total = $store->display_user_for_dashboard();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/bayeheart.png">
    <title>Admin</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>
<body id="dashboard" class="p-3 d-flex gap-3" style="background-color: #18191b;">
    <nav class="d-flex flex-column align-items-center">
        <img src="img/bayelogo.png" width="60%">
        <ul>
            <a href="index.php"><li data-active="dashboard"> <img src="img/dashboard.png"> <span>Dashboard</span> </li></a>
            <a href="orders.php"><li data-active="orders"> <img src="img/orders.png"> <span>Orders</span></li></a>
            <a href="categories.php"><li data-active="categories"> <img src="img/categories.png"> <span>Categories</span> </li></a>
            <a href="products.php"><li data-active="products"> <img src="img/products.png"> <span>Products</span> </li></a>
            <a href="users.php"><li data-active="users"> <img src="img/users.png"> <span>Users</span> </li></a>
            <div class="dropdown d-none">
                <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="img/menu.png" style="width: 25px"></button>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item text-center" href="logout.php"><button class="btn border border-danger rounded text-danger px-4">Logout</button></a></li>
                </ul>
            </div>
        </ul>
        <a href="logout.php" id="logout" class="mt-auto"><button class="btn btn-outline-danger px-4">Logout</button></a>

    </nav>

    <div class="contents">
    <h3 class="text-white">DASHBOARD</h3>
    <div class="dashboard text-white d-flex flex-column align-items-center justify-content-evenly gap-3 ">
        <div class="h-100 w-100">
           <a href="../index.php"><img src="img/bayelogo.png" width="190vh"></a> 
        </div>
        <div class="minard w-100 h-100 d-flex gap-3">
            <div class="w-100 border d-flex flex-column justify-content-between p-5">
                <div>
                    <h3>ORDERS TOTAL</h3>
                    <h6>pendings: <?php echo $order_pending_total; ?></h6>
                    <h6>to-ship: <?php echo $order_to_ship_total; ?></h6>
                    <h6>completed: <?php echo $order_completed_total; ?></h6>
                </div>

                <div class="align-self-end"><a class="dashboard-links" href="orders.php">go to orders <img src="img/orders.png" width="15px"></a></div>
            </div>
            <div class="w-100 border d-flex flex-column justify-content-between p-5">
                <div>
                    <h3>PRODUCTS TOTAL</h3>
                    <h6>products: <?php echo $products_total;?></h6>
                </div>
                
                <div class="align-self-end"><a class="dashboard-links" href="products.php">go to products <img src="img/products.png" width="15px"></a></div>
            </div>   
        </div>
        <div class="minard w-100 h-100 d-flex gap-3">
            <div class="w-100 border d-flex flex-column justify-content-between p-5">
                <div>
                    <h3>CATEGORIES TOTAL</h3>
                    <h6>categories: <?php echo $main_categories_total;?></h6>
                    <h6>sub-categories: <?php echo $sub_categories_total;?></h6>
                </div>
                
                <div class="align-self-end"><a class="dashboard-links" href="categories.php">go to categories <img src="img/categories.png" width="15px"></a></div>
            </div>  
            <div class="w-100 border d-flex flex-column justify-content-between p-5">
                <div>
                    <h3>USERS TOTAL</h3>
                    <h6>users: <?php echo $users_total;?></h6>
                </div>
                
                <div class="align-self-end"><a class="dashboard-links" href="users.php">go to users <img src="img/users.png" width="15px"></a></div>
            </div>  
        </div>
        
    </div>

        
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="script.js"></script>
    <script>
        highlight_link();
    </script>
</body>
</html>