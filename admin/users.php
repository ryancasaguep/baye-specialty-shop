<?php

    require_once('adminclass.php');
    $users = $store->display_users();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/bayeheart.png">
    <title>Admin</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>
<body id="users" class="p-3 d-flex gap-3" style="background-color: #18191b;">
    <nav class="d-flex flex-column align-items-center">
        <img src="img/bayelogo.png" width="60%">
        <ul>
            <a href="index.php"><li data-active="dashboard"> <img src="img/dashboard.png"> <span>Dashboard</span> </li></a>
            <a href="orders.php"><li data-active="orders"> <img src="img/orders.png"> <span>Orders</span></li></a>
            <a href="categories.php"><li data-active="categories"> <img src="img/categories.png"> <span>Categories</span> </li></a>
            <a href="products.php"><li data-active="products"> <img src="img/products.png"> <span>Products</span> </li></a>
            <a href="users.php"><li data-active="users"> <img src="img/users.png"> <span>Users</span> </li></a>
            <div class="dropdown d-none">
                <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="img/menu.png" style="width: 25px"></button>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item text-center" href="logout.php"><button class="btn border border-danger rounded text-danger px-4">Logout</button></a></li>
                </ul>
            </div>
        </ul>
        <a href="logout.php" id="logout" class="mt-auto"><button class="btn btn-outline-danger px-4">Logout</button></a>

    </nav>

    <div class="contents">
    <h3 class="text-white">USERS</h3>

        <div class="users">
            <div class="search d-flex align-items-center input-group text-white mb-2" style="border-bottom: 1px solid ">
                <img src="img/search.png" width="20px" class="mx-2" style="filter: invert(1)">
                <input type="text" id="user_search_input" class=" form-control bg-dark text-white" placeholder="search" aria-label="Search" aria-describedby="search-addon" name="search" />
            </div>

            <div class="user_table">
            <table class="table table table-dark text-center align-middle m-0">

                <tr></tr>
                <tr><th class="bg-danger rounded" colspan="5">USERS</th></tr>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>contact #</th> 
                    <th></th>
                </tr>
                
                <?php if($users != NULL){ ?>
                    <?php foreach($users as $user){ ?>
                    <tr>
                        <td><?php echo $user->userId;?></td>
                        <td><?php echo $user->firstName . " " . $user->surName;?></td>
                        <td><?php echo $user->userEmail;?></td>
                        <td><?php echo $user->contact;?></td>

                        <td> <button type="button" class="user_details_btn btn btn-warning" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="<?php echo $user->userId;?>">details</button></td>

                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content bg-dark text-white">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">USER DETAILS</h1>
                                    </div>
                                    <div class="modal-body">
                                        <div class="user_details">failed to get user</div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </tr>
                    <?php }?>
                <?php }else{?>
                    <tr><td colspan="5">no user</td></tr>
                <?php } ?>
            </table>
            </div>
        </div>
        

        
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="script.js"></script>
    <script>
        highlight_link();
        user_search();
        user_details();
    </script>
</body>
</html>