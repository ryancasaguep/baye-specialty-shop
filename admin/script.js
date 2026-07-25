function highlight_link() {
    let links = document.querySelectorAll("li");
    let bodyId = document.querySelector("body").id;

    for (let link of links) {
        if (link.dataset.active == bodyId) {
            link.classList.add("active");
        }
    }
}

function selected_order_list(item) {
    var listItems = document.querySelectorAll(".order-list li");

    listItems[0].classList.add("active");

    listItems.forEach(function (item) {
        item.addEventListener("click", function () {
            listItems.forEach(function (li) {
                li.classList.remove("active");
            });

            this.classList.add("active");
        });
    });

    var content_listItems = document.querySelectorAll(".content-order-list li");

    content_listItems[0].classList.add("active");

    content_listItems.forEach(function (item) {
        item.addEventListener("click", function () {
            content_listItems.forEach(function (li) {
                li.classList.remove("active");
            });

            this.classList.add("active");
        });
    });
}

function print_order_list() {
    $(document).ready(function () {
        $(".order-list li").click(function () {
            var order_status = $(this).data("id");

            $.ajax({
                url: "ajax/order_status.php",
                method: "POST",
                data: { order_status: order_status },
                beforeSend: function () {
                    $(".orders").html("<h3 class='h-100 d-flex align-items-center justify-content-center text-white mb-5'>loading . . .</h3>");
                },
                success: function (response) {
                    $(".orders").html(response);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                },
            });
        });
    });
}

function order_details() {
    $(document).ready(function () {
        $(".order_details_btn").click(function () {
            var order_id = $(this).data("id");

            $.ajax({
                url: "ajax/order_details.php",
                method: "POST",
                data: { order_id: order_id },
                beforeSend: function () {
                    $(".order_details").html("<h3 class='h-100 d-flex align-items-center justify-content-center text-white mb-5'>loading . . .</h3>");
                },
                success: function (response) {
                    $(".order_details").html(response);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                },
            });
        });
    });
}

function main_category_search() {
    $(document).ready(function () {
        $("#main_cat_search_input").on("keyup", function () {
            var query = $(this).val();

            $.ajax({
                url: "ajax/main_category_search.php",
                method: "POST",
                data: { main_category_search: query },
                success: function (response) {
                    $(".mainCatTable").html(response);
                },
            });
        });
    });
}

function sub_category_search() {
    $(document).ready(function () {
        $("#sub_cat_search_input").on("keyup", function () {
            var query = $(this).val();

            $.ajax({
                url: "ajax/sub_category_search.php",
                method: "POST",
                data: { sub_category_search: query },
                success: function (response) {
                    $(".subCatTable").html(response);
                },
            });
        });
    });
}

function crop_image_for_cat() {
    const cropButton = document.getElementById("cropButton");
    cropButton.addEventListener("click", function () {
        const canvas = cropper.getCroppedCanvas();

        const croppedDataUrl = canvas.toDataURL("image/jpeg");

        const croppedImageInput = document.getElementById("croppedImage");
        croppedImageInput.value = croppedDataUrl;
    });

    const inputImage = document.getElementById("inputImage");
    const image = document.getElementById("image");
    let cropper;

    inputImage.addEventListener("change", function (event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            const imgDataUrl = event.target.result;
            image.src = imgDataUrl;

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(image, {
                aspectRatio: 3 / 2,
                viewMode: 3,
                dragMode: "crop",
                guides: true,
                autoCrop: true,
            });
        };

        reader.readAsDataURL(file);
    });
}

function product_search() {
    $(document).ready(function () {
        $("#product_search_input").on("keyup", function () {
            var query = $(this).val();

            $.ajax({
                url: "ajax/product_search.php",
                method: "POST",
                data: { product_search: query },
                success: function (response) {
                    $(".productTable").html(response);
                },
            });
        });
    });
}

function product_filter() {
    $(document).ready(function () {
        $("#product_filter").on("click", function () {
            var selectedValue = $(this).val();
            $.ajax({
                url: "ajax/product_hidden.php",
                method: "POST",
                data: { product_filter: selectedValue },
                success: function (response) {
                    $(".productTable").html(response);
                },
            });
        });
    });
}

function change_cat_list() {
    var main_categories = document.getElementById("main_categories");
    var main_category_value = main_categories.options[main_categories.selectedIndex].value;
    $.ajax({
        url: "ajax/product_sub_cat_option.php",
        type: "POST",
        data: "ajax_cat_id=" + main_category_value,
        beforeSend: function () {
            $(".sub_cat_option").html("<span>Working... </span>");
        },
        success: function (data) {
            $(".sub_cat_option").html(data);
        },
    });
}

function crop_image_for_product() {
    const cropButton = document.getElementById("product_cropButton");
    cropButton.addEventListener("click", function () {
        const canvas = cropper.getCroppedCanvas();

        const croppedDataUrl = canvas.toDataURL("image/jpeg");

        const croppedImageInput = document.getElementById("product_croppedImage");
        croppedImageInput.value = croppedDataUrl;
    });

    const inputImage = document.getElementById("product_inputImage");
    const image = document.getElementById("product_image");
    let cropper;

    inputImage.addEventListener("change", function (event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            const imgDataUrl = event.target.result;
            image.src = imgDataUrl;

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 3,
                dragMode: "crop",
                guides: true,
                autoCrop: true,
            });
        };

        reader.readAsDataURL(file);
    });
}

function user_details() {
    $(document).ready(function () {
        $(".user_details_btn").click(function () {
            var user_id = $(this).data("id");

            $.ajax({
                url: "ajax/user_details.php",
                method: "POST",
                data: { user_id: user_id },
                beforeSend: function () {
                    $(".user_details").html("<h3 class='h-100 d-flex align-items-center justify-content-center text-white mb-5'>loading . . .</h3>");
                },
                success: function (response) {
                    $(".user_details").html(response);
                },
                error: function (xhr, status, error) {
                    console.error(error);
                },
            });
        });
    });
}

function user_search() {
    $(document).ready(function () {
        $("#user_search_input").on("keyup", function () {
            var query = $(this).val();

            $.ajax({
                url: "ajax/user_search.php",
                method: "POST",
                data: { user_search: query },
                success: function (response) {
                    $(".user_table").html(response);
                },
            });
        });
    });
}
