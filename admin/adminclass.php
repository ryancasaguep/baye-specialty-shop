<?php
// dito mo ilagay ryan bugok
session_start();
if (empty($_SESSION["admin"])){
    header("location: login.php");
  }
class adminStore{
    private $server = "mysql:host=localhost; dbname=baye_store";
    private $user = "root";
    private $password = "";
    private $options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ);
    protected $con;
    
    public function openConnection(){
        try{
            $this->con = new PDO($this->server, $this->user, $this->password, $this->options);
            return $this->con;
        }catch(PDOException $e){
            echo "there is some problem in the connection" . $e->getMessage();
        }
    }

    public function closeConnection(){
        $this->con = null;
    }
    // dashboard ***********************************************
    public function display_order_pending_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `orders` WHERE isChecked = ?");
        $stmt->execute([0]);
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_order_to_ship_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `orders` WHERE isChecked = ?");
        $stmt->execute([1]);
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_order_completed_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `orders` WHERE isChecked = ?");
        $stmt->execute([2]);
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_product_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `product`");
        $stmt->execute();
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_main_category_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `main_category`");
        $stmt->execute();
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_sub_categories_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `sub_category`");
        $stmt->execute();
        $total = $stmt->rowCount();
        return $total;
    }

    public function display_user_for_dashboard(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `user`");
        $stmt->execute();
        $total = $stmt->rowCount();
        return $total;
    }


    // orders *****************************************************************************
    public function getTimeAgo($apiTimestamp, $order_date) {
        if ($apiTimestamp != NULL){
            $sqlTimestamp = strtotime($order_date);
            $timeDifference = $apiTimestamp - $sqlTimestamp;
            $timeAgo = "";
        
            $minute = 60;
            $hour = $minute * 60;
            $day = $hour * 24;
            $week = $day * 7;
            $month = $day * 30;
            $year = $day * 365;
        
            if ($timeDifference < $minute) {
                $timeAgo = "just now";
            } elseif ($timeDifference < $hour) {
                $minutesAgo = floor($timeDifference / $minute);
                $timeAgo = $minutesAgo . " minute" . ($minutesAgo > 1 ? "s" : "") . " ago";
            } elseif ($timeDifference < $day) {
                $hoursAgo = floor($timeDifference / $hour);
                $timeAgo = $hoursAgo . " hour" . ($hoursAgo > 1 ? "s" : "") . " ago";
            } elseif ($timeDifference < $week) {
                $daysAgo = floor($timeDifference / $day);
                $timeAgo = $daysAgo . " day" . ($daysAgo > 1 ? "s" : "") . " ago";
            } elseif ($timeDifference < $month) {
                $weeksAgo = floor($timeDifference / $week);
                $timeAgo = $weeksAgo . " week" . ($weeksAgo > 1 ? "s" : "") . " ago";
            } elseif ($timeDifference < $year) {
                $monthsAgo = floor($timeDifference / $month);
                $timeAgo = $monthsAgo . " month" . ($monthsAgo > 1 ? "s" : "") . " ago";
            } else {
                $yearsAgo = floor($timeDifference / $year);
                $timeAgo = $yearsAgo . " year" . ($yearsAgo > 1 ? "s" : "") . " ago";
            }
        
            return $timeAgo;
        }else{
            return NULL;
        }

        
    }
    
    public function display_orders($status){

        if($status == "pending"){
            $status = 0;
            $cancelled = 0;
        }elseif($status == "to_ship"){
            $status = 1;
            $cancelled = 1;
        }else{
            $status = 2;
            $cancelled = 3;
        }

        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `orders` WHERE isChecked = ? OR isChecked = ? ORDER BY timestamp DESC");
        $stmt->execute([$status, $cancelled]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_single_order($order_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `orders` WHERE orderId = ?");
        $stmt->execute([$order_id]);
        $row = $stmt->fetch();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function update_order_status(){
        if(isset($_POST['order_update_submit'])){
            $order_id_to_update = $_POST['order_id_to_update'];
            $order_status_to_update = $_POST['order_status_to_update'];
            $order_cancelled = $_POST['order_radio'];

            
            if($order_status_to_update == 2){
                $order_qty = $this->display_single_product($this->display_single_order($order_id_to_update)->productId)->productQty - $this->display_single_order($order_id_to_update)->orderQty;
                $product_id = $this->display_single_order($order_id_to_update)->productId;
                
                $connection = $this->openConnection();
                $stmt = $connection->prepare("UPDATE `product` SET productQty = ? WHERE productId = ?");
                $stmt->execute([$order_qty, $product_id]);
            }


            if($order_cancelled == "cancelled"){
                $order_status_to_update = "3";
            }

            $connection = $this->openConnection();
            $stmt = $connection->prepare("UPDATE `orders` SET isChecked = ? WHERE orderId = ?");
           
            $stmt->execute([$order_status_to_update ,$order_id_to_update]);
            $row = $stmt->fetch();
            $total = $stmt->rowCount();
            if($total > 0){
                header ("Location: orders.php");
            }
            
        }
    }
    
    //categories ********************************************************
    public function check_category_exist($name){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM main_category WHERE main_category_name = ?");
        $stmt->execute([$name]);
        $total = $stmt->rowCount();
        if($total > 0){
            return $total;
        }
    }

    public function add_category(){
        if(isset($_POST['category_submit'])){
            $name = $_POST['category_name'];
            $subTitle = $_POST['category_subTitle'];

            if($this->check_category_exist($name) == 0){
                if (isset($_POST['croppedImage'])) {
                    $croppedData = $_POST['croppedImage'];
                  
                    $croppedData = str_replace('data:image/jpeg;base64,', '', $croppedData);
                    $croppedData = str_replace(' ', '+', $croppedData);
                
                    $croppedImage = base64_decode($croppedData);
                    $fileName = uniqid() . '.jpg';
                  
                    $targetDirectory = '../uploads/main_categories/';
                  
                    if (file_put_contents($targetDirectory . $fileName, $croppedImage)) {
                        $connection = $this->openConnection();
                        $stmt = $connection->prepare("INSERT INTO `main_category`(main_category_name, main_category_img, subTitle) VALUES (?, ?, ?)");
                        $stmt->execute([$name, $fileName, $subTitle]);
                        $total = $stmt->rowCount();
                        if($total > 0){
                            header("Location: categories.php");
                        }
                    } else {
                      echo '<div class="alert alert-danger" role="alert"> Error uploading image</div>';
                    }
                  } else {
                    echo '<div class="alert alert-danger" role="alert"> No image received</div>';
                  }
            }else{
                echo '<div class="alert alert-danger" role="alert"> Name already exist</div>';
            }
        }
    }

    public function display_categories(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM main_category ORDER BY main_category_id DESC");
        $stmt->execute();
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_single_category($id){

        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM main_category WHERE main_category_id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function edit_category($id){

        if(isset($_POST['cat_update_submit'])){
            if(isset($_POST['edit_category_name']) && !empty($_POST['croppedImage'])){
                $name = $_POST['edit_category_name'];

                if (isset($_POST['croppedImage'])) {
                    $croppedData = $_POST['croppedImage'];
                
                    $croppedData = str_replace('data:image/jpeg;base64,', '', $croppedData);
                    $croppedData = str_replace(' ', '+', $croppedData);
                
                    $croppedImage = base64_decode($croppedData);
                    $fileName = uniqid() . '.jpg';
                
                    $targetDirectory = '../uploads/main_categories/';
                
                    if (file_put_contents($targetDirectory . $fileName, $croppedImage)) {
                        $connection = $this->openConnection();
                        $stmt = $connection->prepare("UPDATE `main_category` SET main_category_name = ?, main_category_img = ? WHERE main_category_id = ?");
                        $stmt->execute([$name, $fileName, $id]);
                        $total = $stmt->rowCount();
                        if($total > 0){
                            header("Location: categories.php");
                        }
                    } else {
                    echo '<div class="alert alert-danger" role="alert"> Error uploading image</div>';
                    }
                } else {
                    echo '<div class="alert alert-danger" role="alert"> No image received</div>';
                }
            }else{
                if(isset($_POST['edit_category_name'])){
                    $name = $_POST['edit_category_name'];

                    $connection = $this->openConnection();
                    $stmt = $connection->prepare("UPDATE `main_category` SET main_category_name = ? WHERE main_category_id = ?");
                    $stmt->execute([$name, $id]);
                    $total = $stmt->rowCount();
                    if($total > 0){
                        header("Location: categories.php");
                    }
                }
            }   
        }
    }

    public function main_cat_search($search_result){
        $search = "%" . $search_result . "%";
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM main_category WHERE main_category_name LIKE ? ORDER BY main_category_id DESC");
        $stmt->execute([$search]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    //sub category ***********************
    public function check_sub_category_exist($name, $main_cat_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM sub_category WHERE sub_category_name = ? AND main_category_id = ?");
        $stmt->execute([$name, $main_cat_id]);
        $total = $stmt->rowCount();
        if($total > 0){
            return $total;
        }
    }

    public function add_sub_category(){
        if(isset($_POST['sub_category_submit'])){
            $main_cat_id = $_POST['cat_id'];
            $name = $_POST['sub_category_name'];

            if($this->check_sub_category_exist($name, $main_cat_id) == 0){
                $connection = $this->openConnection();
                $stmt = $connection->prepare("INSERT INTO `sub_category`(main_category_id, sub_category_name) VALUES (?, ?)");
                $stmt->execute([$main_cat_id, $name]);
                $total = $stmt->rowCount();
                if($total > 0){
                    header("Location: categories.php");
                }
            }else{
                echo '<div class="alert alert-danger" role="alert"> Name already exist</div>';
            }
        }
    }

    public function display_sub_categories(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM sub_category ORDER BY sub_category_id DESC");
        $stmt->execute();
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_single_sub_category($sub_id){

        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM sub_category WHERE sub_category_id = ?");
        $stmt->execute([$sub_id]);
        $row = $stmt->fetch();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function edit_sub_category($sub_id){
        if(isset($_POST['sub_cat_update_submit'])){
            $name = $_POST['edit_sub_category_name'];
            $connection = $this->openConnection();
            $stmt = $connection->prepare("UPDATE `sub_category` SET sub_category_name = ? WHERE sub_category_id = ?");
            $stmt->execute([$name, $sub_id]);
            $total = $stmt->rowCount();
            if($total > 0){
                header("Location: categories.php");
            }
            
        }
    }

    public function display_sub_categories_base_on_cat_id($cat_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM sub_category WHERE main_category_id = ? ORDER BY sub_category_id DESC");
        $stmt->execute([$cat_id]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function sub_cat_search($search_result){
        $search = "%" . $search_result . "%";
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM sub_category WHERE sub_category_name LIKE ? ORDER BY sub_category_id DESC");
        $stmt->execute([$search]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    //products *******************************************************************************
    public function check_product_exist($product_name, $sub_cat_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM product WHERE productName = ? AND sub_category_id = ?");
        $stmt->execute([$product_name, $sub_cat_id]);
        $total = $stmt->rowCount();
        if($total > 0){
            return $total;
        }
    }

    public function add_product(){
        if(isset($_POST['product_submit'])){
            $main_cat_id = $_POST['main_cat_id'];
            $sub_cat_id = $_POST['sub_cat_id'];
            $product_name = $_POST['product_name'];
            $brand_name = $_POST['brand_name'];
            $product_price = $_POST['product_price'];
            $product_qty = $_POST['product_qty'];
            $product_description = $_POST['product_description'];

            if($this->check_product_exist($product_name, $sub_cat_id) == 0){
                if (isset($_POST['product_croppedImage'])) {
                    $croppedData = $_POST['product_croppedImage'];
                  
                    $croppedData = str_replace('data:image/jpeg;base64,', '', $croppedData);
                    $croppedData = str_replace(' ', '+', $croppedData);
                
                    $croppedImage = base64_decode($croppedData);
                    $fileName = uniqid() . '.jpg';
                  
                    $targetDirectory = '../uploads/products/';
                  
                    if (file_put_contents($targetDirectory . $fileName, $croppedImage)) {
                        $connection = $this->openConnection();
                        $stmt = $connection->prepare("INSERT INTO `product`(main_category_id, sub_category_id, productName, productBrand, productPrice, productQty, productKeyword, productImage) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$main_cat_id, $sub_cat_id, $product_name, $brand_name, $product_price, $product_qty, $product_description, $fileName]);
                        $total = $stmt->rowCount();
                        if($total > 0){
                            header("Location: products.php");
                        }
                    } else {
                      echo  '<div class="alert alert-danger" role="alert">Error uploading image</div>' ;
                    }
                  } else {
                    echo '<div class="alert alert-danger" role="alert">No image received</div>';
                  }
            }else{
                echo '<div class="alert alert-danger" role="alert"> Name already exist</div>';
            }
        }
    }

    public function display_products(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM product ORDER BY productId DESC");
        $stmt->execute();
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_single_product($product_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM product WHERE productId = ?");
        $stmt->execute([$product_id]);
        $row = $stmt->fetch();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_products_based_on_sub_category($sub_cat_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM product WHERE sub_category_id = ? ORDER BY productId DESC");
        $stmt->execute([$sub_cat_id]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function edit_product($product_id){
        if(isset($_POST['product_update_submit'])){
            $product_name = $_POST['edit_product_name'];
            $brand_name = $_POST['edit_brand_name'];
            $product_price = $_POST['edit_product_price'];
            $product_qty = $_POST['edit_product_qty'];
            $product_description = $_POST['edit_product_description'];

            if(!empty($_POST['edit_product_croppedImage'])){
                $name = $_POST['product_update_category_name'];
                if (isset($_POST['edit_product_croppedImage'])) {
                    $croppedData = $_POST['edit_product_croppedImage'];
                 
                    $croppedData = str_replace('data:image/jpeg;base64,', '', $croppedData);
                    $croppedData = str_replace(' ', '+', $croppedData);
                 
                    $croppedImage = base64_decode($croppedData);
                    $fileName = uniqid() . '.jpg';
                 
                    $targetDirectory = '../uploads/products/';
                 
                    if (file_put_contents($targetDirectory . $fileName, $croppedImage)) {
                        $connection = $this->openConnection();
                        $stmt = $connection->prepare("UPDATE `product` SET productName = ?, productBrand = ?, productPrice = ?, productQty = ?, productKeyword = ?, productImage = ? WHERE productId = ?");
                        $stmt->execute([$product_name, $brand_name, $product_price, $product_qty, $product_description, $fileName, $product_id]);
                        $total = $stmt->rowCount();
                        if($total > 0){
                            header("Location: product-details.php");
                        }
                    } else {
                        echo '<div class="alert alert-danger" role="alert">Error uploading image</div>' ;
                    }
                } else {
                    echo '<div class="alert alert-danger" role="alert">No image received</div>';
                }
             
            }else{
                $connection = $this->openConnection();
                $stmt = $connection->prepare("UPDATE `product` SET productName = ?, productBrand = ?, productPrice = ?, productQty = ?, productKeyword = ? WHERE productId = ?");
                $stmt->execute([$product_name, $brand_name, $product_price, $product_qty, $product_description, $product_id]);
                $total = $stmt->rowCount();
                if($total > 0){
                    header("Location: product-details.php");
                }
            }
        }
    }

    public function add_product_stock(){
        if(isset($_POST['product_add_stock_submit'])){
            $product_qty = $_POST['previous_product_qty'] + $_POST['product_stock_added'];
            $product_id = $_GET['id'];
            $connection = $this->openConnection();
            $stmt = $connection->prepare("UPDATE `product` SET productQty = ? WHERE productId = ?");
            $stmt->execute([$product_qty, $product_id]);
            $total = $stmt->rowCount();
            if($total > 0){
                header("location: product-details.php?id=$product_id");
            }
        }
    }

    public function hide_product(){
        if(isset($_POST['hide_unhide_btn'])){
            $is_hide_value = $_POST['hide_value'];
            $product_id = $_GET['id'];
            $connection = $this->openConnection();
            $stmt = $connection->prepare("UPDATE `product` SET isHide = ? WHERE productId = ?");
            $stmt->execute([$is_hide_value, $product_id]);
            $total = $stmt->rowCount();
            if($total > 0){
                header("location: product-details.php?id=$product_id");
            }
        }
    }

    public function product_search($search_result){
        $search = "%" . $search_result . "%";
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM product WHERE productName LIKE ? OR productKeyword LIKE ? ORDER BY productId DESC");
        $stmt->execute([$search, $search]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_product_hidden($filter){
        if($filter != "minardpogi"){
            $connection = $this->openConnection();
            $stmt = $connection->prepare("SELECT * FROM product WHERE isHide = ? OR productQty = ? ORDER BY productId DESC");
            $stmt->execute([$filter , "0"]);
            $row = $stmt->fetchAll();
            $total = $stmt->rowCount();
            if($total > 0){
                return $row;
            }else{
                return NULL;
            }
        }else{
            $connection = $this->openConnection();
            $stmt = $connection->prepare("SELECT * FROM product ORDER BY productId DESC");
            $stmt->execute();
            $row = $stmt->fetchAll();
            $total = $stmt->rowCount();
            if($total > 0){
                return $row;
            }else{
                return NULL;
            }
        }
    }

    // users ******************************************************::
    public function display_users(){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `user` ORDER BY userId DESC");
        $stmt->execute();
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function display_single_user($user_id){
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM `user` WHERE userId = ?");
        $stmt->execute([$user_id]);
        $row = $stmt->fetch();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }

    public function user_search($search_result){
        $user_search = "%" . $search_result . "%";
        $connection = $this->openConnection();
        $stmt = $connection->prepare("SELECT * FROM user WHERE firstName LIKE ? OR surName LIKE ? ORDER BY userId DESC");
        $stmt->execute([$user_search, $user_search]);
        $row = $stmt->fetchAll();
        $total = $stmt->rowCount();
        if($total > 0){
            return $row;
        }else{
            return NULL;
        }
    }
}

$store = new adminStore();
?>