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
                <a href="../students/student_list.php" class="btn  shadow-lg m-4 btn-lg back btn-primary"
                    id="back">Back</a>
                <div class="table-responsive">
                    <div class="text-center">
                        <h1>Students List</h1>
                        <a class="btn shadow btn-success text-white btn-lg print" href onclick="window.print()"
                            id="print"> <i class="fa fa-print" aria-hidden="true"></i> Print </a>
                    </div>
                    <table id="sample_d" class="table table-bordered table-striped">
    <thead class="bg-dark">
        <tr>
            <th class="text-center">#</th>
            <th class="" scope="col">Fullname</th>
            <th class="" style="" scope="col">Class</th>
            <th class="" style="" scope="col">C.A</th>
            <th class="" style="" scope="col">EXAM</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($con, "SELECT * FROM students ORDER BY class_ref desc") or die(mysqli_error($con));
        while ($row = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['class_ref']; ?></td>
                <td class="clas"></td>
                <td class="clas"></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

                    </div>
                </div>
            </div>


    </body>

</html>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function () {
    $("#sample_d").DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0 // Target the first column for row numbering
        }],
        "order": [
            [1, 'asc'] // Sort by the second column (Fullname) by default
        ],
    });

    // Perform row numbering
    $('#sample_d').DataTable().on('order.dt search.dt', function () {
        $('#sample_d').DataTable().column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();
});

</script>