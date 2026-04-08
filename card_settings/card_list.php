<?php include '../dashboard/header.php'; ?><div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Subject</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Subject list</a></li>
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
                            <?php include '../card_settings/card_add_modal.php'; ?>
                        </div>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="col-1 text-center" scope="col">ID</th>
                                        <th class="col-2 text-center" scope="col">Session</th>
                                        <th class="col-2 text-center" scope="col">Term</th>
                                        <th class="col-2 text-center" scope="col">When School Opens</th>
                                        <th class="col-2 text-center" scope="col">Next Term Resumption Date</th>
                                        <th class="col-2 text-center" scope="col">Number of school open</th>
                                        <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-grey text-gray-900 text-nm">

                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'SELECT * FROM resumption ORDER BY session ASC '
                                    )
                                    ) or die(mysqli_error($con));
                                    while (
                                        $row = mysqli_fetch_array($query)
                                    ) {

                                        $open   = $row['open_term'];
                                        $opened = date("d-m-Y ", strtotime($open));
                                        $next   = $row['next_term'];
                                        $next2  = date("d-m-Y ", strtotime($next));
                                        $sn += 1;
                                        ?>
                                        <tr class="text-gray-900">
                                            <td class="text-center"><?php echo $sn; ?></td>
                                            <td class="text-center"><?php echo $row['session']; ?></td>
                                            <td class="text-center"><?php echo $row['term']; ?></td>
                                            <td class="text-center"><?php echo $opened ?></td>
                                            <td class="text-center"><?php echo $next2 ?></td>
                                            <td class="text-center"><?php echo $row['no_school_open']; ?></td>
                                            <td scope="row" class="text-center">
                                                <div class="" id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md m-2 " href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>
                                                    <button type="button"
                                                        class="btn shadow      
                                                                                         btn-danger del_btn shadow  btn-md  m-2 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>
                            </div>
                        </div>
                        <!-- edit dialog modal -->
                        <?php include '../card_settings/card_edit_modal.php'; ?>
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


<?php include '../dashboard/footer.php'; ?>
<?php include('../card_settings/message.php'); ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../card_settings/card.js"></script>
<?php include('../card_settings/del_message.php') ?>

</html>