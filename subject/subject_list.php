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
                            <?php include '../subject/subject_add_modal.php' ?>
                        </div>   <button onclick="clears();" type="button" id="del" class="btn btn-lg mb-1 btn-danger">Clear
                            Subjects <span class="btn-icon-right"><i class="fa fa-trash text-lg"></i></span>
                        </button>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                             table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th scope="col" class="text-center col-1">ID</th>
                                        <th class=" text-center" scope="col">Subject</th>
                                        <th class=" text-center" scope="col">Section</th>
                                        <th class="text-center col-2" scope="col">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-grey">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'select * from subject order by sect asc '
                                    )
                                    ) or die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>

                                        <tr class="text-gray-900">
                                            <input type="hidden" value="<?php echo $row[
                                                'id'
                                            ]; ?>" name="sub_id">
                                            <td class="text-center sn"><?php echo $sn; ?></td>
                                            <td class="text-center" scope="row"><?php echo $row[
                                                'subject'
                                            ]; ?></td>
                                             <td class="text-center" scope="row"><?php echo $row[
                                                    'sect'
                                                ]; ?></td>

                                                <td class="" scope="row">
                                                    <div class="text-center  " id="inline">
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
                        <?php include '../subject/subject_edit_modal.php' ?>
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
<?php include('../subject/message.php'); ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../subject/subject.js"></script>
<?php include("../subject/clear_message.php") ?>
</html>