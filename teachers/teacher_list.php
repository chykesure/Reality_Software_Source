<?php include '../dashboard/header.php'; ?>


<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Teachers</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Teachers
                        List</a></li>
            </ol>
        </div>
    </div>







    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
 <div class="scroll-up-btn" title="Scroll Up">
            <i class="fa fa-angle-up" aria-hidden="true"></i>
        </div>


                        <div class="text-center">



                            <button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal"
                                data-target=".bd-example-modal-lg"><i class="mdi mdi-account-plus"></i> Add Teacher
                            </button>
                            <?php include '../teachers/teacher_add_modal.php' ?>

                        </div>

                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                              table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="text-center" scope="col">ID</th>
                                        <th class="text-center" scope="col">Active</th>
                                        <th class="text-center" scope="col">Profile</th>
                                        <th class="text-center" scope="col">Fullname</th>
                                        <th class="text-center" scope="col">Discipline</th>
                                        <th class="text-center" scope="col">Subject Taken</th>
                                        <th class="text-center" scope="col">Class Taken</th>
                                        <th class="text-center" scope="col">Qualification</th>
                                        <th class="text-center" scope="col">Home address</th>
                                        <th class="text-center" scope="col">Phone Number</th>
                                        <th class="text-center" scope="col">Image</th>
                                        <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-grey text-gray-900 text-nm">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        "select * from teachers order by fullname asc "
                                    )
                                    ) or
                                        die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>

                                        <tr class="">
                                            <input type="hidden" value="<?php echo $row[
                                                'id'
                                            ]; ?>" name="sub_id">
                                            <td class="text-center"><?php echo $sn; ?></td>
                                            <td class="text-center"><?=$row['active'] ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'prom'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'fullname'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'discipline'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'sub_taken'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'class_taken'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'qualification'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'home_address'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'tel'
                                            ]; ?></td>

                                            <td class="text-center" scope="row"><img style="width:70px;height:70px; 
                                             border-radius:2px;object-fit:cover" ; src="../teachers/uploads/<?php echo $row[
                                                 'image_url'
                                             ]; ?>"></td>
                                            <td scope="row">
                                                <div class="text-center" id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md mr-2 mt-3" href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>

                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow  btn-md  mt-3 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>


                                            </td>
                            </div>

                        </div>



                        <!------------------------------------ edit dialog modal ---------------------------->
                        <?php include '../teachers/teacher_edit_modal.php' ?>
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
<?php include '../dashboard/footer.php'; ?>
<script src="../state/js/lga.min.js"></script>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../teachers/teacher.js"></script>
<?php include '../teachers/message.php'; ?>