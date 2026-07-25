<?php
    require_once('../adminclass.php');
    if(isset($_POST['user_id'])){
        $user = $store->display_single_user($_POST['user_id']);
    }else{
        header("Location ../users.php");
    }
?>

<div class="">
    <div class="row lh-lg"><h5 class="col-5"> Firstname: </h5><h5 class="col-1 text-warning"><?php echo $user->firstName ?></h5></div>
    <div class="row lh-lg"><h5 class="col-5"> Lastname: </h5><h5 class="col-1 text-warning"><?php echo $user->surName ?></h5></div>
    <div class="row lh-lg"><h5 class="col-5"> Email: </h5><h5 class="col-1 text-warning"><?php echo $user->userEmail ?></h5></div>
    <div class="row lh-lg"><h5 class="col-5"> Contact number: </h5><?php if($user->contact != NULL){ ?><h5 class="col-1 text-warning"><?php echo $user->contact ?></h5> <?php }else{?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?></div>
<br>
    <div class="row lh-lg"><h5 class="col-5">Address:</h5>  <?php if($user->userAddress != NULL){ ?> <h5 class="col-5 text-warning"> <?php echo $user->userAddress; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?> </h5> </div>
    <div class="row lh-lg"><h5 class="col-5">City:</h5> <?php if($user->city != NULL){ ?> <h5 class="col-5 text-warning"> <?php echo $user->city; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?>  </div>
    <div class="row lh-lg"><h5 class="col-5">Zipcode:</h5> <?php if($user->zipcode != NULL){?> <h5 class="col-5 text-warning"> <?php  echo $user->zipcode; ?></h5> <?php }else{ ?> <h5 class="col-5 text-danger"><?php echo "not specified";} ?> </h5> </div>

</div>