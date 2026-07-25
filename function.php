<?php
    require_once("connected.php");
    //START FUNCTION
    // function searchProduct(){
    //     echo '<style>
    //     .mc-prod-row {
    //         display: grid;
    //         grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    //         gap: 1.2rem;
    //     }
    //     .mc-prod-card {
    //         width: 180px;
    //         height: 300px;
    //     }
        
    //     .mc-prod-card a {
    //         text-decoration: none;
    //         color: black;
    //     }
        
    //     .mc-prod-card .mc-image-container {
    //         width: 100%;
    //         height: 170px;
    //     }
        
    //     .mc-prod-card .mc-image-container img {
    //         width: 100%;
    //         height: 100%;
    //         object-fit: contain;
    //     }
        
    //     .mc-prod-card .mc-brand-name {
    //         color: #FF455E;
    //         font-weight: 600;
    //         font-size: 1rem;
    //         line-height: 1.4;
    //         max-width: 100%;
    //         word-wrap: break-word;
    //         text-transform: uppercase;
    //         margin: 0.2rem 0 0 0.2rem;
    //     }
        
    //     .mc-prod-card .mc-prod-name {
    //         font-size: 0.9rem;
    //         font-weight: 500;
    //         line-height: 1.4;
    //         max-width: 100%;
    //         word-wrap: break-word;
    //         margin: 0.2rem 0 0.2rem 0.2rem;
    //     }
        
    //     .mc-prod-card .mc-prod-price {
    //         font-size: 1rem;
    //         font-weight: 700;
    //         line-height: 1.5;
    //         max-width: 100%;
    //         margin-left: 0.2rem;
    //     }
    //             </style>';
    //     global $con;
    //     $search = $_POST["search"];
    //     htmlspecialchars($search);
    //     if(!empty($search)){
    //         $select_search = "SELECT * FROM `product` WHERE productName LIKE '%$search%' 
    //         OR productKeyword LIKE '%$search%' 
    //         OR productBrand LIKE '%$search%'"; 
            

    //         $result = mysqli_query($con, $select_search);


    //         $num_row = mysqli_num_rows($result);
    //         if($num_row == 0){
    //             echo '<div class=searchMsg>';
    //             echo "
    //             <h2 class=search-result>Search Results For  <span class='search'>$search<span></h2>

    //             <p>We're sorry. We cannot find any matches for your search term.</p>
    //             ";
    //             echo '</div>';
    //         }else{
        
    //         echo '<div class=searchMsg>';
    //             echo "
    //             <h2 class=search-result>Search Results For  <span class='search'>$search<span></h2>
    //             ";
    //             echo '</div>';

    //         echo "<div class='search-container'>";
            
    //             echo "<div class='mc-prod-row'>";
    //                     while ($row = mysqli_fetch_assoc($result)){
    //                         $product_id = $row["productId"]; 
    //                         $product_name = $row["productName"];
    //                         $product_brand = $row["productBrand"];
    //                         $product_price = $row["productPrice"];
    //                         $format_price = number_format($product_price);
    //                         $product_image = $row["productImage"];
                        
    //                         $product_qty = $row["productQty"];
    //                         $hide = $row["isHide"];
    //                         if ($product_qty > 0 ||$hide >0){
    //                     $product_name_Formatted = ucwords(strtolower($product_name));
    //                 echo "<div class='prod-card'>";
    //                 echo "<a href=product-details.php?productId=$product_id>";
    //                 echo "<div class='image-container'>";
    //                 echo "<img src='./uploads/products/$product_image' alt=''>";
    //                 echo "</div>";
    //                 echo "<p class='brand-name'>$product_brand</p>";
    //                 echo "<p class='prod-name'>$product_name_Formatted</p>";
    //                 echo "<p class='prod-price'>PHP $format_price.00</p>";
    //                 echo "</a>";
    //                 echo "</div>";
    //                 }else{
    //                     echo '<div class=searchMsg>';
    //             echo "
    //             <p>We're sorry. We cannot find any matches for your search term.</p>
    //             ";
    //             echo '</div>';
    //                 }
                    
    //                     }
                    
    //                     echo "</div>";
    //             echo "</div>";
    //         }
            
    //     }else{
    //         echo '<div class=searchMsg>';
    //         echo "
    //         <h2 class=search-result>Please enter a keyword to perform the search.</h2>
    //         <p>We're sorry, but you haven't entered any search keyword. </p>
    //         ";
    //         echo '</div>';

    //     }            
    // }

    function searchProduct(){
        echo '<style>
        .search-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.2rem;
        }
        
        .prod-card {
            width: 180px;
            height: 300px;
        }
        
        .prod-card a {
            text-decoration: none;
            color: black;
        }
        
        .prod-card .image-container {
            width: 100%;
            height: 170px;
        }
        
        .prod-card .image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .prod-card .brand-name {
            color: #FF455E;
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.4;
            max-width: 100%;
            word-wrap: break-word;
            text-transform: uppercase;
            margin: 0.2rem 0 0 0.2rem;
        }
        
        .prod-card .prod-name {
            font-size: 0.9rem;
            font-weight: 500;
            line-height: 1.4;
            max-width: 100%;
            word-wrap: break-word;
            margin: 0.2rem 0 0.2rem 0.2rem;
        }
        
        .prod-card .prod-price {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.5;
            max-width: 100%;
            margin-left: 0.2rem;
        }
        </style>';
        
        global $con;
        $search = $_POST["search"];
        htmlspecialchars($search);
        
        if(!empty($search)){
            $select_search = "SELECT p.*, mc.main_category_name 
                  FROM `product` AS p 
                  LEFT JOIN `main_category` AS mc ON p.main_category_id = mc.main_category_id 
                  WHERE p.productName LIKE '%$search%' 
                  OR p.productKeyword LIKE '%$search%' 
                  OR p.productBrand LIKE '%$search%'
                  OR mc.main_category_name LIKE '%$search%'";

        $result = mysqli_query($con, $select_search);

            $num_row = mysqli_num_rows($result);
            
            if($num_row == 0){
                echo '<div class=searchMsg>';
                echo "<h2 class=search-result>Search Results For  <span class='search'>$search<span></h2>";
                echo "<p>We're sorry. We cannot find any matches for your search term.</p>";
                echo '</div>';
            }else{
                echo '<div class=searchMsg>';
                echo "<h2 class=search-result>Search Results For  <span class='search'>$search<span></h2>";
                echo '</div>';
    
                echo "<div class='search-container'>";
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
                        $product_name_Formatted = ucwords(strtolower($product_name));
                        
                        echo "<div class='prod-card'>";
                        echo "<a href=product-details.php?productId=$product_id>";
                        echo "<div class='image-container'>";
                        echo "<img src='./uploads/products/$product_image' alt=''>";
                        echo "</div>";
                        echo "<p class='brand-name'>$product_brand</p>";
                        echo "<p class='prod-name'>$product_name_Formatted</p>";
                        echo "<p class='prod-price'>PHP $format_price.00</p>";
                        echo "</a>";
                        echo "</div>";
                    }
                }
                
                echo "</div>";
            }
        }else{
            echo '<div class=searchMsg>';
            echo "<h2 class=search-result>Please enter a keyword to perform the search.</h2>";
            echo "<p>We're sorry, but you haven't entered any search keyword. </p>";
            echo '</div>';
        }            
    }
    

                        //MODIFIED USING ID
    function trendingCarouselLg()
    {
        global $con;
    
        // Retrieve distinct main category IDs
        $query = "SELECT DISTINCT main_category_id FROM sub_category";
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            // Handle the case when the query fails
            // Display an error message or fallback behavior
            return;
        }
    
        $mainCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
        echo '<div class="carousel">';
        echo '<p class="title-carousel">Trending</p>';
    
        // FIRST ROW
        echo '<div class="carousel-sc">';
    
        $displayedItems = array(); // Keep track of displayed items
        $itemCount = 0; // Keep track of the total number of displayed items
    
        foreach ($mainCategoryIDs as $mainCategory) {
            $main_category_id = $mainCategory['main_category_id'];
    
            // Retrieve two subcategory IDs for each main category
            $query = "SELECT sub_category_id
                        FROM sub_category
                        WHERE main_category_id = '$main_category_id'
                        ORDER BY RAND()
                        LIMIT 2";
    
            $result = mysqli_query($con, $query);
    
            if (!$result) {
                // Handle the case when the query fails
                // Display an error message or fallback behavior
                continue; // Skip to the next iteration if the query fails
            }
    
            $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
            foreach ($subCategoryIDs as $subCategory) {
                $sc_id = $subCategory['sub_category_id'];
    
                $select_product = "SELECT productImage, sub_category_id FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                $result_product = mysqli_query($con, $select_product);
                $row_product = mysqli_fetch_assoc($result_product);
    
                // Retrieve the sub_category_name using sc_id
                $query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                $result_name = mysqli_query($con, $query);
                $subCategoryName = mysqli_fetch_assoc($result_name);
                $nameFormatted = ucwords(strtolower($subCategoryName['sub_category_name']));
    
                // Check if the query returned a valid result
                if ($row_product && isset($row_product['productImage'])) {
                    $productImage = $row_product['productImage'];
                } else {
                    // Skip displaying the carousel item if the product image is not found
                    continue;
                }
    
                // Check if the item is already displayed in the first row
                if (!in_array($sc_id, $displayedItems)) {
                    echo '<div class="carousel-item">';
                    echo '<div class="carousel-item-styling">';
                    echo '<a href="index.php?sub_category_id=' . $sc_id . '">';
    
                    // Add the image and text elements
                    echo '<div class="image-container">';
                    echo '<img src="./uploads/products/' . $productImage . '" alt="">';
                    echo '</div>';
                    echo '<p class="sc-name">' . $nameFormatted . '</p>';
    
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
    
                    // Add the item to the displayed items array
                    $displayedItems[] = $sc_id;
                    $itemCount++;
    
                    // Check if the first row has 5 items
                    if ($itemCount == 5) {
                        break 2; // Exit both loops if the first row has 5 items
                    }
                }
            }
        }
    
        echo '</div>'; // Close the first row
    
        // SECOND ROW
        echo '<div class="carousel-sc">';
    
        foreach ($mainCategoryIDs as $mainCategory) {
            $main_category_id = $mainCategory['main_category_id'];
    
            // Retrieve subcategory IDs for each main category
            $query = "SELECT sub_category_id
                        FROM sub_category
                        WHERE main_category_id = '$main_category_id'
                        ORDER BY RAND()";
    
            $result = mysqli_query($con, $query);
    
            if (!$result) {
                // Handle the case when the query fails
                // Display an error message or fallback behavior
                continue; // Skip to the next iteration if the query fails
            }
    
            $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
            foreach ($subCategoryIDs as $subCategory) {
                $sc_id = $subCategory['sub_category_id'];
    
                // Check if the item is already displayed in the first row
                if (!in_array($sc_id, $displayedItems)) {
                    $select_product = "SELECT productImage, sub_category_id FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                    $result_product = mysqli_query($con, $select_product);
                    $row_product = mysqli_fetch_assoc($result_product);
    
                    // Retrieve the sub_category_name using sc_id
                    $query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                    $result_name = mysqli_query($con, $query);
                    $subCategoryName = mysqli_fetch_assoc($result_name);
                    $nameFormatted = ucwords(strtolower($subCategoryName['sub_category_name']));
    
                    // Check if the query returned a valid result
                    if ($row_product && isset($row_product['productImage'])) {
                        $productImage = $row_product['productImage'];
                    } else {
                        // Skip displaying the carousel item if the product image is not found
                        continue;
                    }
    
                    echo '<div class="carousel-item">';
                    echo '<div class="carousel-item-styling">';
                    echo '<a href="index.php?sub_category_id=' . $sc_id . '">';
    
                    // Add the image and text elements
                    echo '<div class="image-container">';
                    echo '<img src="./uploads/products/' . $productImage . '" alt="">';
                    echo '</div>';
                    echo '<p class="sc-name">' . $nameFormatted . '</p>';
    
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
    
                    // Add the item to the displayed items array
                    $displayedItems[] = $sc_id;
                    $itemCount++;
    
                    // Check if the second row has 5 items
                    if ($itemCount == 10) {
                        break 2; // Exit both loops if the second row has 5 items
                    }
                }
            }
        }
    
        echo '</div>'; // Close the second row
    
        echo '</div>'; // Close the carousel container
    }
                    
    function trendingCarouselSm()
    {
        global $con;
    
        // Retrieve distinct main category IDs
        $query = "SELECT DISTINCT main_category_id FROM sub_category";
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            // Handle the case when the query fails
            // Display an error message or fallback behavior
            return;
        }
    
        $mainCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
        echo '<div class="carousel">';
        echo '<p class="title-carousel">Trending</p>';
    
        echo '<div class="carousel-sc">';
    
        $displayedItems = array(); // Keep track of displayed items
        $itemCount = 0; // Keep track of the total number of displayed items
    
        foreach ($mainCategoryIDs as $mainCategory) {
            $main_category_id = $mainCategory['main_category_id'];
    
            // Retrieve subcategory IDs for each main category
            $query = "SELECT sub_category_id
                      FROM sub_category
                      WHERE main_category_id = '$main_category_id'
                      ORDER BY RAND()";
    
            $result = mysqli_query($con, $query);
    
            if (!$result) {
                // Handle the case when the query fails
                // Display an error message or fallback behavior
                continue; // Skip to the next iteration if the query fails
            }
    
            $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
            foreach ($subCategoryIDs as $subCategory) {
                $sc_id = $subCategory['sub_category_id'];
    
                // Check if the item is already displayed
                if (!in_array($sc_id, $displayedItems)) {
                    $select_product = "SELECT productImage, sub_category_id FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                    $result_product = mysqli_query($con, $select_product);
                    $row_product = mysqli_fetch_assoc($result_product);
    
                    // Retrieve the sub_category_name using sc_id
                    $query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                    $result_name = mysqli_query($con, $query);
                    $subCategoryName = mysqli_fetch_assoc($result_name);
                    $nameFormatted = ucwords(strtolower($subCategoryName['sub_category_name']));
    
                    // Check if the query returned a valid result
                    if ($row_product && isset($row_product['productImage'])) {
                        $productImage = $row_product['productImage'];
                    } else {
                        // Set a default image path or handle the case when no product image is found
                        $productImage = "./uploads/products/default-image.webp";
                        continue; // Skip displaying the carousel item if the product image is not found
                    }
    
                    echo '<div class="carousel-item">';
                    echo '<div class="carousel-item-styling">';
                    echo '<a href="index.php?sub_category_id=' . $sc_id . '">';
    
                    // Add the image and text elements
                    echo '<div class="image-container">';
                    echo '<img src="./uploads/products/' . $productImage . '" alt="">';
                    echo '</div>';
                    echo '<p class="sc-name">' . $nameFormatted . '</p>';
    
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
    
                    // Add the item to the displayed items array
                    $displayedItems[] = $sc_id;
                    $itemCount++;
    
                    // Check if the desired number of items is displayed
                    if ($itemCount == 6) {
                        break 2; // Exit both loops if the desired number of items is displayed
                    }
                }
            }
        }
    
        echo '</div>'; // Close the carousel container
        echo '</div>'; // Close the carousel-sc div
    }
    
    function mainCarouselLg()
    {
        global $con;
    
        // Retrieve the specified main_category_id from the URL parameter
        $mc_id = $_GET["main_category_id"];
    
        // Retrieve distinct main category IDs
        $query = "SELECT DISTINCT main_category_id, main_category_name FROM sub_category JOIN main_category USING (main_category_id)";
        $result = mysqli_query($con, $query);
    
        if (!$result) {
            // Handle the case when the query fails
            // Display an error message or fallback behavior
            return;
        }
    
        $mainCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
        echo '<div class="carousel">';
        $trendingTitle = '';
        foreach ($mainCategoryIDs as $mainCategory) {
            if ($mainCategory['main_category_id'] == $mc_id) {
                $trendingTitle = $mainCategory['main_category_name'];
                break;
            }
        }
        $mcFormatted = ucwords(strtolower($trendingTitle));
    
        echo '<p class="title-carousel">Explore ' . $mcFormatted . '</p>';
    
        // FIRST ROW
        echo '<div class="carousel-sc">';
    
        $displayedItems = array(); // Keep track of displayed items
        $itemCount = 0; // Keep track of the total number of displayed items
    
        foreach ($mainCategoryIDs as $mainCategory) {
            $main_category_id = $mainCategory['main_category_id'];
    
            // Skip the iteration if the main_category_id doesn't match the specified one
            if ($mc_id != $main_category_id) {
                continue;
            }
    
            // Retrieve subcategory names for the specified main category
            $query = "SELECT sub_category_id
                      FROM sub_category
                      WHERE main_category_id = '$main_category_id'
                      ORDER BY RAND()";
    
            $result = mysqli_query($con, $query);
    
            if (!$result) {
                // Handle the case when the query fails
                // Display an error message or fallback behavior
                continue; // Skip to the next iteration if the query fails
            }
    
            $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
            $rowItemCount = 0; // Keep track of the number of items in the current row
    
            foreach ($subCategoryIDs as $subCategory) {
                $sc_id = $subCategory['sub_category_id'];
    
                $select_product = "SELECT productImage FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                $result_product = mysqli_query($con, $select_product);
                $row_product = mysqli_fetch_assoc($result_product);
                $nameFormatted = '';
    
                // Check if the query returned a valid result
                if ($row_product && isset($row_product['productImage'])) {
                    $productImage = $row_product['productImage'];
    
                    // Retrieve the sub_category_name from the sub_category table
                    $sub_category_query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                    $sub_category_result = mysqli_query($con, $sub_category_query);
                    $sub_category_row = mysqli_fetch_assoc($sub_category_result);
    
                    if ($sub_category_row && isset($sub_category_row['sub_category_name'])) {
                        $nameFormatted = ucwords(strtolower($sub_category_row['sub_category_name']));
                    }
                } else {
                    // Set a default image path or handle the case when no product image is found
                    $sub_category_query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                    $sub_category_result = mysqli_query($con, $sub_category_query);
                    $sub_category_row = mysqli_fetch_assoc($sub_category_result);
    
                    if ($sub_category_row && isset($sub_category_row['sub_category_name'])) {
                        $nameFormatted = ucwords(strtolower($sub_category_row['sub_category_name']));
                    }
                }
    
                // Check if the item is already displayed in the first row
                // ...
        // Check if the item is already displayed in the first row
            if (!in_array($sc_id, $displayedItems)) {
                // Retrieve the productImage from the database
                $select_product = "SELECT productImage FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                $result_product = mysqli_query($con, $select_product);
                $row_product = mysqli_fetch_assoc($result_product);

                // Check if a product image is found and the file exists
                if ($row_product && isset($row_product['productImage'])) {
                    $productImage = $row_product['productImage'];
                    $imagePath = "./uploads/products/" . $productImage;

                    // Check if the product image file exists
                    if (file_exists($imagePath)) {
                        // Retrieve the sub_category_name from the sub_category table
                        $sub_category_query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                        $sub_category_result = mysqli_query($con, $sub_category_query);
                        $sub_category_row = mysqli_fetch_assoc($sub_category_result);

                        if ($sub_category_row && isset($sub_category_row['sub_category_name'])) {
                            $nameFormatted = ucwords(strtolower($sub_category_row['sub_category_name']));
                        }

                        // Display the carousel item
                        echo '<div class="carousel-item">';
                        echo '<div class="carousel-item-styling">';
                        echo '<a href="index.php?sub_category_id=' . $sc_id . '">';
                        echo '<div class="image-container">';
                        echo '<img src="' . $imagePath . '" alt="">';
                        echo '</div>';
                        echo '<p class="sc-name">' . $nameFormatted . '</p>';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';

                        // Add the displayed item to the array
                        $displayedItems[] = $sc_id;

                        // Increment the displayed item count and row item count
                        $itemCount++;
                        $rowItemCount++;

                        // Break the loop if the row item count reaches 5
                        if ($rowItemCount >= 5) {
                            break;
                        }
                    }
                }
            }
        // ...

            }
    
            // Break the loop if the total item count reaches 10
            if ($itemCount >= 10) {
                break;
            }
        }
    
        echo '</div>'; // Close the first row container
    
        // SECOND ROW
        echo '<div class="carousel-sc">';
    
        // Reset the row item count for the second row
        $rowItemCount = 0;
    
        foreach ($mainCategoryIDs as $mainCategory) {
            $main_category_id = $mainCategory['main_category_id'];
    
            // Skip the iteration if the main_category_id doesn't match the specified one
            if ($mc_id != $main_category_id) {
                continue;
            }
    
            // Retrieve subcategory names for the specified main category
            $query = "SELECT sub_category_id
                      FROM sub_category
                      WHERE main_category_id = '$main_category_id'
                      ORDER BY RAND()";
    
            $result = mysqli_query($con, $query);
    
            if (!$result) {
                // Handle the case when the query fails
                // Display an error message or fallback behavior
                continue; // Skip to the next iteration if the query fails
            }
    
            $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
            // ...
        foreach ($subCategoryIDs as $subCategory) {
            $sc_id = $subCategory['sub_category_id'];

            // Check if the item is already displayed in the first row
            if (!in_array($sc_id, $displayedItems)) {
                $select_product = "SELECT productImage FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                $result_product = mysqli_query($con, $select_product);
                $row_product = mysqli_fetch_assoc($result_product);
                $nameFormatted = '';

                // Check if the query returned a valid result
                if ($row_product && isset($row_product['productImage'])) {
                    $productImage = $row_product['productImage'];

                    // Retrieve the sub_category_name from the sub_category table
                    $sub_category_query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                    $sub_category_result = mysqli_query($con, $sub_category_query);
                    $sub_category_row = mysqli_fetch_assoc($sub_category_result);

                    if ($sub_category_row && isset($sub_category_row['sub_category_name'])) {
                        $nameFormatted = ucwords(strtolower($sub_category_row['sub_category_name']));
                    }
                } else {
                    // Set a default image path or handle the case when no product image is found
                    $productImage = null;
                }

                // Skip displaying the carousel item if the product image is not found
                if (empty($productImage)) {
                    continue;
                }

                // Display the carousel item
                echo '<div class="carousel-item">';
                echo '<div class="carousel-item-styling">';
                echo '<a href="index.php?sub_category_id=' . $sc_id . '">';

                // Add the image and text elements
                echo '<div class="image-container">';
                echo '<img src="./uploads/products/' . $productImage . '" alt="">';
                echo '</div>';
                echo '<p class="sc-name">' . $nameFormatted . '</p>';

                echo '</a>';
                echo '</div>';
                echo '</div>';

                // Increment the displayed item count and row item count
                $itemCount++;
                $rowItemCount++;

                // Break the loop if the row item count reaches 5
                if ($rowItemCount >= 5) {
                    break;
                }
            }
        }
        // ...

    
            // Break the loop if the total item count reaches 10
            if ($itemCount >= 10) {
                break;
            }
        }
    
        echo '</div>'; // Close the second row container
    
        echo '</div>'; // Close the main carousel container
    }

    function mainCarouselSm()
    {
        global $con;

        // Retrieve the specified main_category_id from the URL parameter
        $mc_id = $_GET["main_category_id"];
        $query_mc_name = "SELECT main_category_name FROM main_category WHERE main_category_id = '$mc_id'";
        $result_mc_name = mysqli_query($con, $query_mc_name);
        $mainCategoryName = mysqli_fetch_assoc($result_mc_name);
        $mc_name = ucwords(strtolower($mainCategoryName['main_category_name']));

        // Retrieve subcategory IDs for the specified main category
        $query = "SELECT sub_category_id
                FROM sub_category
                WHERE main_category_id = '$mc_id'
                ORDER BY RAND()
                LIMIT 6";

        $result = mysqli_query($con, $query);

        if (!$result) {
            // Handle the case when the query fails
            // Display an error message or fallback behavior
            return;
        }

        $subCategoryIDs = mysqli_fetch_all($result, MYSQLI_ASSOC);

        echo '<div class="carousel">';
        echo '<p class="title-carousel">Explore '.$mc_name.'</p>';

        echo '<div class="carousel-sc">';

        foreach ($subCategoryIDs as $subCategory) {
            $sc_id = $subCategory['sub_category_id'];

            // Retrieve the sub_category_name using sc_id
            $query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
            $result_name = mysqli_query($con, $query);
            $subCategoryName = mysqli_fetch_assoc($result_name);
            $nameFormatted = ucwords(strtolower($subCategoryName['sub_category_name']));

            $select_product = "SELECT productImage, sub_category_id FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
            $result_product = mysqli_query($con, $select_product);
            $row_product = mysqli_fetch_assoc($result_product);

            // Check if the query returned a valid result
            if ($row_product && isset($row_product['productImage'])) {
                $productImage = $row_product['productImage'];
            } else {
                // Set a default image path or handle the case when no product image is found
                $productImage = null;
            }

            // Skip displaying the carousel item if the product image is not found
            if (empty($productImage)) {
                continue;
            }

            echo '<div class="carousel-item">';
            echo '<div class="carousel-item-styling">';
            echo '<a href="index.php?sub_category_id=' . $sc_id . '">';

            // Add the image and text elements
            echo '<div class="image-container">';
            echo '<img src="./uploads/products/' . $productImage . '" alt="">';
            echo '</div>';
            echo '<p class="sc-name">' . $nameFormatted . '</p>';

            echo '</a>';
            echo '</div>';
            echo '</div>';
        }

        echo '</div>'; // Close the carousel container
        echo '</div>'; // Close the carousel-sc div
    }

    function containerMore() {
        global $con;
        ?>
        <div class="container-more">
            <div class="left-side">
                <div class="image-container">
                    <p class="title-mc">More from Skincare</p>
                    <img class="logo-heart" src="./uploads/main_categories/LOGO-HEART.png" alt="">
                    <img src="./uploads/main_categories/snailwhite.webp" alt="">
                    <p class="brand">SNAILWHITE</p>
                </div>
            </div>
    
            <div class="right-side">
                <div class="row">
                    <?php
                    // Query to retrieve unique sub_category_ids, sub_category_names, and productImages for main_category_id = 1 from the product table
                    $sql = "SELECT DISTINCT sub_category_id, productImage FROM `product` WHERE main_category_id = 1 ORDER BY RAND()";
                    $result = $con->query($sql);
    
                    if ($result->num_rows > 0) {
                        $displayedSubCategoryIDs = array(); // Array to track displayed sub_category_ids
    
                        while ($row = $result->fetch_assoc()) {
                            $sc_id = $row["sub_category_id"];
    
                            // Check if sub_category_id has already been displayed
                            if (in_array($sc_id, $displayedSubCategoryIDs)) {
                                continue; // Skip this iteration and fetch another row
                            }
    
                            // Add sub_category_id to the displayed array
                            $displayedSubCategoryIDs[] = $sc_id;
    
                            // Retrieve the sub_category_name using sc_id from the sub_category table
                            $query = "SELECT sub_category_name FROM sub_category WHERE sub_category_id = '$sc_id'";
                            $result_name = mysqli_query($con, $query);
                            $subCategoryName = mysqli_fetch_assoc($result_name);
                            $sc_name = $subCategoryName['sub_category_name'];
    
                            // Get the first product image for the sub-category id
                            $sql_first_image = "SELECT productImage FROM `product` WHERE sub_category_id = '$sc_id' LIMIT 1";
                            $result_first_image = $con->query($sql_first_image);
                            if ($result_first_image->num_rows > 0) {
                                $first_image_row = $result_first_image->fetch_assoc();
                                $first_product_image = $first_image_row["productImage"];
                            } else {
                                $first_product_image = ""; // Set a default image if no image found
                            }
    
                            // Display the sub_category_name and first product image
                            ?>
                            <div class="column">
                                <div class="image-container">
                                    <a href="index.php?sub_category_id=<?php echo $sc_id ?>">
                                        <img src="./uploads/products/<?php echo $first_product_image; ?>" alt="">
                                    </a>
                                </div>
                                <a href="index.php?sub_category_id=<?php echo $sc_id ?>">
                                    <p class="sc-title"><?php echo $sc_name; ?></p>
                                </a>
    
                                <!-- Content for the div in the row -->
                            </div>
                            <?php
    
                            // Check if the displayed array has reached the desired count
                            if (count($displayedSubCategoryIDs) >= 6) {
                                break; // Exit the loop if 6 unique sub_category_ids have been displayed
                            }
                        }
    
                        // Check if the desired count of 6 unique sub_category_ids has not been reached
                        if (count($displayedSubCategoryIDs) < 6) {
                            echo "Insufficient unique sub_category_ids.";
                        }
                    } else {
                        echo "No products found for main_category_id 1.";
                    }
    
                    // Close the database connection
                    $con->close();
                    ?>
                </div>
                <a class="link-skin" href="index.php?main_category_id=<?php echo $sc_id ?>">
                    <button class="skincare">GO TO SKINCARE</button>
                </a>
            </div>
        </div>
        <?php
    }
    

                        // END LINE MODIFIED USING ID


    function allProduct(){
        global $con;
    
        // Get 3 random main_category_id
        $selectMain = "SELECT * FROM `main_category` ORDER BY RAND() LIMIT 5";
        $resultMain = mysqli_query($con, $selectMain);
    
        $mainCategories = array(); // Array to store main category IDs
    
        while ($rowMain = mysqli_fetch_assoc($resultMain)) {
            $main_category_id = $rowMain["main_category_id"];
            $mainCategories[] = $main_category_id; // Add main category ID to the array
    
            // Retrieve main category name
            $selectMainName = "SELECT * FROM `main_category` WHERE main_category_id = '$main_category_id'";
            $resultMainName = mysqli_query($con, $selectMainName);
            $rowMainName = mysqli_fetch_assoc($resultMainName);
            $mc_name = '';
            
            if ($rowMainName && isset($rowMainName["main_category_name"])) {
                $mc_name = $rowMainName["main_category_name"];
                $mc_name_Formatted = ucwords(strtolower($mc_name));
            }
    
            $selectSub = "SELECT * FROM `sub_category` WHERE main_category_id = '$main_category_id' LIMIT 1";
            $resultSub = mysqli_query($con, $selectSub);
            
            while ($rowSub = mysqli_fetch_assoc($resultSub)) {
                $sc_id = $rowSub["sub_category_id"];
                $sc_name = $rowSub["sub_category_name"];
                $sc_name_Formatted = ucwords(strtolower($sc_name));
        
                echo "<div class='container-row'>";
                echo "<div class='head-row'>";
                echo "<div class='categories'>";
                echo "<p class='category'>$sc_name_Formatted</p>";
                echo "<div class='container-sub-category'>";
                    echo "<img src='./uploads/main_categories/LOGO-HEART.png' alt=''>";
                    echo "<p class='sub-category'>in $mc_name_Formatted</p>";
                echo "</div>";
                echo "</div>";
                echo "<a href=index.php?sub_category_id=$sc_id><button class='see-all-button'>See All <i class='fa-solid fa-arrow-right'></i></button></a>";
                echo "</div>";
                echo "<div class='prod-row-scroll'>";

                echo "<div class='prod-row'>";
                
                $select = "SELECT * FROM `product` where sub_category_id = '$sc_id' ORDER BY RAND() LIMIT 5";
                $result = mysqli_query($con, $select);
                
                while ($row = mysqli_fetch_assoc($result)) {
                    $product_id = $row["productId"];
                    $product_name = $row["productName"];
                    $product_brand = $row["productBrand"];
                    $product_price = $row["productPrice"];
                    $format_price = number_format($product_price);
                    $product_image = $row["productImage"];
                    $product_qty = $row["productQty"];
                    $hide = $row["isHide"];
                    if($product_qty > 0 && $hide == 0){
                        $product_name_Formatted = ucwords(strtolower($product_name));
                    echo "<div class='prod-card'>";
                    echo "<a href=product-details.php?productId=$product_id>";
                    echo "<div class='image-container'>";
                    echo "<img src='./uploads/products/$product_image' alt=''>";
                    echo "</div>";
                    echo "<p class='brand-name'>$product_brand</p>";
                    echo "<p class='prod-name'>$product_name_Formatted</p>";
                    echo "<p class='prod-price'>PHP $format_price.00</p>";
                    echo "</a>";
                    echo "</div>";
                    }
                    

                }
                echo "</div>";
                
                echo "</div>";
                echo "</div>";
            }
        }
    
        // Rest of the code...
    }

    function relatedProduct(){
        global $con;
        
        $productId = $_GET['productId']; // Assuming you retrieve the productId from the URL parameter
    
        $selectProduct = "SELECT sub_category_id FROM `product` WHERE productId = '$productId'";
        $resultProduct = mysqli_query($con, $selectProduct);
        $rowProduct = mysqli_fetch_assoc($resultProduct);
        $sc_id = $rowProduct['sub_category_id'];
    
        echo "<div class='container-row'>";
        echo "<div class='head-row'>";
        echo "<div class='categories'>";
    
        $selectSub = "SELECT * FROM `sub_category` WHERE sub_category_id = '$sc_id' LIMIT 1";
        $resultSub = mysqli_query($con, $selectSub);
        $rowSub = mysqli_fetch_assoc($resultSub);
    
        $sc_name = $rowSub["sub_category_name"];
        $sc_name_Formatted = ucwords(strtolower($sc_name));
    
        echo "<p class='category'>Related Products</p>";
        echo "<div class='container-sub-category'>";
        echo "<img src='./uploads/main_categories/LOGO-HEART.png' alt=''>";
        echo "<p class='sub-category'>in $sc_name_Formatted</p>";
        echo "</div>";
        echo "</div>";
        echo "<a href=index.php?sub_category_id=$sc_id><button class='see-all-button'>See All <i class='fa-solid fa-arrow-right'></i></button></a>";
        echo "</div>";
        echo "<div class='prod-row-scroll'>";
        echo "<div class='prod-row'>";
    
        $select = "SELECT * FROM `product` WHERE sub_category_id = '$sc_id' AND productId != '$productId' ORDER BY RAND() LIMIT 5";
        $result = mysqli_query($con, $select);
    
        while ($row = mysqli_fetch_assoc($result)) {
            $product_id = $row["productId"];
            $product_name = $row["productName"];
            $product_brand = $row["productBrand"];
            $product_price = $row["productPrice"];
            $format_price = number_format($product_price);
            $product_image = $row["productImage"];
            $product_name_Formatted = ucwords(strtolower($product_name));
            $product_qty = $row["productQty"];
            $hide = $row["isHide"];
            
            if($product_qty > 0 && $hide == 0){
            echo "<div class='prod-card'>";
            echo "<a href=product-details.php?productId=$product_id>";
            echo "<div class='image-container'>";
            echo "<img src='./uploads/products/$product_image' alt=''>";
            echo "</div>";
            echo "<p class='brand-name'>$product_brand</p>";
            echo "<p class='prod-name'>$product_name_Formatted</p>";
            echo "<p class='prod-price'>PHP $format_price.00</p>";
            echo "</a>";
            echo "</div>";
            }
        }
    
        echo "</div>";
        echo "</div>";
        echo "</div>";
    
        // Rest of the code...
    }
    

    function addMainCategory(){
        global $con;
        $error = array();
        if (isset($_POST["submit_add_mc"])){
            $mc_name = $_POST["mc_name"];
            $hero_img = $_FILES["hero_img"]["name"];
            $image_temp = $_FILES["hero_img"]["tmp_name"];
            $select = "SELECT * FROM `main_category` WHERE main_category_name = '$mc_name'";
            $result = mysqli_query($con, $select);
            $row = mysqli_num_rows($result);
            
            if ($row > 0){
                $error[] = "Main Category already exist!";
            }else if(empty($mc_name) || empty($hero_img)){
                $error[] = "Please fill the field!";
            }else{
                move_uploaded_file($image_temp,"../uploads/main_categories/$hero_img");
                $capitalized_mc_name = ucwords($mc_name);
                $insert = "INSERT INTO `main_category`( `main_category_img`, `main_category_name`) VALUES ('$hero_img' ,'$capitalized_mc_name')";
                $result = mysqli_query($con,$insert);

                if ($result){
                  $msg = "Category Inserted Successfully!";
                  $redirectUrl = "admin.php?view_mc_category";
                  messageModal($msg, $redirectUrl); //LINE 154
                }
            }
        }
        return $error;
    }
    
    function addSubCategory(){
        global $con;
        $error = array();
        if (isset($_POST["submit_add_sc"])){
            $mc_id = $_POST["main_category"];
            $sc_name = $_POST["sc_name"];
            $selectSub = "SELECT * FROM `sub_category` WHERE sub_category_name = '$sc_name'";
            $resultSub = mysqli_query($con, $selectSub);
            $rowSub = mysqli_num_rows($resultSub);
            if($rowSub > 0 ){
                $error[] = "Sub Category already exist!";
            }else if (empty($sc_name) || empty($mc_id)){
                $error[] = "Please fill the field!";
            }else{
                $capitalized_sc_name = ucwords($sc_name);
                $insertSub = "INSERT INTO `sub_category`(main_category_id, `sub_category_name`) VALUES ('$mc_id','$capitalized_sc_name')";
                $resultSub = mysqli_query($con, $insertSub);

                if($resultSub){
                  $msg = "Category Inserted Successfully!";
                  $redirectUrl = "admin.php?view_sc_category";
                  messageModal($msg, $redirectUrl);
                }
            }
        }
        return $error;

    }

    function addProduct(){
        global $con;
        $error = array();
        if(isset($_POST["submit_product"])){
            $product_name = $_POST["productName"];
            $product_brand = $_POST["productBrand"];
            $product_keyword = $_POST["productKeyword"];
            $product_price = $_POST["productPrice"];
            $mc_id = $_POST["main_category"];
            $sc_id = $_POST["sub_category"];
            $product_qty = $_POST["qty"];

            $product_image = $_FILES["productImage"]["name"];
            $image_temp = $_FILES["productImage"]["tmp_name"];
    
            if(empty($product_name) ||  empty($product_brand) || empty($product_keyword) || empty($product_price) || empty($product_qty) || empty($mc_id) || empty($sc_id) || empty($product_image)){
                $error[] = "<h1>All fields are required!</h1>";
            }else if(filter_input(INPUT_POST, "productPrice", FILTER_VALIDATE_INT) == false){
                $error [] = "<h1>Invalid Price!</h1>";
            }else if(filter_input(INPUT_POST, "qty", FILTER_VALIDATE_INT) == false){
                $error [] = "<h1>Invalid Quantity!</h1>";
            }
            else{

                move_uploaded_file($image_temp,"../uploads/products/$product_image");
                $capitalized_name = ucwords($product_name);
                $capitalized_brand = ucwords($product_brand);
                $capitalized_keyword = ucwords($product_keyword);
                $insert = "INSERT INTO `product`(`productName`, `productBrand`, `productKeyword`, `main_category_id`, `sub_category_id`, `productPrice`, `productQty`, `productImage`) VALUES ('$capitalized_name','$capitalized_brand','$capitalized_keyword','$mc_id','$sc_id','$product_price','$product_qty','$product_image')";
                $result = mysqli_query($con, $insert);
                if ($result){
                  $msg = "Product Inserted Successfully!";
                  $redirectUrl = "admin.php?view_product";
                  messageModal($msg, $redirectUrl);
                }
            }
        }
        return $error;

    }
  
    function messageModal($msg, $redirectUrl) {
      echo "<div id='myModal' class='modal'>
             <div class='modal-content'>
               <h3 class='modal-text'>$msg</h3>
               <button class='Bots'>Okay</button>
             </div>
           </div>
           
           <style>
             /* Modal CSS styles */
             .modal {
              display: flex;
              align-items: flex-start;
              justify-content: center;
              position: fixed;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background-color: rgba(0, 0, 0, 0.6);
              z-index: 9999;
            }
          
            .modal-content {
              background-color: #fff;
              width: 300px;
              height: 100px;
              padding: 20px;
              border-radius: 5px;
              text-align: center;
              margin-top: 5vh;
            }
          
            .Bots {
              position: absolute;
              bottom: 10px;
              right: 10px;
              display: inline-block;
              padding: 8px 16px;
              background-color: #FFCF1F;
              color: black;
              cursor: pointer;
              border-radius: 10px;
              font-size: 0.8rem;
            }
          
            .modal-text {
              font-size: 1.1rem;
            }
           </style>
           
           <script>
             // Get the modal
             var modal = document.getElementById('myModal');
           
             // Get the button element
             var button = document.querySelector('.Bots');
           
             // When the user clicks on the button, close the modal and redirect
             button.addEventListener('click', function() {
               modal.style.display = 'none';
               window.location.href = '$redirectUrl';
             });
           
             // When the user clicks anywhere outside of the modal, close it and redirect
             window.onclick = function(event) {
               if (event.target == modal) {
                 modal.style.display = 'none';
                 window.location.href = '$redirectUrl';
               }
             };
           
             // Show the modal
             modal.style.display = 'flex';
           </script>";
  }

  function messageConfirm($msg, $redirectUrl) {
    echo "<div id='myModal' class='modal'>
           <div class='modal-content'>
           <span class='close'>&times;</span>
           <div class='icon-bg'>
           <i class='fa-regular fa-check-circle fa-4x'></i>
           </div>
           <br>
           <h3>Thank you for your order!</h3>
             <h3 class='modal-text'>$msg</h3>
           </div>
         </div>
         
         <style>
           /* Modal CSS styles */
           .modal {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 9999;
          }
        
          .modal-content {
            background-color: red;
            max-width: 400px;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin-top: 5vh;
            position: relative;
          }
          .modal-content .fa-check-circle{
            color:green;
          }
          
          .close {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.5rem;
            color: #FFF;
            cursor: pointer;
          }
        
        
          .modal-text {
            font-size: 1.1rem;
          }
         </style>
         
         <script>
           // Get the modal
           var modal = document.getElementById('myModal');
         
           // Get the close button element
           var closeButton = document.querySelector('.close');
         
           // When the user clicks on the close button, close the modal and redirect
           closeButton.addEventListener('click', function() {
             modal.style.display = 'none';
             window.location.href = '$redirectUrl';
           });
         
           // When the user clicks anywhere outside of the modal, close it and redirect
           window.onclick = function(event) {
             if (event.target == modal) {
               modal.style.display = 'none';
               window.location.href = '$redirectUrl';
             }
           };
         
           // Show the modal
           modal.style.display = 'flex';
         </script>";
}


  





    
