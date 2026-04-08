<?php include '../dashboard/header.php'; ?>
<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Subject</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Subject
                        list</a></li>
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
                            <?php include '../class/class_add_modal.php' ?>
                        </div>
                        <button onclick="clears();" type="button" id="del" class="btn btn-lg mb-1 btn-danger">Clear
                            Class<span class="btn-icon-right"><i class="fa fa-trash text-lg"></i></span>
                        </button>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                              table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="col-1 text-center" scope="col">ID</th>
                                        <th class="col-8 col-md-8 text-center" scope="col">Class</th>
                                        <th class="text-center " scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-grey text-gray-900 text-nm">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'select * from class order by title asc '
                                    )
                                    ) or die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>
                                        <tr class=" text-gray-900">
                                            <input type="hidden" value="<?php echo $row[
                                                'id'
                                            ]; ?>" name="sub_id">
                                            <td class="text-center sn"><?php echo $sn; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'title'
                                            ]; ?></td>
                                            <td scope="row" class="text-center">
                                                <div class="" id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md m-2 " href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>
                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow  btn-md  m-2 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>
                            </div>
                        </div>
                        <!-- edit dialog modal -->
                        <?php include '../class/class_edit_modal.php' ?>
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
<?php include('../class/message.php'); ?>
<?php
include("../class/clear_message.php"); ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../class/class.js"></script>

</html>