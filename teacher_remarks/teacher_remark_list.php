<?php include '../dashboard/header.php'; ?>


<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Teacher Remarks</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Teacher remark lists</a></li>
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
                            <?php include 'teacher_remark_add_modal.php' ?>
                        </div>

                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                             table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th class="col-xl-9 col-md-8 text-center" scope="col">Remark</th>
                <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="text-gray-900 bg-grey" >
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'SELECT * FROM `teacher_remark` ORDER BY  remark ASC '
                                    )
                                    ) or die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>

                                        <tr>
                                            <input type="hidden" value="<?php echo $row[
                                                'id'
                                            ]; ?>" name="sub_id">
                                            <td><?php echo $sn; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'remark'
                                            ]; ?></td>

                                            <td class="text-center" scope="row">
                                                <div class="text-center " id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md m-2" href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>
                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow  btn-md  m-2 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>



                            </div>

                        </div>



                        <!-- edit dialog modal -->

                        <?php include 'teacher_remark_edit_modal.php' ?>


                    </div>
                    </tr>
                    <?php
                                        }
                                    ?>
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
<?php include '../teacher_remarks/message.php'; ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../teacher_remarks/teacher_remark.js"></script>

</html>