<?php
    require_once('../adminclass.php');
    if(isset($_POST['order_status'])){
        $order_status = $_POST['order_status']; 

        $orders = $store->display_orders($order_status);

        $url = 'http://worldtimeapi.org/api/ip';
        $response = file_get_contents($url);
        $data = json_decode($response, true);
        
        if ($data && isset($data['datetime'])) {
        $datetime = new DateTime($data['datetime']);
        $apiTimestamp = strtotime($datetime->format('Y-m-d H:i:s'));
        }else{
        $apiTimestamp = NULL;
        }
    }else{
        header("Location: ../orders.php");
    }
?>
<table class="table table-dark text-center">
    <tr>
        <?php if($order_status == "completed"){ echo "<th>#</th>"; }?>
        <th>name</th>
        <th>product</th>
        <th>status</th>
        <th></th>
        <th></th>
    </tr>

    <?php if($orders != NULL){ ?>
        <?php foreach($orders as $order){ ?>
            <tr data-id="<?php echo $order->orderId ?>" class="align-middle">
                <?php if($order_status == "completed"){ echo "<td>". $order->orderId ."</td>"; } ?>
                <td class="text-break"><?php echo $store->display_single_user($order->userId)->firstName . " " .  $store->display_single_user($order->userId)->surName;?></td>
                <td class="text-break"><?php echo $store->display_single_product($order->productId)->productName; ?></td>
                <td class="status <?php if($order->isChecked == 0){echo "text-danger";}elseif($order->isChecked == 1){echo "text-warning";}elseif($order->isChecked == 2){echo "text-success";}else{echo "text-danger";}?>">
                    <?php if($order_status == "pending"){ echo "pending";}elseif($order_status == "to_ship"){ echo "to ship";}else{if($order->isChecked == 2){ echo "completed"; }else{ echo "cancelled"; }}?>
                </td>
                
                <td>
                    <?php if($store->getTimeAgo($apiTimestamp, $order->timestamp) != NULL){ echo $store->getTimeAgo($apiTimestamp, $order->timestamp); ?>
                    <?php }else{ echo "error"; } ?>
                </td>

            <td><button type="button" class="order_details_btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-id="<?php echo $order->orderId; ?>">details</button></td>

            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                        <div class="modal-content bg-dark">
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

<script src="script.js"></script>
<script>
    order_details();
</script>