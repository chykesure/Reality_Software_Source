<?php include '../dashboard/header.php'; ?>
<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Login History</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">Login History
                        List</a></li>
            </ol>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" id="find">
                        <button onclick="clears();" type="button" id="del" class="btn btn-lg mb-1 btn-danger">Clear
                            History<span class="btn-icon-right"><i class="fa fa-trash text-lg"></i></span>
                        </button>
                        <div class="table-responsive">

                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                               table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="text-center" scope="col">ID</th>
                                        <th class="text-center" scope="col">Username</th>
                                        <th class="text-center" scope="col">Login Date-time</th>
                                        <th class="text-center" scope="col">Logout Date-time</th>
                                        <th class="text-center" scope="col">Image</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-grey text-gray-800 text-nm">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'select * from login_history order by  `id` DESC '
                                    )
                                    ) or die(mysqli_error($con));
                                    while (
                                        $rows = mysqli_fetch_array($query)
                                    ) {
                                        $sn += 1;
                                        $newDate1  = $rows['login_time'];
                                        $newDated1 = date("d-m-Y h:i", strtotime($newDate1));
                                        $newDate2  = $rows['logout_time'];

                                        ?>
                                        <tr>

                                            <td class="text-center" scope="row"><?php echo $sn; ?></td>
                                            <td class="text-center" scope="row"><?php echo $rows[
                                                'user_name'
                                            ]; ?></td>
                                            <td class="text-center" scope="row"><?php

                                            if ($newDate1 == "0000-00-00 00:00:00") {
                                                echo $newDate1;
                                                } else {
                                                $newDated1 = date("d-m-Y h:i", strtotime($newDate1));
                                                echo $newDated1;
                                                }
                                            ?></td>
                                            <td class="text-center" scope="row"><?php
                                            if ($newDate2 == "0000-00-00 00:00:00") {
                                                echo $newDate2;
                                                } else {
                                                $newDated2 = date("d-m-Y h:i", strtotime($newDate2));
                                                echo $newDated2;
                                                }

                                            ?></td>

                                            <td class="text-center" scope="row"><img style="width:70px;height:70px; 
                                             border-radius:2px;object-fit:cover" ; src="../user/uploads/<?php echo $rows[
                                                 'image_url'
                                             ]; ?>"></td>

                            </div>

                        </div>



                        <!------------------------------------ edit dialog modal ---------------------------->

                    </div>
                    </tr>
                    <?php
                                        }
                                    ?>
                </tbody>

                </table>

            </div>
        </div>
        </form>


    </div>
</div>
</div>
</div>

<!-- #/ container -->
</div>
<?php include '../dashboard/footer.php'; ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<?php
include("../dashboard/login_message.php"); ?>
<script>
    function clears() {
        swal({
            title: 'Do you want to clear the History ?',
            text: "",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: "../dashboard/clear_log.php",
                    data: {
                        'checking_del': true,
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });


            }
        })
    };




    /*    */
    $(function () {
        $("#sample_d").DataTable({});
        $("#example2").DataTable({
            paging: true,
            lengthChange: false,
            searching: false,
            ordering: false,
            info: true,
            autoWidth: false,
        });
    });


</script>

</html>