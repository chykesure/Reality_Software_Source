<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            @media print {
                #back {
                    display: none;
                }

                #print {
                    display: none;
                }

                #sample_d thead,
                #example thead {
                    border: 0;
                    background: #525f65;
                    color: white;
                }

                #sample_d_length select,
                #example_length select {
                    display: none;
                }

                #sample_d_paginate {
                    display: none;
                }

                #sample_d_info {
                    display: none;
                }

                #sample_d_length {
                    display: none;
                }

                #sample_d_filter {
                    display: none
                }

                #sample_d_paginate #sample_d_next:hover,
                #example_paginate #example_next:hover {
                    display: none;
                }

                .paginate_button:hover {
                    display: none;
                }

                .clas {
                    visibility: hidden;
                }

            }
        </style>
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <div class="container">
            <div class="col-12">
                <a href="../teachers/teacher_list.php" class="btn  shadow-lg m-4 btn-lg back btn-primary"
                    id="back">Back</a>
                <div class="table-responsive">
                    <div class="text-center">
                        <h1>Teachers List</h1>
                        <a class="btn shadow btn-success text-white btn-lg print" href onclick="window.print()"
                            id="print"> <i class="fa fa-print" aria-hidden="true"></i> Print </a>
                    </div>
                    <table id="sample_d" cellspacing="0" class="table table-bordered 
                              table-striped">
                        <thead class="bg-dark">
                            <tr>
                                <th id="one" class="  text-center">ID</th>
                                <th class="" scope="col">Fullname</th>


                            </tr>
                        </thead>

                        <tbody>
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

                                <tr>
                                    <input type="hidden" value="<?php echo $row[
                                        'id'
                                    ]; ?>" name="sub_id">
                                    <td class="text-center"><?php echo $sn; ?></td>
                                    <td scope="row"><?php echo $row[
                                        'fullname'
                                    ]; ?></td>

                    </div>
                </div>
            </div>
        <?php } ?>

    </body>

</html>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script>

    /*    */
    $(function () {
        $("#sample_d").DataTable({
 pageLength: 100,

        });
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": false,
            "info": true,
            "autoWidth": false,
        });
    });

</script>