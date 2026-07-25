<?php
    require_once("connected.php");
    $sc_id = $_GET['sub_category_id'];
    $select = "SELECT * FROM `sub_category` WHERE sub_category_id = $sc_id";
    $result = mysqli_query($con, $select);
    while ($row = mysqli_fetch_assoc($result)){
        $sc_name = $row["sub_category_name"];
        $sc_id = $row["sub_category_id"];
        $sc_formatted = ucwords(strtolower($sc_name));
    }
?>

<style>
    /* Center the container */
    .sc-hero-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Style for the container */
    .sc-container {
        position: relative;
    }

    /* Style for the product */
    .sc-product {
        width: 100%;
        height: 150px;
        display: flex;
        overflow: hidden;
        margin-bottom: 1rem; /* Clip the overflow */
        justify-content: center; /* Center the content horizontally */
        align-items: center; /* Center the content vertically */
    }

    /* Style for the logo container */
    .sc-product .logo-container {
        position: relative; /* Use relative positioning */
        z-index: 3; /* Bring the logo container to the front */
    }

    /* Style for the image */
    .sc-product .logo-container img {
        width: 250px; /* Adjust image size as needed */
        height: auto; /* Preserve aspect ratio */
        z-index: 1; /* Bring the image to the back */
    }

    /* Style for the text */
    .sc-product .logo-container .color {
        position: absolute; /* Use absolute positioning */
        top: 0;
        left: 0;
        width: 300px;
        height: 150px;
        z-index: 4; 
        display: flex;
        align-items: center;/* Bring the color div to the front */
        /* Center the content horizontally */
        margin-top: 3rem;
    }

    .sc-product .logo-container .color h1 {
        font-size: 1.8rem;
        color: black;
        line-height: 1.4;
        font-weight: 600;
    }  
.product{
    margin: 1rem 4rem ;
}
.product h3{
        color: black;
        font-weight: 500;
    }
.mc-prod-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1.2rem;
}
.mc-prod-card {
    width: 180px;
    height: 300px;
}

.mc-prod-card a {
    text-decoration: none;
    color: black;
}

.mc-prod-card .mc-image-container {
    width: 100%;
    height: 170px;
}

.mc-prod-card .mc-image-container img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.mc-prod-card .mc-brand-name {
    color: #FF455E;
    font-weight: 600;
    font-size: 1rem;
    line-height: 1.4;
    max-width: 100%;
    word-wrap: break-word;
    text-transform: uppercase;
    margin: 0.2rem 0 0 0.2rem;
}

.mc-prod-card .mc-prod-name {
    font-size: 0.9rem;
    font-weight: 500;
    line-height: 1.4;
    max-width: 100%;
    word-wrap: break-word;
    margin: 0.2rem 0 0.2rem 0.2rem;
}

.mc-prod-card .mc-prod-price {
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.5;
    max-width: 100%;
    margin-left: 0.2rem;
}

@media (max-width: 786px) { 
    .product{
        margin:1rem 2rem;
    }
    
}
@media (max-width: 588px) { 
    .product{
        margin:1rem 1rem;
    }
    .mc-prod-row {
    grid-template-columns: repeat(2, 1fr); /* Display 2 products in a row */
    gap: 1.2rem;
    justify-content:space-evenly;
  }
  .mc-prod-card {
    width: 100%;
    height: 300px;
    justify-content:space-evenly;
}
}
</style>
    <div class="sc-hero-container">
        <div class="sc-container">
            <div class="sc-product">
                <div class="logo-container">
                    <div class="color">
                        <h1><?php echo $sc_formatted?></h1>
                    </div>
                    <img src="./uploads/main_categories/LOGO-HEART-FILLED.png" alt="">
                </div>
            </div>
        </div>
    </div>
<div class="product">  
    <?php
    echo "<h3>Browse Products</h3>";

    $select = "SELECT * FROM `product` WHERE sub_category_id = '$sc_id'";
    $result = mysqli_query($con, $select);

    echo "<div class='mc-prod-row'>";
    while ($row = mysqli_fetch_assoc($result)){
        $product_id = $row["productId"];
        $product_name = $row["productName"];
        $product_brand = $row["productBrand"];
        $product_price = $row["productPrice"];
        $format_price = number_format($product_price);
        $product_image = $row["productImage"];
        $product_qty = $row["productQty"];
        $hide = $row["isHide"];
        if($product_qty > 0 && $hide == 0){
            echo "<div class='mc-prod-card'>";
            echo "<a href=product-details.php?productId=$product_id>";
            echo "<div class='mc-image-container'>";
            echo "<img src='./uploads/products/$product_image' alt=''>";
            echo "<p class='mc-brand-name'>$product_brand</p>";
            echo "<p class='mc-prod-name'>$product_name</p>";
            echo "<p class='mc-prod-price'>PHP $format_price.00</p>";
            echo "</div>";
            echo "</a>";
            echo "</div>";
        }             
    }


    echo "</div>";
    echo "</div>";
    ?>
</div>


        
 