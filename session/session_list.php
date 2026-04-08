<?php include '../dashboard/header.php'; ?>


<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Sessions</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">Sessions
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
                            <?php include '../session/session_add_modal.php' ?>
                        </div>
                        <!-- <div class="alert alert-danger mt-3" id="mars" role="alert">
                            <marquee class="text-lg" behavior="" direction=""> <i
                                    class="fa fa-exclamation-circle fa-beat" aria-hidden="true"></i> Please Don't
                                Activate More One Session To Prevent Problems</marquee>
                        </div> -->
                        <button onclick="clears();" type="button" id="del" class="btn btn-lg mb-1 btn-danger">Clear
                            Sessions<span class="btn-icon-right"><i class="fa fa-trash text-lg"></i></span>
                        </button>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                             bg-gray table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th class="col col-md-5 text-center" scope="col">Session</th>
                                        <th class="col-md-4 text-center" scope="col">Active</th>
                                        <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'select * from session order by session_one asc '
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
                                                'session_one'
                                            ]; ?> / <?php echo $row[
                                                  'session_two'
                                              ]; ?>
                                            </td>
                                            <td class="text-center"> <?php echo $row[
                                                'active'
                                            ]; ?></td>

                                            <td class="text-center" scope="row">
                                                <div class="text-center " id="inline">
                                                    <a class="btn   btn-success shadow text-white   
                                                 btn-md m-2" href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>

                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow btn-md    m-2 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>



                            </div>

                        </div>
                        <?php include '../session/session_edit_modal.php' ?>


                        <!-- edit dialog modal -->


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
<?php include '../session/message.php'; ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../session/session.js"></script>
<?php include("../session/clear_message.php") ?>


</html>