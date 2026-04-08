<?php include('../dashboard/header.php'); ?>
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Users</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Users List</a></li>
            </ol>
        </div>
    </div>
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="text-center">
                            <button type="button" class="btn btn-lg shadow-lg btn-primary" data-toggle="modal"
                                data-target=".bd-example-modal-lg"><i class="mdi mdi-account-plus"></i> Add User
                            </button>
                            <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-gray-900 fw-600">Add User</h5>
                                            <button type="button" class="close"
                                                data-dismiss="modal"><span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form enctype="multipart/form-data" action="../db/sendtodb.php"
                                                method="POST">
                                                <div class="row mt-3 pt-3">
                                                    <div class="col">
                                                        <label class="text-gray-800 fw-600" for="">Username</label>
                                                        <input type="text" name="uname" class="form-control" required
                                                            placeholder="Username">
                                                    </div>
                                                    <div class="col">
                                                        <!-- <input type="text" class="form-control" placeholder="Last name"> -->
                                                        <label class="text-gray-800 fw-600" for="">Email</label>
                                                        <div class="mb-3">
                                                            <input type="text" class="form-control" name="email" id=""
                                                                placeholder="Email" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col">
                                                        <!-- <input type="text" class="form-control" placeholder="Last name"> -->
                                                        <label class="text-gray-800 fw-600" for="">Password</label>
                                                        <div class="mb-3">
                                                            <input type="text" class="form-control" name="pass" id=""
                                                                placeholder="Password" required>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label class="text-gray-800 fw-600" for="role">Role</label>
                                                        <!-- <input type="number" placeholder="Recovery Number" id="num"
                                                            required name="num" class="form-control"> -->
                                                        <select required class="form-control" name="role" id="role">
                                                            <option value="" selected disabled>-Select-</option>
                                                            <option value="Staff">Staff</option>
                                                            <option value="Admin">Admin</option>
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label class="text-gray-800 fw-600" for=""> Image</label>

                                                        <input type="file" name="image" class="form-control">

                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer text-center ">
                                            <button type="button" class="btn btn-lg btn-danger"
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" name="save"
                                                class="btn btn-lg btn-primary">Submit</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                             table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th class="text-center">Username</th>
                                        <th class="text-center">Email</th>
                                         <th class="text-center">Role</th>
                                        <th class="text-center">Image</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-grey">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        "select * from login order by id asc "
                                    )
                                    ) or
                                        die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>
                                        <tr class="text-gray-900 ">
                                            <td class="text-center"><?php echo $sn ?> </td>
                                            <td class="text-center"> <?php echo $row['Username']; ?> </td>
                                            <td class="text-center"> <?php echo $row['email']; ?> </td>
                                            <td class="text-center"> <?php echo $row['role']; ?> </td>
                                            <td class="text-center" scope="row"><img style="width:70px;height:70px; 
                                             border-radius:50px;object-fit:cover" ; src="../user/uploads/<?php echo $row[
                                                 'image_url'
                                             ]; ?>"></td>
                                            <td class="col-2 text-center">
                                                <div class="text-center  " id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md mt-3 mx-3" href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>
                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow  btn-md  mt-3 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                    <?php include '../user/user_edit_modal.php'; ?>

                                            </td>

                            </div>


                            </tr>
                        <?php } ?>
                        </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- #/ container -->
</div>
<?php include('../dashboard/footer.php'); ?>

<script src="../state/js/lga.min.js"></script>

<script>
    window.setTimeout(function () {
        $("#one").fadeTo(500, 0).slideUp(500, function () {
            $(this).remove();
        });
    }, 6000);
</script>
<?php include('../user/message.php'); ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../user/user.js"></script>