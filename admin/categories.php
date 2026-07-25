<?php
    require_once('adminclass.php');
    $store->add_category();
    $categories = $store->display_categories();
    $store->add_sub_category(); 
    $sub_categories = $store->display_sub_categories();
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
<body id="categories" class="p-3 d-flex gap-3" style="background-color: #18191b;">
    <nav class="d-flex flex-column align-items-center">
        <img src="img/bayelogo.png" width="60%">
        <ul>
            <a href="index.php"><li data-active="dashboard"> <img src="img/dashboard.png"> <span>Dashboard</span> </li></a>
            <a href="orders.php"><li data-active="orders"> <img src="img/orders.png"> <span>Orders</span></li></a>
            <a href="categories.php"><li data-active="categories"> <img src="img/categories.png"> <span>Categories</span> </li></a>
            <a href="products.php"><li data-active="products"> <img src="img/products.png"> <span>Products</span> </li></a>
            <a href="users.php"><li data-active="users"> <img src="img/users.png"> <span>Users</span> </li></a>
            <div class="dropdown d-none">
                <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="img/menu.png" style="width: 25px;"></button>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item text-center" href="logout.php"><button class="btn border border-danger rounded text-danger px-4">Logout</button></a></li>
                </ul>
            </div>
        </ul>
        <a href="logout.php" id="logout" class="mt-auto"><button class="btn btn-outline-danger px-4">Logout</button></a>

    </nav>


    <!-- contents ********************** -->
    <div class="contents">
        <h3 class="text-white">CATEGORIES</h3>
        <div id="categories" class="categories d-flex gap-3">  
            <div class="main_categories w-50">
                <div class="add_main_category mb-4">
                    <button type="button" class="modal-btn btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#category">+ Add Category</button>

                    <div class="modal fade" id="category" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">ADD CATEGORY</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- form -->
                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-body">

                            <div class="form-floating mb-3">
                                <input type="text" id="category_name" name="category_name" placeholder="Enter category name" class="form-control" required>
                                <label for="category_name">Enter category name</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" id="category_name" name="category_subTitle" placeholder="Enter category subtitle" class="form-control" required>
                                <label for="category_name">Enter category subtitle</label>
                            </div>

                            <input class="form-control" type="file" id="inputImage" accept="image/*" required>
                            <div> <img id="image" class="w-100 h-100"> </div>
                            <input type="hidden" id="croppedImage" name="croppedImage">
                            

                            </div>
                            <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="category_submit" id="cropButton" class="btn btn-warning">Submit</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div><!-- modal -->
                </div> <!-- add main category -->

                <!-- table for main category -->
                <div class="mc_table">

                    <div class="search d-flex align-items-center input-group text-white mb-2" style="border-bottom: 1px solid white">
                        <img src="img/search.png" width="20px" class="mx-2" style="filter: invert(1)">
                        <input type="text" id="main_cat_search_input" class=" form-control bg-dark text-white" placeholder="search" aria-label="Search" aria-describedby="search-addon" name="search" />
                    </div>

                    <div class="mainCatTable">
                        <table class="category_table table table-dark text-center align-middle m-0">
                            <tr></tr>
                            <tr><th class="bg-danger rounded" colspan="5">CATEGORIES</th></tr>
                            
                            <tr>
                            <th>#</th>
                            <th >name</th>
                            <th>sub-title</th>
                            <th>image</th>
                            <th></th>
                            </tr>

                            <?php if($categories != NULL){ ?>
                                <?php foreach($categories as $category){?>
                                    <tr>
                                        <td><?php echo $category->main_category_id;?></td>
                                        <td><?php echo $category->main_category_name;?></td>
                                        <td><?php echo $category->subTitle;?></td>
                                        <td><img src="../uploads/main_categories/<?php echo $category->main_category_img;?>" width="60px"></td>
                                        <td><a href="category-details.php?id=<?php echo $category->main_category_id;?>"><img src="img/edit.png" width="20px"></a></td>
                                    </tr>
                                <?php }?>
                            <?php }else{ ?>
                                <tr><td colspan="4">no categories</td></tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
            </div> <!-- main categories -->

            <div class="sub_categories w-50">
                    
                <div class="add_sub_category mb-4">
                    <button type="button" class="modal-btn btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#sub_category">+ Add Sub Category</button>

                    <div class="modal fade" id="sub_category" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">ADD SUB-CATEGORY</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- form -->
                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-body">

                            <div class="form-floating mb-3">
                                <select name="cat_id" id="select_main_cat" class="form-select" required>
                                    <option selected hidden value="">Select category</option>
                                    <?php if($categories != NULL){ ?>
                                        <?php foreach($categories as $category){ ?>
                                        <option value="<?php echo $category->main_category_id;?> "><?php echo $category->main_category_name;?></option>
                                        <?php } ?>
                                    <?php }else{ ?>  
                                        <option disabled value="">No category availabe</option>
                                    <?php } ?> 
                                </select>
                                <label for="select_main_cat">Select category</label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="text" id="sub_category_name" name="sub_category_name" placeholder="Enter sub category name" class="form-control" required>
                                <label for="sub_category_name">Enter sub category name</label>
                            </div>

                            </div>
                        
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" id="sub_cropButton" name="sub_category_submit" class="btn btn-warning">Submit</button>
                            </div>
                        </form>

                        </div>
                    </div>
                    </div> <!-- modal -->
                </div> <!-- add sub category -->

                <!-- table for sub category -->
                <div class="sub_cat_table">

                    <div class="search d-flex align-items-center input-group text-white mb-2" style="border-bottom: 1px solid ">
                        <img src="img/search.png" width="20px" class="mx-2" style="filter: invert(1)">
                        <input type="text" id="sub_cat_search_input" class=" form-control bg-dark text-white" placeholder="search" aria-label="Search" aria-describedby="search-addon" name="search" />
                    </div>

                    <div class="subCatTable">
                        <table class="table table table-dark text-center align-middle m-0">

                            <tr></tr>
                            <tr><th class="bg-danger rounded" colspan="5">SUB CATEGORIES</th></tr>
                            <tr>
                                <th>#</th>
                                <th>name</th>
                                <th>category name</th>
                                <th></th> 
                            </tr>
                            
                            <?php if($sub_categories != NULL){ ?>
                                <?php foreach($sub_categories as $sub_category){ ?>
                                <tr>
                                    <td><?php echo $sub_category->sub_category_id;?></td>
                                    <td><?php echo $sub_category->sub_category_name;?></td>
                                    <td><?php echo $store->display_single_category($sub_category->main_category_id)->main_category_name;?></td>
                                    <td><a href="subcategory-details.php?id=<?php echo $sub_category->sub_category_id;?>"><img src="img/edit.png" width="20px"></a></td>
                                </tr>
                                <?php }?>
                            <?php }else{?>
                                <tr><td colspan="5">no sub categories</td></tr>
                            <?php } ?>
                        </table>
                    </div>

                </div>
            </div> <!-- sub categories --> 
        </div> <!-- categories -->
    </div> <!-- contents -->

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="script.js"></script>
    <script>
        highlight_link();
        main_category_search();
        sub_category_search();
        crop_image_for_cat();
    </script>
</body>
</html>