<?php
    require_once('../adminclass.php');
    $cat_id = $_POST['ajax_cat_id'];
    $sub_categories = $store->display_sub_categories_base_on_cat_id($cat_id);
?>

<?php if(isset($cat_id)){ ?>
    <?php if($sub_categories != NULL){ ?>
        <select id="sub_cat_option" name="sub_cat_id" class="form-select mb-3" required>
            <option selected hidden value="">Select sub category</option>
            
            <?php foreach($sub_categories as $sub_category){ ?>
                <option value="<?php echo $sub_category->sub_category_id;?>"><?php echo $sub_category->sub_category_name;?></option>
            <?php } ?>
        </select>
    <?php }else{ ?>
        <select id="sub_cat_option" class="form-select mb-3" onchange="location=this.value"  required>
            <option selected hidden value="">No sub categories on selected main category</option>
            <option class="text-success" value="categories.php">&#x2b; Add sub categories</option>
        </select>
    <?php } ?>
    <label for="sub_cat_option">Select sub category</label> 
<?php } ?>