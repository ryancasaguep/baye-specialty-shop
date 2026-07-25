<?php
    require_once('adminclass.php');
    if(isset($_GET['id'])){
        $product_id = $_GET['id'];
        $product = $store->display_single_product($product_id);
        $store->add_product_stock();
        $store->edit_product($product_id);
        $store->hide_product();
    }else{
        header("Location: products.php");
    }

?>
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/bayeheart.png">
    <title>Product</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .description{
            max-height: 150px;
            overflow: scroll;
        }
    </style>
</head>
<body style="background-color: #18191b">

    <?php if($product != NULL){?>
        <div class="h-100 w-100 p-4">
            <a href="products.php" class="text-decoration-none text-light bg-primary py-2 rounded px-4 text-center"><</a>
        
            <div class="m-3 mt-5 d-flex justify-content-around align-items-center text-light" >
                
            <div>
                <div class="d-flex justify-content-between align-items-center"><h1>Product #<?php echo $product->productId;?></h1> 
                    <div class="d-flex gap-2 add_products text-black">

                        <div>
                            <form method="post">
                                <input type="hidden" name="hide_value" value="<?php if($product->isHide == 0){echo "1"; }else{ echo "0"; } ?>">
                                <button type="submit" name="hide_unhide_btn" class="btn btn-warning"><?php if($product->isHide == 0){echo "Hide"; }else{ echo "Unhide"; } ?></button>
                            </form>
                        </div>
                        
                        <div>
                            <button type="button" class="modal-btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#product">Edit Product</button>

                        <div class="modal fade" id="product" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">EDIT PRODUCT</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <!-- form -->
                                    <form method="post" enctype="multipart/form-data">
                                        <div class="modal-body d-flex  gap-3">
                                            <div class="w-50">

                                                <div class="form-floating mb-3">
                                                    <input type="text" id="product_name" value="<?php echo $product->productName;?>" name="edit_product_name" placeholder="Enter product name" class="form-control " required>
                                                    <label for="product_name">Enter product Name</label> 
                                                </div>
                                                
                                                <div class="form-floating mb-3">
                                                    <input type="text" id="brand_name" value="<?php echo $product->productBrand?>" name="edit_brand_name" placeholder="Enter brand name" class="form-control" required>   
                                                    <label for="brand_name">Enter brand name</label> 
                                                </div>
                                                
                                                <div class="input-group">
                                                    <span class="bg-dark-subtle input-group-text">₱</span>
                                                    <input name="edit_product_price" type="number" value="<?php echo $product->productPrice?>" min="1" placeholder="Enter price" class="form-control me-2" required>
                                                
                                                    <span class="bg-dark-subtle input-group-text">Qty</span>
                                                    <input name="edit_product_qty" type="number" value="<?php echo $product->productQty?>" min="1" placeholder="Enter quantity" class="form-control" required>
                                                </div>

                                            </div>

                                            <div class="w-50">
                                                <div class="form-floating mb-3">
                                                    <textarea name="edit_product_description" id="product_description" class="form-control" placeholder="Enter description"  style="height: 100px" required><?php echo $product->productKeyword?></textarea>
                                                    <label for="product_description">Enter product keywords</label>
                                                </div>

                                                <input type="file" id="product_inputImage" accept="image/*">
                                                <div> <img id="product_image" class="w-100 h-100"> </div>
                                                <input type="hidden" id="product_croppedImage" name="edit_product_croppedImage">
                                            </div>
                                            
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="product_update_submit" id="product_cropButton" class="btn btn-warning">Update</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div> <!-- modal -->
                        </div>

                       

                    </div> <!-- add product -->
                </div>
                <div class=" gap-5 d-flex flex-wrap justify-content-around align-items-center rounded p-5" style="background-color: #242527">
                    <div class="image position-relative me-5">
                        <img src="../uploads/products/<?php echo $product->productImage;?>" width="300px">  
                    </div>
                    <div class="align-self-start">
                        <h1><?php echo $product->productName ?></h1>
                        <h5 class="mb-5">Subcategory under: <?php echo $store->display_single_sub_category($product->sub_category_id)->sub_category_name; ?></h5>
                        <h3>brand name: <?php echo $product->productBrand?></h3>
                        <h3>price: <?php echo $product->productPrice?></h3>
                        <h3>qty: <?php echo $product->productQty?>
                            <button type="button" class="ms-2 btn btn-warning" data-bs-toggle="modal" data-bs-target="#staticBackdrop">+</button>
                        </h3>
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <form method="post">
                            <div class="modal-content bg-dark">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel"> title</h1>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="input-group text-white">
                                        <span class="bg-dark-subtle input-group-text">Add Qty</span>
                                        <input type="hidden" name="previous_product_qty" value="<?php echo $product->productQty;?>">
                                        <input type="number" name="product_stock_added" min="1" class="form-control bg-dark text-white" value="1" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="product_add_stock_submit" class="btn btn-warning">ADD</button>
                                </div>
                            </div>
                            </form>
                        </div>
                        </div>
                    </div>

                    <div class="description align-self-start" style="max-width:400px;">
                        <h4>Keywords:</h4>
                        <h5 class="line-break"><?php echo $product->productKeyword; ?></h5>
                    </div>
                </div>
            </div>
        </div>
    <?php }else{ header("Location: products.php"); } ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="script.js"></script>
    <script>

        crop_image_for_product();
        </script>

   
</body>
</html>
