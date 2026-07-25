<?php
    require_once('adminclass.php');
    $categories = $store->display_categories();
    $sub_categories = $store->display_sub_categories();
    $store->add_product();
    $products = $store->display_products();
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">

</head>
<body id="products" class="p-3 d-flex gap-3" style="background-color: #18191b;">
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
    <h3 class="text-white">PRODUCTS</h3>
        <div class="products">

          <div class="add_products mb-3">
            <button type="button" class="modal-btn btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#product">+ Add Product</button>

            <div class="modal fade" id="product" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">ADD PRODUCT</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- form -->
                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-body d-flex  gap-3">
                                <div class="w-50">

                                    <div class="form-floating mb-3">
                                        <?php if($categories != NULL){ ?>
                                            <select name="main_cat_id" id="main_categories" class="form-select" onchange="change_cat_list()" required>
                                                <option selected hidden value="">Select main category</option>
                                                
                                                <?php foreach($categories as $category){ ?>
                                                    <option value="<?php echo $category->main_category_id;?>"><?php echo $category->main_category_name;?></option>
                                                <?php } ?>
                                            </select>
                                        <?php }else{ ?>
                                            <select id="main_categories" class="form-select" onchange="location=this.value" required>
                                                <option selected hidden value="">No category available</option>
                                                <option class="text-success" value="categories.php">&#x2b; Add category</option>
                                            </select>
                                        <?php } ?>
                                        <label for="main_categories">Select category</label> 
                                    </div>
                                

                                    <div class="sub_cat_option form-floating mb-3">
                                        <select id="sub_cat_option" class="form-select" disabled required>
                                            <option selected hidden value="">Select category first</option>
                                        </select>
                                        <label for="sub_cat_option">Select sub category</label> 
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="text" id="product_name" name="product_name" placeholder="Enter product name" class="form-control " required>
                                        <label for="product_name">Enter product Name</label> 
                                    </div>
                                    
                                    <div class="form-floating mb-3">
                                        <input type="text" id="brand_name" name="brand_name" placeholder="Enter brand name" class="form-control" required>   
                                        <label for="brand_name">Enter brand name</label> 
                                    </div>
                                    
                                    <div class="input-group">
                                        <span class="bg-dark-subtle input-group-text">₱</span>
                                        <input name="product_price" type="number" min="1" placeholder="Price" class="form-control me-2" required>
                                    
                                        <span class="bg-dark-subtle input-group-text">Qty</span>
                                        <input name="product_qty" type="number" min="1" placeholder="Quantity" class="form-control" required>
                                    </div>

                                </div>

                                <div class="w-50">
                                    <div class="form-floating mb-3">
                                        <textarea name="product_description" id="product_description" class="form-control" placeholder="Enter keywords"  style="height: 100px" required></textarea>
                                        <label for="product_description">Enter product keywords</label>
                                    </div>

                                    <input type="file" id="product_inputImage" accept="image/*" required>
                                    <div> <img id="product_image" class="w-100 h-100"> </div>
                                    <input type="hidden" id="product_croppedImage" name="product_croppedImage">
                                </div>
                                
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="product_submit" id="product_cropButton" class="btn btn-warning">Submit</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div> <!-- modal -->
          </div> <!-- add product -->

          <div class="product_table">
            <div class="search d-flex align-items-center input-group text-white" style="border-bottom: 1px solid white">
                <img src="img/search.png" width="20px" class="mx-2" style="filter: invert(1)">
                <input type="text" id="product_search_input" class=" form-control bg-dark text-white" placeholder="search" aria-label="Search" aria-describedby="search-addon" name="search" />
            </div>

            <div class="d-flex mt-3 mb-1 justify-content-end align-items-center">
                <select class="form-select" style="width: 100px" id="product_filter">
                    <option  selected hidden value="minardpogi">filter</option>
                    <option value="1">hidden</option>
                </select>
            </div>
              
              <div class="productTable">
                <table class="product_table table table-dark text-center align-middle">
                    <tr></tr>
                    <tr><th class="bg-danger rounded" colspan="9" >PRODUCTS</th></tr>
                    <tr>
                        <th>#</th>
                        <th>name</th>
                        <th>qty</th>
                        <th id="product_sub_cat">sub-category name</th>
                        <th>brand</th>
                        <th>price</th>
                        <th>image</th>
                        <th></th>
                    </tr>

                    <?php if($products != NULL){ ?>
                        <?php foreach($products as $product){?>
                            <tr>
                                <td><?php echo $product->productId;?></td>
                                <td><?php echo $product->productName;?></td>
                                <td class="<?php if($product->productQty < 3 && $product->productQty != 0){echo "text-warning"; }elseif($product->productQty == 0){ echo "text-danger"; }?>"><?php echo $product->productQty;?></td>

                                <?php if($product->isHide == 1){ echo "<td colspan='3' class='text-danger'>hidden</td>";}elseif($product->productQty == 0){echo "<td colspan='3' class='text-danger'>out of stock</td>";}?>
                                <td class="<?php if($product->isHide == 1 || $product->productQty == 0){echo "d-none";}?>" id="product_sub_cat"><?php echo $store->display_single_sub_category($product->sub_category_id)->sub_category_name;?></td>
                                <td class="<?php if($product->isHide == 1 || $product->productQty == 0){echo "d-none";}?>"><?php echo $product->productBrand;?></td>
                                <td class="<?php if($product->isHide == 1 || $product->productQty == 0){echo "d-none";}?>">₱<?php echo $product->productPrice;?></td>
                                <td><img src="../uploads/products/<?php echo $product->productImage;?>" width="60px"></td>
                                <td><a href="product-details.php?id=<?php echo $product->productId;?>"><img src="img/edit.png" width="20px"></a></td>
                            </tr>
                        <?php }?>
                    <?php }else{ ?>
                        <tr><td colspan="9">no products</td></tr>
                    <?php } ?>
                </table>
              </div>
              
          </div>
        </div> <!-- products -->
    </div> <!-- contents -->


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="script.js"></script>
    <script>
        highlight_link();
        crop_image_for_product();
        product_search();
        product_filter();
    </script>
</body>
</html>