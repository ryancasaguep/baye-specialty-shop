<?php
    require_once('../adminclass.php');
    $users = $store->user_search($_POST['user_search']);
?>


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

<script src="script.js"></script>
<script>
    user_details();
</script>