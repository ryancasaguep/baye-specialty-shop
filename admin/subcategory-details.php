<?php
    require_once('adminclass.php');
    if(isset($_GET['id'])){
        $sub_id = $_GET['id'];
        $single_sub_cat = $store->display_single_sub_category($sub_id);
        $products = $store->display_products_based_on_sub_category($sub_id);
        $store->edit_sub_category($sub_id);
    }else{
        header("Location: categories.php");
    }

?>
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/bayeheart.png">
    <title>Subcategory</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .available_products{
            max-height: 150px;
            overflow: scroll;
        }
    </style>
</head>
<body style="background-color: #18191b">

    <?php if($single_sub_cat != NULL){?>
        <div class="h-100 w-100 p-4">
            <a href="categories.php" class="text-decoration-none text-light bg-primary py-2 rounded px-4 text-center"><</a>
        
            <div class="m-3 mt-5 d-flex justify-content-around align-items-center text-light" >
                
                <div>
                <div class="d-flex justify-content-between align-items-center"><h1>Sub-category # <?php echo $single_sub_cat->sub_category_id;?></h1> 
                <button type="button" class="modal-btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#category">Edit Subcategory</button>

                <div class="modal fade text-black" id="category" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">EDIT SUBCATEGORY</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- form -->
                    <form method="post" enctype="multipart/form-data">
                        <div class="modal-body">

                        <div class="form-floating mb-3">
                            <input type="text" id="sub_category_name" name="edit_sub_category_name" placeholder="Enter subcategory name" class="form-control" value="<?php echo $single_sub_cat->sub_category_name?>" required>
                            <label for="sub_category_name">Enter subcategory name</label>
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="sub_cat_update_submit" id="sub_cropButton" class="btn btn-warning">Submit</button>
                        </div>
                    </form>
                    </div>
                </div>
                </div><!-- modal -->
                </div>
                <div class="gap-5 d-flex flex-wrap justify-content-around align-items-center rounded p-5" style="background-color: #242527">
                    

                    <div class="align-self-start">    
                        <h1 class=""> <?php echo $single_sub_cat->sub_category_name; ?></h1>

                        <h5 class="mb-5">Category under: <?php echo $store->display_single_category($single_sub_cat->main_category_id)->main_category_name; ?></h5>
                    </div>
                    <div>
                    <h4>available products</h4>
                        <div class="sub_table_edit text-center">
                            <?php if($products != NULL){ ?>
                                <div class="available_products">
                                    <table class="table table-dark text-center m-0">
                                        <tr>
                                            <th>#</th>
                                            <th>name</th>
                                        </tr>
                                        <?php foreach($products as $product){ ?>
                                            <tr>
                                                <td><?php echo $product->productId;?></td>
                                                <td><?php echo $product->productName;?></td>
                                            </tr>
                                        <?php } ?> 
                                    </table>
                                </div>
                                
                            <?php }else{ ?>
                                <b> <i>none</i> </b>
                            <?php } ?>
                        </div>
                    </div>
            </div>
        </div>
    <?php }else{ header("Location: categories.php"); } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="script.js"></script>

   
</body>
</html>
