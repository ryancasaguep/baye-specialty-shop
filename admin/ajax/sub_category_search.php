<?php
    require_once('../adminclass.php');
    $sub_search_result = $_POST['sub_category_search'];
    $sub_categories = $store->sub_cat_search($sub_search_result);
?>


<?php if(isset($sub_search_result)){ ?>
    
    <table class="table table table-dark text-center align-middle m-0s">
        <tr></tr>
        <tr><th class="bg-danger rounded" colspan="6">SUB CATEGORIES</th></tr>
        <tr>
            <th>#</th>
            <th>name</th>
            <th>category name</th>
            <th></th>
        </tr>

        <?php if($sub_categories != NULL){ ?>
            <?php foreach($sub_categories as $sub_category){?>
                <tr>
                    <td><?php echo $sub_category->sub_category_id;?></td>
                    <td><?php echo $sub_category->sub_category_name;?></td>
                    <td><?php echo $store->display_single_category($sub_category->main_category_id)->main_category_name;?></td>
                    <td><a href="subcategory-details.php?id=<?php echo $sub_category->sub_category_id;?>"><img src="img/edit.png" width="20px"></a></td>
                </tr>
            <?php }?>
        <?php }else{ ?>
            <tr><td colspan="6">no sub categories found</td></tr>
        <?php } ?>
    </table>
<?php } ?>