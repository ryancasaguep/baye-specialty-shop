<?php
    require_once('../adminclass.php');
    $filter_result = $_POST['product_filter'];
    $products = $store->display_product_hidden($filter_result);
?>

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