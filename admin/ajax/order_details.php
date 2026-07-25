<?php
    require_once('../adminclass.php');
    if(isset($_POST['order_id'])){
        $order = $store->display_single_order($_POST['order_id']);
    }else{
        header("Location ../orders.php");
    }
?>

    <?php if($order != NULL){ ?>
        <?php if($order->isChecked == 0){?>
            <h5 class="mb-2">status:<span class="text-danger"> pending</span></h5>
        <?php }elseif($order->isChecked == 1){ ?>
            <h5 class="mb-2">status:<span class="text-warning"> to ship</span></h5>
        <?php }elseif($order->isChecked == 2){ ?>
            <h5 class="mb-2">status:<span class="text-success"> completed</span></h5>
        <?php }else{ ?>
            <h5 class="mb-2">status:<span class="text-danger"> cancelled</span></h5>
        <?php } ?>
        <h2>product: <?php echo $store->display_single_product($order->productId)->productName; ?></h2>
        <h6 class="mb-4">product price: ₱<?php echo $store->display_single_product($order->productId)->productPrice;?></h6>
        
        <h4>order qty: <?php echo $order->orderQty; ?> pc/s</h4>
        <h4>order price: total(₱<?php echo $store->display_single_product($order->productId)->productPrice * $order->orderQty;?>)</h4>
       

    <div class="mt-5">
        <h4 class="mb-2">Ordered by:</h4>
        <div class="row lh-lg"><h5 class="col-5"> Firstname: </h5><h5 class="col-1 text-warning"><?php echo $store->display_single_user($order->userId)->firstName; ?></h5></div>
        <div class="row lh-lg"><h5 class="col-5"> Surname: </h5><h5 class="col-1 text-warning"><?php echo $store->display_single_user($order->userId)->surName; ?></h5></div>
        <div class="row lh-lg"><h5 class="col-5"> Email: </h5><h5 class="col-1 text-warning"><?php echo $store->display_single_user($order->userId)->userEmail ?></h5></div>
        <div class="row lah-lg"><h5 class="col-5"> Contact number: </h5><h5 class="col-1 text-warning"><?php echo $store->display_single_user($order->userId)->contact ?></h5></div>
    <br>
        <div class="row lh-lg"><h5 class="col-5">Address:</h5>  <?php if($store->display_single_user($order->userId)->userAddress != NULL){ ?> <h5 class="col-5 text-warning"> <?php echo $store->display_single_user($order->userId)->userAddress; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?> </h5> </div>
        <div class="row lh-lg"><h5 class="col-5">City:</h5> <?php if($store->display_single_user($order->userId)->city != NULL){ ?> <h5 class="col-5 text-warning"> <?php echo $store->display_single_user($order->userId)->city; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?>  </div>
        <div class="row lh-lg"><h5 class="col-5">Zipcode:</h5> <?php if($store->display_single_user($order->userId)->zipcode != NULL){?> <h5 class="col-5 text-warning"> <?php  echo $store->display_single_user($order->userId)->zipcode; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?> </h5> </div>
    </div>
    <?php }else{ echo "<h3>no order</h3>";} ?>

    <?php if($order->isChecked != 2 && $order->isChecked != 3 ){?>
        <form method="post" class="mt-5">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="order_radio" id="flexRadioDefault1" value="all_goods" required>
                <label class="form-check-label text-success" for="flexRadioDefault1">
                    <?php if($order->isChecked == 0){ echo "Change order to TO-SHIP";?>
                    <?php }else{ echo "Change order to COMPLETED"; }?>  
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="order_radio" id="flexRadioDefault2" value="cancelled">
                <label class="form-check-label text-danger" for="flexRadioDefault2">Change order to CANCELLED (proceed w cautions)</label>
            </div>
            
            <input type="hidden" name="order_id_to_update" value="<?php echo $order->orderId?>">
            <input type="hidden" name="order_status_to_update" value="<?php if($order->isChecked == 0){echo 1; }elseif($order->isChecked == 1){echo 2 ;}else{ echo 3; }?>">

            <input type="submit" name="order_update_submit" value="Update" class="w-100 btn btn-warning mt-2">
        </form>
    <?php }?>