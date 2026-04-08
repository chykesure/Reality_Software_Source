<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];
?>
<?php
if (isset($_POST['check1'])) {

    $ses   = mysqli_real_escape_string($con, $_POST['sess_one']);
    $class = mysqli_real_escape_string($con, $_POST['clas_one']);
    $term  = mysqli_real_escape_string($con, $_POST['term_one']);
    $sub   = mysqli_real_escape_string($con, $_POST['sub_one']);
    $sn    = 0;
    error_reporting(0);
    $result = $con->query("SELECT * FROM `first_term_temp`  where  session='$ses' and Term='$term' and  class LIKE '%$class%' and subject='$sub' order by total  desc") or die(mysqli_error($con));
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
                    <a href="../subject_position/sub_position_print.php" class="btn  shadow-lg m-4 btn-lg back btn-primary"
                        id="back">Back</a>
                    <div class="table-responsive">
                        <div class="text-center">
                            <h1> <?php echo $class . " " . $sub ?> Position List</h1>
                            <a class="btn shadow btn-success text-white btn-lg print" href onclick="window.print()"
                                id="print"> <i class="fa fa-print" aria-hidden="true"></i> Print </a>
                        </div>
                        <table id="sample_d" cellspacing="0" class="table table-bordered  
                              table-striped">
                            <thead class="bg-secondary text-gray-900">
                                <tr>

                                    <th style="width:10%" class="text-center">
                                        S/N
                                    </th>
                                    <th class="text-center ">
                                        Fullname
                                    </th>
                                    <th class="text-center">Gender</th>
                                    <th class="text-center">Class</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Rank</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = $result->num_rows;
                                if ($count < 1) {
                                    } else {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['id'];
                                        if ($id > 0) {
                                            $sn += 1; ?><tr class="text-gray-900">
                                                <td class="text-center first"><?php echo $sn; ?></td>
                                                <td title="<?php echo $row['fullname'] ?>" class=" text-center "><?php echo $row['fullname'] ?></td>
                                                <td class="text-center"><?php echo $row['gender'] ?>
                                                </td>
                                                <td class="text-center "><?php echo $row['class'] ?> </td>
                                                <td class="text-center"> <?php echo $row['total'] ?></td>
                                                <td class="text-center">
                                                    <?php
                                                    if ($sn == 1) {
                                                        echo $sn . "st";
                                                        } else if ($sn == 2) {
                                                        echo $sn . "nd";
                                                        } else if ($sn == 3) {
                                                        echo $sn . "rd";
                                                        } else {
                                                        echo $sn . "th";
                                                        }
                                                    ?>
                                                </td>
                                </div>
                            </div>
                        </div>
                        <?php
                                            }
                                        }
                                    }
    }
?>
    </body>

</html>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script>

    /*    */
    $(function () {
        $("#sample_d").DataTable({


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
    var value = $('.first').text();
    if (value == "") {
        $('#example2').hide();
        document.location = ('../subject_position/sub_position_print.php');
    }
</script>