<?php
    require_once('adminclass.php');
    if(isset($_GET['id'])){
        $mc_id = $_GET['id'];
        $single_cat = $store->display_single_category($mc_id);
        $sub_categories = $store->display_sub_categories_base_on_cat_id($mc_id);
        $store->edit_category($mc_id);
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
    <title>Category</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        

        .available_subs{
            max-height: 150px;
            overflow: scroll;
        }
    </style>
</head>
<body style="background-color: #18191b">

    <?php if($single_cat != NULL){?>
        <div class="h-100 w-100 p-4">
            <a href="categories.php" class="text-decoration-none text-light bg-primary py-2 rounded px-4 text-center"><</a>
        
            <div class="m-3 mt-5 d-flex justify-content-around align-items-center text-light" >
                
                <div>
                <div class="d-flex justify-content-between align-items-center"><h1>Category # <?php echo $single_cat->main_category_id;?></h1> 
                <button type="button" class="modal-btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#category">Edit Category</button>

                <div class="modal fade text-black" id="category" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">EDIT CATEGORY</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- form -->
                    <form method="post" enctype="multipart/form-data">
                        <div class="modal-body">

                        <div class="form-floating mb-3">
                            <input type="text" id="category_name" name="edit_category_name" placeholder="Enter category name" class="form-control" value="<?php echo $single_cat->main_category_name?>" required>
                            <label for="category_name">Enter category name</label>
                        </div>

                        <input type="file" id="inputImage" accept="image/*">
                        <div> <img id="image" class="w-100 h-100"> </div>
                        <input type="hidden" id="croppedImage" name="croppedImage">
                        

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="cat_update_submit" id="cropButton" class="btn btn-warning">Submit</button>
                        </div>
                    </form>
                    </div>
                </div>
                </div><!-- modal -->
                </div>
                <div class="gap-5 d-flex flex-wrap justify-content-around align-items-center rounded p-5" style="background-color: #242527">
                    
                    <div class="image position-relative">
                        <img src="../uploads/main_categories/<?php echo $single_cat->main_category_img;?>" width="300px">  
                    </div>

                    <div class="align-self-start">    
                        <h1 class="mb-5"> <?php echo $single_cat->main_category_name ?></h1>
                        <h4>available sub categories</h4>
                        <div class="main_table_edit text-center">
                            <?php if($sub_categories != NULL){ ?>
                                <div class="available_subs">

                                
                                <table class="table table-dark text-center m-0">
                                    <tr>
                                        <th>#</th>
                                        <th>name</th>
                                    </tr>
                                    <?php foreach($sub_categories as $sub_category){?>
                                        <tr>
                                            <td><?php echo $sub_category->sub_category_id?></td>
                                            <td><?php echo $sub_category->sub_category_name; ?></td>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="script.js"></script>
    <script>

        crop_image_for_cat();
        </script>

   
</body>
</html>
