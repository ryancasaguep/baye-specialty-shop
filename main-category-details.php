<?php
    $mc_id = $_GET["main_category_id"];
    $select = "SELECT * FROM `main_category` WHERE main_category_id = $mc_id";
    $result = mysqli_query($con, $select);

    
    while ($row = mysqli_fetch_assoc($result)){
        $mc_name = $row["main_category_name"];
        $mc_id = $row["main_category_id"];
        $hero_img =  $row["main_category_img"];
        $sub_title = $row["subTitle"];
        $mcFormatted = ucwords(strtolower($mc_name));   
    }
?>
<style>
    .mc-hero{
        display: flex;
        height: auto;
    }
    .mc-hero .hero-1{
        width: 60%;
        height: auto;
        display: flex;
        align-items: center;
    }
    .mc-hero .hero-1 .mc-details{
        color: black;
        margin-left: 1rem;
        margin-bottom: 5rem;
    }
    .mc-details img{
        margin: 0;
        padding: 0;
        display: inline-block;
        width: 80px;
        height: auto;
        vertical-align: middle; 
    }
    .mc-details h1{
        display: inline-block;
        vertical-align: middle;
        font-weight: 700;
        font-size: 3.5rem;
    }
    .mc-details p{
        margin-left: 4rem;
        color: #505050;
        font-weight: 500;
    }



    .mc-hero .hero-2{
        width: 100%;
        height: auto;
    }
    .mc-hero .hero-2 .image-container{
        width: 100%;
        height: auto;
        margin-bottom: 5rem;
    }
    .mc-hero .hero-2 .image-container img{
        width: 100%;
        object-fit: contain;
    }
    
  
</style>
    <?php
        echo '<div class="mc-hero">
        <div class="hero-1">
            <div class="mc-details">
                <img src="./uploads/main_categories/LOGO-HEART.png" alt="">
                <h1>'.$mc_name.'</h1>
                <p>'.$sub_title.'</p>
            </div>
        </div>
        <div class="hero-2">
        <div class="image-container">
        <img src="./uploads/main_categories/'.$hero_img.'" alt="">
            </div>
        </div>
    </div>';
    ?>

        <style>
.mc-product {
    margin: 4rem;
}

.mc-product .mc-browse {
    font-size: 2rem;
    font-weight: 600;
}

.mc-prod-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    justify-content: center;
    gap: 1.2rem;
    
}
.mc-prod-card {
    width: 180px;
    height: 300px;
    display: grid;
    justify-content: center;
    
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



  .mc-width{
    border-top: 1.5px solid #E2DFE8;
    margin: 0 4rem;
  }
@media (max-width: 786px) { 
    .mc-details h1{
        display: inline-block;
        vertical-align: middle;
        font-weight: 700;
        font-size: 2.5rem;
    }
    .mc-details img{
        margin: 0;
        padding: 0;
        display: inline-block;
        width: 40px;
        height: auto;
        vertical-align: middle; 
    }
    .mc-hero .hero-1 .mc-details{
        color: black;
        margin-left: 0;
        margin-bottom: 10rem;
    }

  .mc-prod-row {
    grid-template-columns: repeat(180px, 1fr); /* Display 2 products in a row */
    justify-content:center;
    gap: 1.2rem;
  }

  .mc-product {
    margin: 2rem;
}
.mc-product .mc-browse {
    font-size: 2rem;
    font-weight: 600;
    margin-left: 2rem;
}
.mc-prod-card {
    width: 180px;
    height: 300px;
    display: grid;
    justify-content: center;
}
}
@media (max-width: 588px) {
    .mc-product {
    margin: 1rem;
} 
.mc-product .mc-browse {
    font-size: 1.8rem;
    font-weight: 600;
    margin-left: 0.1rem;
}
    .mc-prod-row {
    grid-template-columns: repeat(2, 1fr); /* Display 2 products in a row */
    justify-content:space-evenly;
    gap: 1.2rem;
  }
  .mc-prod-card {
    width: 100%;
    height: 300px;
    display: grid;
    justify-content:space-evenly;
}
}



        </style>
  
    <?php
         echo '<div class="carousel-lg">';
         mainCarouselLg();
         echo '</div>';

         // Display the carousel for screens less than 768px width
         echo '<div class="carousel-sm">';
         mainCarouselSm();
         echo '</div>';
        echo '<div class="mc-width">
            
        </div>'; 
        echo ' <div class="mc-product">';
echo "<p class='mc-browse'>Browse $mcFormatted</p>";

$select = "SELECT * FROM `product` where main_category_id = '$mc_id' ORDER BY RAND()";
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

