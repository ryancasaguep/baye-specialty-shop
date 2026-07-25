<?php
    require_once('../adminclass.php');
    $main_search_result = $_POST['main_category_search'];
    $categories = $store->main_cat_search($main_search_result);
?>


<?php if(isset($main_search_result)){ ?>
    <table class="table table table-dark text-center align-middle m-0">
        <tr></tr>
        <tr><th class="bg-danger rounded" colspan="5">CATEGORIES</th></tr>
        <tr>
            <th>#</th>
            <th>name</th>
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
            <tr><td colspan="4">no categories found</td></tr>
        <?php } ?>
    </table>
<?php } ?>