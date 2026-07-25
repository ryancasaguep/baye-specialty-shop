<?php
    require_once('adminclass.php');
    $orders = $store->display_orders("pending");
    $store->update_order_status();
  
    $url = 'http://worldtimeapi.org/api/ip';
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if ($data && isset($data['datetime'])) {
      $datetime = new DateTime($data['datetime']);
      $apiTimestamp = strtotime($datetime->format('Y-m-d H:i:s'));
    }else{
      $apiTimestamp = NULL;
    }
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
<body id="orders" class="p-3 d-flex gap-3" style="background-color: #18191b;">
    <nav class="d-flex flex-column align-items-center">
        <img src="img/bayelogo.png" width="60%">
        <ul>
            <a href="index.php"><li data-active="dashboard"> <img src="img/dashboard.png"> <span>Dashboard</span> </li></a>
            <a href="orders.php"><li data-active="orders"> <img src="img/orders.png"> <span>Orders</span></li></a>
            <ul class="order-list text-white mt-2 mb-3">
                <li data-id="pending"><span>pendings</span> <img class="list-image" src="img/bayeheart.png" width="25px"></li>
                <li data-id="to_ship"><span>to ship</span> <img class="list-image" src="img/bayeheart.png" width="25px"></li>
                <li data-id="completed"><span>history</span><img class="list-image" src="img/bayeheart.png" width="25px"></li>
            </ul>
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

    <div class="contents text-white">
        <h3 class="text-white">Orders</h3>
        <ul class="content-order-list order-list bg-danger rounded text-white d-none justify-content-between align-items-center p-2">
            <li data-id="pending">Pending</li>
            <li data-id="to_ship">To ship</li>
            <li data-id="completed">History</li>
        </ul>

        <div class="orders w-100" id="orders">
            <table class="table table-dark text-center">
                <tr>
                    <th>name</th>
                    <th>product</th>
                    <th>status</th>
                    <th></th>
                    <th></th>
                </tr>
            
                <?php if($orders != NULL){ ?>
                    <?php foreach($orders as $order){ ?>
                        <tr data-id="<?php echo $order->id ?>" class="align-middle">
                            <td class="text-break"><?php echo $store->display_single_user($order->userId)->firstName . " " .  $store->display_single_user($order->userId)->surName;?></td>
                            <td class="text-break"><?php echo $store->display_single_product($order->productId)->productName; ?></td>
                            <td class="status text-danger">pending</td>
                            
                            <td>
                                <?php if($store->getTimeAgo($apiTimestamp, $order->timestamp) != NULL){ echo $store->getTimeAgo($apiTimestamp, $order->timestamp); ?>
                                <?php }else{ echo "error"; } ?>
                            </td>

                        <td><button type="button" class="order_details_btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-id="<?php echo $order->orderId; ?>">details</button></td>

                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                    <div class="modal_order_details modal-content bg-dark">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">ORDER DETAILS</h1>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="order_details">Failed to get order</div>                                            
                                        </div>
                                    </div>
                            </div>
                        </div> <!-- modal -->

                        </tr>


                    <?php }?>
                <?php }else{ ?>
                    <tr><td colspan="6">no orders</td> </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
    <script>
        highlight_link();
        selected_order_list();
        print_order_list();
        order_details();
    </script>
</body>
</html>