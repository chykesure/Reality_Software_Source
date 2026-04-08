<?php
include "../db/dbcon.php";
if (isset($_POST['checking'])) {
    $ses   = mysqli_real_escape_string($con, $_POST['ses1']);
    $class = mysqli_real_escape_string($con, $_POST['clas1']);
    $term  = mysqli_real_escape_string($con, $_POST['term1']);
    // Retrieve subjects
    $subjectQuery  = "SELECT DISTINCT subject FROM first_term_temp WHERE session = '$ses' AND class LIKE '%$class%' AND Term='$term' ORDER BY subject ASC";
    $subjectResult = mysqli_query($con, $subjectQuery);
    $count         = $subjectResult->num_rows;
    if ($class == "JSS1" || $class == "JSS2" || $class == "JSS3") {
        $check = "Junior";
        } else {
        $check = "Senior";
        }
    $no_subjects = mysqli_num_rows($subjectResult);
    if ($check == "Junior") {
        $grades = array("A", "B", "C", "P", "F");
        } else {
        $grades = array("A1", "B2", "B3", "C4", "C5", "C6", "D7", "E8", "F9");
        }

    ?>

    <style>
        .image {
            width: 200px;
            float: right;
            object-fit: cover;
            height: 200px;
        }

        .tfoot-row {
            border-top: 2px solid black;
            border-bottom: 2px solid black;
        }

        .image2 {
            width: 200px;
            float: left;
            object-fit: cover;
        }

        .grading {
            line-height: 23px;
        }

        tr .td_first {
            border-left: 5px solid #fff;
            border-right: 3px solid black;
            border-top: 5px solid #fff;
            border-bottom: 5px #fff solid;
        }

        @media print {
            .printbtn {
                display: none;
            }

            .table1 {
                border: none;
            }

            .center_color {
                background-color: white;
            }

            .change_color {
                color: black;
            }

            #card_show {

                box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0) !important;

            }

            .head {
                background: red;
                color: black;
            }

            /* .class_average { width: 12%; } */
        }
    </style>

    <body>
        <a class="btn btn-info text-white btn-lg shadow-lg m-3 text-lg printbtn" onclick="window.print()">
            <i class="fa fa-print" aria-hidden="true"></i> Print
        </a>
        <div class="container-fluid ">
            <!-- Your existing HTML content here -->
            <h2 class="text-center mb-4"><?php echo $class . " Result Broadsheet" ?></h2>
            <table class="table table-bordered table-hover" id="sample_d" width="100%" cellspacing="0">
                <thead class="bg-primary  " style="font-size:18px;">
                    <tr class=" change_color">
                        <th class='text-center change_color' colspan="2">Subjects</th>
                        <?php
                        // Loop through the grades and create table headers
                        foreach ($grades as $grade) {
                            echo "<th class='text-center change_color' >$grade</th>";
                            }
                        ?>
                    </tr>
                </thead>
                <tfoot>
        <tr class="text-grey-900 fw-500 tfoot-row" style="color:black; font-size:18px;">
            <th colspan="2" class="text-center change_color"></th>
            <?php
                            // Initialize an array to store the total counts for each grade
                            $totalCounts = array_fill_keys($grades, 0);

                            // Loop through each grade and accumulate counts for each subject
                            foreach ($grades as $grade) {
                                foreach ($subjectResult as $subjectRow) {
                                    $subjectName      = $subjectRow["subject"];
                                    $gradeCountQuery  = "SELECT COUNT(*) AS grade_count FROM first_term_temp WHERE session = '$ses' AND class LIKE '%$class%' AND term='$term' AND subject='$subjectName' AND grade='$grade'";
                                    $gradeCountResult = mysqli_query($con, $gradeCountQuery);
                                    $gradeCountRow    = mysqli_fetch_assoc($gradeCountResult);
                                    $gradeCount       = $gradeCountRow['grade_count'];

                                    // Accumulate the count for the grade
                                    $totalCounts[$grade] += $gradeCount;
                                    }

                                $totalCountForGrade = $totalCounts[$grade];
                                $totalCountDisplay  = $totalCountForGrade > 0 ? $totalCountForGrade : "-";
                                echo "<th class='text-center change_color'>$totalCountDisplay</th>";
                                }
                            ?>
                        </tr>
                    </tfoot>
                <?php

                if ($count > 0) {
                    ?>
                    <tbody class="text-grey-900 fw-500 bg-grey" style="color:black;font-size:18px;">
                        <?php
                        // Fetch subjects from the database
                        $subjectQuery = mysqli_query($con, "SELECT subject FROM subject where sect='$check'");
                        while ($subjectRow = mysqli_fetch_array($subjectQuery)) {
                            echo "<tr>";
                            $subjectName = $subjectRow["subject"];
                            echo "<td colspan='2' class='text-center center_color' style='text-align:center;'>$subjectName</td>";

                            // Calculate and display the total count for each grade within the subject
                            foreach ($grades as $grade) {
                                $gradeCountQuery  = "SELECT COUNT(*) AS grade_count FROM first_term_temp WHERE session = '$ses' AND class LIKE '%$class%' AND term='$term' AND subject='$subjectName' AND grade='$grade'";
                                $gradeCountResult = mysqli_query($con, $gradeCountQuery);
                                $gradeCountRow    = mysqli_fetch_assoc($gradeCountResult);
                                $gradeCount       = $gradeCountRow['grade_count'];

                                        // Replace 0 with dashes
                                        $gradeCountDisplay = $gradeCount > 0 ? $gradeCount : '-';
                                        echo "<td class='text-center grade' style='text-align:center;'>$gradeCountDisplay</td>";
                                        }

                            echo "</tr>";
                            }
                    }
                ?>
                </tbody>

            </table>




            <!-- Your existing HTML content here -->
        </div>
        <?php
    } else {
    echo '';
    }

?>
</body>

<script>
    var name = $('.grade').length;

    if (name < 1) {
        $('#card_show').addClass('d-none');
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: "smooth"
        })
        swal({
            title: "Please Information Doesn't Exist ",
            text: "",
            icon: "error",
            button: "Ok",
        });

    }
</script>

</html>