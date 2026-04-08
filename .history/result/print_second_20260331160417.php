<style>
    .image {
        width: 200px;
        float: right;
        object-fit: cover;
        height: 200px;

    }

    .image2 {
        width: 200px;
        float: left;
        object-fit: cover;
    }

    .grading {
        line-height: 23px;

    }

    @media print {
        .printbtn {
            display: none;
        }

        .table1 {
            border: none;
        }

        .top {
            margin-top: 200px;
        }

        .center_color {
            background-color: white;
        }

        .change_color {
            color: black;
        }

        .table-bordered-0 th,
        .table-bordered-0 td {
            border: none !important;
        }

        .table-bordered-1 th,
        .table-bordered-1 td {
            border: 1px solid #888181;
        }

        .bottom {

            border-bottom: dotted #444444 px;
        }
    }
</style>

<body>
    <br><br><br><br><br><br><br><br>
    <?php
    include "../db/dbcon.php";
    if (isset($_POST['checking'])) {
        $ses   = mysqli_real_escape_string($con, $_POST['sess']);
        $class = mysqli_real_escape_string($con, $_POST['clas']);
        $term  = mysqli_real_escape_string($con, $_POST['term']);
        $name  = mysqli_real_escape_string($con, $_POST['append']);
        error_reporting(0);
        $query = mysqli_query($con, "select * from `students` where fullname = '$name' order by students.id asc ") or die(mysqli_error($con));
        $result = mysqli_query($con, "select * from second_term_temp  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term'  order by subject  asc") or die(mysqli_error($con));
        $row = mysqli_fetch_array($query);
    ?>
        <?php
        $total_score = mysqli_query($con, "select * from second_record  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term'  order by id  asc") or die(mysqli_error($con));
        $score = mysqli_fetch_array($total_score);
        ?>
        <a class="btn btn-info text-white   btn-lg shadow-lg m-3  text-lg   printbtn" onclick="window.print()"> <i
                class="fa fa-print" aria-hidden="true"></i> Print</a>
        <div class="container-fluid">
            <div class="table-responsive top">
                <img class="image m-1 mr-3" src="../students/uploads/<?php echo $row['image_url']; ?> ">
            </div>
            <div class="table-responsive d-flex">


                <div class="container-fluid mb-4">


                    <table id="sample_d" style="width:100%;clear:both; border: none;" class="table table-bordered-1">
                        <tbody style="border:none;" class="table1">
                            <td style="vertical-align: middle; border: none;">
                                <?php
                                $tof = 40;
                                $subject_passed = mysqli_query($con, "select * from second_term_temp where session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term' and cumm > '$tof' order by id desc") or die(mysqli_error($con));
                                $output_passed = mysqli_num_rows($subject_passed);
                                ?>
                            <td style="border: none;">
                                <div style="display: flex;">
                                    <div style="margin-right: 20px;">
                                        <center class="mb-1"
                                            style="text-align: center; color:#000; text-transform: Uppercase; font-size: 20px; font-weight: 800;">
                                            <?php echo $term ?> Report Sheet For The <?php echo $ses ?> Academic Session</center>
                                    </div>
                                </div>
                                <div style="display: flex;">
                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">FULLNAME:</b>
                                        <?php echo $score['fullname']; ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">ADMISSION NO:</b>
                                        <?php echo $row['reg_no']; ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">CLASS:</b>
                                        <?php
                                        $stud_class = $score['class'];
                                        echo $stud_class;
                                        /* if (strpos($stud_class, 'JSS1') !== false) {
                                                echo "Basic7";
                                            } elseif (strpos($stud_class, 'JSS2') !== false) {
                                                echo "Basic8";
                                            } elseif (strpos($stud_class, 'JSS3') !== false) {
                                                echo "Basic9";
                                            } else {
                                                echo $stud_class;
                                            } */
                                        ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">CLASS REF:</b>
                                        <?php
                                        $query = "SELECT * FROM students WHERE fullname='$name' AND class='$stud_class'";
                                        $ref = mysqli_query($con, $query) or die(mysqli_error($con));

                                        if ($output = mysqli_fetch_assoc($ref)) {
                                            $class_ref = $output['class_ref'];
                                            echo $class_ref;
                                        } else {
                                            echo "Class ref not found";
                                        }
                                        ?>
                                    </div>
                                </div>


                                <div style="display: flex;">
                                    <div>
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">GENDER:</b>
                                        <?php echo $row['gender']; ?>
                                    </div>
                                    <!-- <div style="margin-right: 20px;">
                                            <?php $department = $row['department'];
                                            if ($department == "") {
                                            } else {
                                                echo "
                                                    <th style='color:black;' class='text-lg' >DEPARTMENT</th>
                                                    <th class='text-lg' id='depart'> <b  
                                                    style=' text-transform: uppercase; color: black'> <span class='add_department'>" . " $department </span></b></th>";
                                            }
                                            ?>
                                        </div> -->
                                    <div style="margin-right: 20px;">
                                        <?php
                                        $tof = 40; // Threshold of failure

                                        $subject_failed_query = "
                                            SELECT COUNT(*) as failed_count
                                            FROM second_term_temp
                                            WHERE session='$ses'
                                            AND class LIKE '%$class%'
                                            AND fullname='$name'
                                            AND Term='$term'
                                            AND total < '$tof'
                                            AND total > 0  -- Ensures total = 0 is not considered as failed
                                            ORDER BY id ASC
                                        ";

                                        // Execute the query
                                        $subject_failed_result = mysqli_query($con, $subject_failed_query) or die(mysqli_error($con));

                                        // Fetch the result
                                        $subject_failed_row = mysqli_fetch_assoc($subject_failed_result);

                                        // Get the number of failed subjects
                                        $output_failed = $subject_failed_row['failed_count'];

                                        // Output the number of failed subjects
                                        //echo "Number of failed subjects: " . $output_failed;



                                        $query = "SELECT COUNT(*) as count FROM second_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND total > 0";

                                        if ($res = mysqli_query($con, $query)) {
                                            $row = mysqli_fetch_assoc($res); // Fetch the result row
                                            $count = $row['count']; // Retrieve the count from the row

                                            //echo "Number of records: " . $count;
                                        } else {
                                            //echo "Query failed: " . mysqli_error($con);
                                        }

                                        ?>
                                        <b id="" style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Number Of Subjects Taken:</b><?php echo ($count); ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">
                                            Number Of Subjects Passed:
                                        </b>
                                        <?php
                                        $passed = 0;
                                        $failed = 0;
                                        $taken  = 0;   // We'll count properly here

                                        $query = "
    SELECT 
        subject, 
        MAX(first_term_total)  AS first_term_total,
        MAX(second_term_total) AS second_term_total
    FROM (
        -- First Term
        SELECT 
            ft.subject, 
            COALESCE(ft.total, 0) AS first_term_total, 
            NULL AS second_term_total
        FROM first_term_temp ft
        WHERE ft.session = '$ses' 
          AND ft.class LIKE '%$class%' 
          AND ft.fullname = '$name' 
          AND ft.Term = 'First Term'

        UNION ALL

        -- Second Term
        SELECT 
            st.subject, 
            NULL AS first_term_total, 
            COALESCE(st.total, 0) AS second_term_total
        FROM second_term_temp st
        WHERE st.session = '$ses' 
          AND st.class LIKE '%$class%' 
          AND st.fullname = '$name' 
          AND st.Term = 'Second Term'
    ) AS merged_data
    GROUP BY subject
    HAVING MAX(first_term_total) IS NOT NULL 
        OR MAX(second_term_total) IS NOT NULL
";

                                        $result_row = mysqli_query($con, $query) or die(mysqli_error($con));

                                        while ($row = mysqli_fetch_assoc($result_row)) {

                                            $ft = is_numeric($row['first_term_total'])  ? (int)$row['first_term_total']  : null;
                                            $st = is_numeric($row['second_term_total']) ? (int)$row['second_term_total'] : null;

                                            // Skip completely empty subjects
                                            if ($ft === null && $st === null) continue;

                                            $taken++;

                                            // Calculate average using only available terms
                                            $sum   = 0;
                                            $count = 0;

                                            if ($ft !== null) {
                                                $sum += $ft;
                                                $count++;
                                            }
                                            if ($st !== null) {
                                                $sum += $st;
                                                $count++;
                                            }

                                            $average = $count > 0 ? ($sum / $count) : 0;

                                            if ($average >= 40) {
                                                $passed++;
                                            } else {
                                                $failed++;
                                            }
                                        }

                                        // Now display
                                        echo "Number Of Subjects Taken: <b>" . $taken . "</b><br>";
                                        echo "Number Of Subjects Passed: <b style='color:green;'>" . $passed . "</b><br>";
                                        echo "Number Of Subject(s) Failed: <b style='color:red;'>" . $failed . "</b>";
                                        ?>

                                        <div style="margin-right: 20px;">
                                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">
                                                Number Of Subject(s) Failed:
                                            </b>
                                            <?php
                                            echo "<b style='color:red;'>$failed</b>";
                                            ?>
                                        </div>


                                    </div>


                                    <div style="display: flex;">
                                        <?php
                                        if (strpos($stud_class, 'JSS1') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Max score Obtainable:</b><span id="max_score"></span>
                                            </div>';
                                        } elseif (strpos($stud_class, 'JSS2') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Max score Obtainable:</b><span id="max_score"></span>
                                            </div>';
                                        } elseif (strpos($stud_class, 'JSS3') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Max score Obtainable:</b><span id="max_score"></span>
                                            </div>';
                                        } else {
                                            echo "";
                                        }

                                        ?>


                                        <?php
                                        if (strpos($stud_class, 'JSS1') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Total Score Obtainable:</b>';
                                            if ($score == "") {
                                                echo "SCORE NOT FOUND";
                                            } else {
                                                echo $score['score'];
                                            }
                                            echo '</div>';
                                        } elseif (strpos($stud_class, 'JSS2') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Total Score Obtainable:</b>';
                                            if ($score == "") {
                                                echo "SCORE NOT FOUND";
                                            } else {
                                                echo $score['score'];
                                            }
                                            echo '</div>';
                                        } elseif (strpos($stud_class, 'JSS3') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Total Score Obtainable:</b>';
                                            if ($score == "") {
                                                echo "SCORE NOT FOUND";
                                            } else {
                                                echo $score['score'];
                                            }
                                            echo '</div>';
                                        } else {
                                            echo "";
                                        }

                                        ?>

                                        <?php
                                        if (strpos($stud_class, 'JSS1') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Mean Average:</b>';
                                            if ($score == "") {
                                                echo "AVERAGE NOT FOUND";
                                            } else {
                                                echo $score['average'];
                                            }
                                            echo '</div>';
                                        } elseif (strpos($stud_class, 'JSS2') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Mean Average:</b>';
                                            if ($score == "") {
                                                echo "AVERAGE NOT FOUND";
                                            } else {
                                                echo $score['average'];
                                            }
                                            echo '</div>';
                                        } elseif (strpos($stud_class, 'JSS3') !== false) {
                                            echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Mean Average:</b>';
                                            if ($score == "") {
                                                echo "AVERAGE NOT FOUND";
                                            } else {
                                                echo $score['average'];
                                            }
                                            echo '</div>';
                                        } else {
                                            echo "";
                                        }

                                        ?>



                                        <?php if (strpos($stud_class, 'JSS') !== false): ?>

                                            <?php
                                            // ================== ORDINAL FUNCTION (Define once) ==================
                                            function addOrdinalIndicator($num)
                                            {
                                                if (!in_array(($num % 100), [11, 12, 13])) {
                                                    switch ($num % 10) {
                                                        case 1:
                                                            return $num . "st";
                                                        case 2:
                                                            return $num . "nd";
                                                        case 3:
                                                            return $num . "rd";
                                                    }
                                                }
                                                return $num . "th";
                                            }

                                            // ================== CLASS POSITION (Second Term) ==================
                                            $classPos = null;

                                            $sql_class = "
        SELECT fullname 
        FROM second_record 
        WHERE class_ref = '$class_ref'
          AND class = '$stud_class'
          AND session = '$ses'
          AND term = '$term'
        ORDER BY score DESC, id ASC
    ";

                                            $res_class = mysqli_query($con, $sql_class);

                                            $pos = 1;
                                            while ($r = mysqli_fetch_assoc($res_class)) {
                                                if (trim($r['fullname']) === trim($name)) {
                                                    $classPos = $pos;
                                                    break;
                                                }
                                                $pos++;
                                            }
                                            ?>

                                            <div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">
                                                    Class Position:
                                                </b>
                                                <?= $classPos ? addOrdinalIndicator($classPos) : 'N/A'; ?>
                                            </div>


                                            <?php
                                            // ================== OVERALL POSITION (Second Term) ==================
                                            $overallPos = null;

                                            $sql_overall = "
        SELECT fullname 
        FROM second_record 
        WHERE class = '$stud_class'
          AND session = '$ses'
          AND term = '$term'
        ORDER BY score DESC, id ASC
    ";

                                            $res_overall = mysqli_query($con, $sql_overall);

                                            $pos = 1;
                                            while ($r = mysqli_fetch_assoc($res_overall)) {
                                                if (trim($r['fullname']) === trim($name)) {
                                                    $overallPos = $pos;
                                                    break;
                                                }
                                                $pos++;
                                            }
                                            ?>

                                            <div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">
                                                    Overall Position:
                                                </b>
                                                <?= $overallPos ? addOrdinalIndicator($overallPos) : 'N/A'; ?>
                                            </div>

                                        <?php endif; ?>

                                    </div>





                                    <div style="display: flex;">
                                        <div style="margin-right: 20px;">
                                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Number Of Times Present:</b> <?php echo $score['attendance'] ?>
                                        </div>



                                        <div style="margin-right: 20px;">
                                            <?php
                                            error_reporting(0);
                                            $det = mysqli_query($con, "SELECT * from resumption WHERE TRIM(session)='$ses' and TRIM(term) = '$term'") or die(mysqli_error($con));
                                            $resume = mysqli_fetch_array($det);
                                            $open = $resume['open_term'];
                                            $schl = $resume['no_school_open'];
                                            $openDate = date("d-m-Y ", strtotime($open));
                                            ?>
                                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">NUMBER OF TIMES SCHOOL OPENED:</b> <?php
                                                                                                                                                                echo $schl; ?>
                                        </div>
                                        <div style="margin-right: 20px;">
                                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Date School Opened: </b><?php echo $openDate; ?>
                                        </div>
                                        <div style="margin-right: 20px;">
                                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Next Term Resumption:</b> <?php $newDate1 =
                                                                                                                                                            $resume['next_term'];
                                                                                                                                                        $newDate = date("d-m-Y ", strtotime($newDate1));
                                                                                                                                                        echo $newDate;
                                                                                                                                                        ?>
                                        </div>
                                    </div>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="table-responsive mt-0 mb-0 " style="background-color:brown;  height:30px;">
                <b>
                    <center class="center_color "
                        style="text-align: center; color:white; font-size:15px; font-weight: bold; text-transform: uppercase;">
                        <span class="change_color ">SUBJECT PERFORMANCE (CONGNITIVE DOMAIN)</span>
                    </center>
                </b>
            </div>

            <div class="table-responsive">
                <table id="sample_d" style="width:100%;" cellspacing="0" style=" border: none " class="">
                    <thead style="border:solid 3px black;text-align: center;">
                        <tr style="background: #fff;border:solid 2px black">
                            <th style="border:solid; width:25%; font-weight: 800; text-transform: uppercase; color: black;">
                                Subject</th>
                            <th
                                style="border:solid; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                CA (30)</th>
                            <!-- <th
                                style="border:solid; width:5%;font-weight: bolder; text-transform: uppercase; color: black;">
                                CA2 (15)
                            </th> -->
                            <th
                                style="border:solid; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                EXAM (70)</th>
                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                TOTAL Score</th>
                            <th
                                style="border:solid; width:9%; font-weight: bolder; text-transform: uppercase; color: black;">
                                First Term total</th>
                            <th
                                style="border:solid; width:9%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Cmlvt total</th>


                            <th class="class_average"
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Avg %Score</th>
                            <th
                                style="border:solid; width:4%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Grade</th>

                            <th
                                style="border:solid; width:10%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Class Grade</th>
                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Position</th>

                        </tr>
                    </thead>
                    <tbody style="border:solid 2px solid;">

                        <?php
                        while ($rows = mysqli_fetch_array($result)) {
                        ?>
                            <tr class="count" style="border:solid 2px black; text-align: center;">
                                <th style="border:solid; font-weight: bolder;text-align: left; text-transform: uppercase; color: black;">
                                    <?php $sub = $rows['subject'];
                                    echo $sub; ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php $test_score = $rows['first_ca'];
                                    if ($test_score == 0) {
                                        echo "Abs";
                                    } else {
                                        echo $rows['first_ca'] + $rows['second_ca'];
                                    }

                                    ?>
                                </th>

                                <!-- <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php echo $rows['second_ca']; ?>
                                </th> -->
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php $test_exam = $rows['exam'];
                                    if ($test_exam == 0) {
                                        echo "Abs";
                                    } else {
                                        echo $rows['exam'];
                                    }
                                    ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php $test_total = $rows['total'];
                                    if ($test_total == 0) {
                                        echo "Abs";
                                    } else {
                                        echo $rows['total'];
                                    }
                                    ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $query = "SELECT * FROM first_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name'";

                                    if ($res = mysqli_query($con, $query)) {
                                        $dataFound = false; // Flag to check if data is found

                                        while ($ro = mysqli_fetch_assoc($res)) { // Use a while loop to iterate through all rows
                                            if ($ro['subject'] === $rows['subject']) { // Match the subject from the current row to the row in the database
                                                $dataFound = true; // Set flag to true when data is found

                                                $check_first_score =  $ro['total'];

                                                if ((int)$ro['exam'] === 0) { // Cast to int for strict comparison
                                                    echo "Abs";
                                                } else {
                                                    echo $ro['total']; // Use data from the fetched row
                                                }
                                                break; // Break the loop after finding the matching subject
                                            }
                                        }

                                        if (!$dataFound) {
                                            //echo "Data not found for subject: " . $rows['subject'];
                                            echo "ABS ";
                                        }
                                    } else {
                                        echo "Query failed: " . mysqli_error($con);
                                    }
                                    ?>
                                </th>

                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Check if the second term score is "Abs" (Absent)
                                    $tt = $rows['total'] + $ro['total'];
                                    if ($tt == 0) {
                                        // If absent, display the total score without the second term score
                                        echo "Abs";
                                    } else {
                                        echo $tt;
                                    }
                                    ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert scores to integers
                                    $termFirst = is_numeric($ro['total']) ? intval($ro['total']) : 0;
                                    $total = is_numeric($rows['total']) ? intval($rows['total']) : 0;

                                    // Calculate the average score
                                    if ($total == 0 && $termFirst == 0) {
                                        echo "Abs"; // No scores available
                                    } elseif ($total == 0) {
                                        echo $termFirst . "%"; // Only first term score is available
                                    } elseif ($termFirst == 0) {
                                        echo $total . "%"; // Only second term score is available
                                    } else {
                                        $chike = number_format(($termFirst + $total) / 2, 1);
                                        echo $chike . "%"; // Average of first and second term scores
                                    }
                                    ?>
                                </th>

                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert scores to integers
                                    $termFirst = is_numeric($ro['total']) ? intval($ro['total']) : 0;
                                    $total = is_numeric($rows['total']) ? intval($rows['total']) : 0;

                                    // Determine the score to use for grading
                                    if ($total == 0 && $termFirst == 0) {
                                        echo "Abs"; // No scores available
                                    } else {
                                        if ($total == 0) {
                                            $chike = $termFirst; // Use termFirst if total is missing
                                        } elseif ($termFirst == 0) {
                                            $chike = $total; // Use total if termFirst is missing
                                        } else {
                                            $chike = number_format(($termFirst + $total) / 2, 1); // Use average if both are available
                                        }

                                        // Display the score before grading
                                        //echo $chike . "% - ";

                                        // Junior Secondary School (JSS) Grading System
                                        if (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {
                                            if ($chike >= 70) {
                                                echo "A";
                                            } elseif ($chike >= 60) {
                                                echo "B";
                                            } elseif ($chike >= 50) {
                                                echo "C";
                                            } elseif ($chike >= 40) {
                                                echo "P";
                                            } else {
                                                echo "F";
                                            }
                                        }
                                        // Senior Secondary School (SSS) Grading System
                                        elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {
                                            if ($chike >= 75) {
                                                echo "A1";
                                            } elseif ($chike >= 70) {
                                                echo "B2";
                                            } elseif ($chike >= 65) {
                                                echo "B3";
                                            } elseif ($chike >= 60) {
                                                echo "C4";
                                            } elseif ($chike >= 55) {
                                                echo "C5";
                                            } elseif ($chike >= 50) {
                                                echo "C6";
                                            } elseif ($chike >= 45) {
                                                echo "D7";
                                            } elseif ($chike >= 40) {
                                                echo "E8";
                                            } else {
                                                echo "F9";
                                            }
                                        }
                                    }
                                    ?>
                                </th>





                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert scores to integers
                                    $termFirst = is_numeric($ro['total']) ? intval($ro['total']) : 0;
                                    $total = is_numeric($rows['total']) ? intval($rows['total']) : 0;

                                    // Determine the score to use for grading
                                    if ($total == 0 && $termFirst == 0) {
                                        echo "Abs";
                                    } else {
                                        if ($total == 0) {
                                            $chike = $termFirst;
                                        } elseif ($termFirst == 0) {
                                            $chike = $total;
                                        } else {
                                            $chike = round(($termFirst + $total) / 2, 1); // Ensures it's a float, not string
                                        }

                                        // Junior Secondary School Grading
                                        if (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {
                                            if ($chike < 40) {
                                                echo "FAILED";
                                            } elseif ($chike < 50) {
                                                echo "PASSED";
                                            } elseif ($chike < 60) {
                                                echo "GOOD";
                                            } elseif ($chike < 70) {
                                                echo "VERY GOOD";
                                            } else {
                                                echo "EXCELLENT";
                                            }
                                        }
                                        // Senior Secondary School Grading
                                        elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {
                                            if ($chike < 40) {
                                                echo "FAILED";
                                            } elseif ($chike < 45) {
                                                echo "PASSED";
                                            } elseif ($chike < 50) {
                                                echo "PASSED";
                                            } elseif ($chike < 55) {
                                                echo "CREDIT";
                                            } elseif ($chike < 60) {
                                                echo "CREDIT";
                                            } elseif ($chike < 65) {
                                                echo "CREDIT";
                                            } elseif ($chike < 70) {
                                                echo "GOOD";
                                            } elseif ($chike < 75) {
                                                echo "VERY GOOD";
                                            } else {
                                                echo "DISTINCTION";
                                            }
                                        }
                                    }

                                    ?>
                                </th>

                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Fetch First Term Score
                                    $query1 = mysqli_query($con, "SELECT total FROM first_term_temp 
        WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
        AND TRIM(fullname)='$name' AND TRIM(subject)='$sub' LIMIT 1");
                                    $row1 = mysqli_fetch_assoc($query1);
                                    $termFirst = isset($row1['total']) && is_numeric($row1['total']) ? intval($row1['total']) : 0;

                                    // Fetch Second Term Score
                                    $query2 = mysqli_query($con, "SELECT total FROM second_term_temp 
        WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
        AND TRIM(fullname)='$name' AND TRIM(subject)='$sub' LIMIT 1");
                                    $row2 = mysqli_fetch_assoc($query2);
                                    $termSecond = isset($row2['total']) && is_numeric($row2['total']) ? intval($row2['total']) : 0;

                                    // Calculate Total Score
                                    $totalScore = ($termFirst == 0) ? $termSecond : (($termSecond == 0) ? $termFirst : number_format(($termFirst + $termSecond) / 2, 1));

                                    // Fetch all students' total scores for this subject
                                    $studentsScores = [];
                                    $queryAll = mysqli_query($con, "
        SELECT DISTINCT fullname FROM second_term_temp 
        WHERE TRIM(session)='$ses' AND TRIM(class)='$class' AND TRIM(subject)='$sub'
    ");

                                    while ($row = mysqli_fetch_assoc($queryAll)) {
                                        $studentName = trim($row['fullname']);

                                        // Fetch first term score
                                        $queryFirst = mysqli_query($con, "SELECT total FROM first_term_temp 
            WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
            AND TRIM(fullname)='$studentName' AND TRIM(subject)='$sub' LIMIT 1");
                                        $first = ($queryFirst && mysqli_num_rows($queryFirst) > 0) ? intval(mysqli_fetch_assoc($queryFirst)['total']) : 0;

                                        // Fetch second term score
                                        $querySecond = mysqli_query($con, "SELECT total FROM second_term_temp 
            WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
            AND TRIM(fullname)='$studentName' AND TRIM(subject)='$sub' LIMIT 1");
                                        $second = ($querySecond && mysqli_num_rows($querySecond) > 0) ? intval(mysqli_fetch_assoc($querySecond)['total']) : 0;

                                        // Compute total score
                                        $studentTotalScore = ($first == 0) ? $second : (($second == 0) ? $first : number_format(($first + $second) / 2, 1));

                                        // Store in array
                                        $studentsScores[$studentName] = $studentTotalScore;
                                    }

                                    // Sort by score (Descending order)
                                    arsort($studentsScores);

                                    // Assign rankings
                                    $rankings = [];
                                    $rank = 1;
                                    $prevScore = null;
                                    foreach ($studentsScores as $studentName => $score) {
                                        if ($prevScore !== null && $score < $prevScore) {
                                            $rank++;
                                        }
                                        $rankings[$studentName] = $rank;
                                        $prevScore = $score;
                                    }


                                    // Get rank for current student
                                    $studentRank = $rankings[trim($name)] ?? null;
                                    if ($studentRank !== null) {
                                        $suffix = ($studentRank == 1) ? "st" : (($studentRank == 2) ? "nd" : (($studentRank == 3) ? "rd" : "th"));
                                        echo "{$studentRank}{$suffix}";
                                    } else {
                                        echo "No ranking available";
                                    }
                                    ?>
                                </th>
















                    </tbody>
            <?php
                        }
                    } ?>
                </table>

                <table id="sample_d" style="width:100%;" cellspacing="0" style=" border: none " class="table border-0 mt-2">
                    <tfoot>
                        <tr>
                            <td class="grade_color"
                                style="border:solid #888181 1px ;font-weight: normal; text-transform: uppercase; color: #000;">
                                <b>GRADING KEY</b>
                            </td>
                            <?php
                            if ($class === "SSS1" || $class === "SSS2" || $class === "SSS3") {
                                echo ' <td
                            class="grade_color"
                            style="width:80%;border:solid #888181 1px ;font-weight: ; text-transform: uppercase; color: #000;">
                            <b class="grading">
                                SENIOR: <span> 75% ABOVE-A1-DISTINCTION,</span> &nbsp; <span> 70-74%-B2-V-GOOD,</span>
                                &nbsp; <span> 65-69%-B3-GOOD,</span> &nbsp; <span> 60-64%-C4-CREDIT</span> &nbsp;
                                <span> 55-59%-C5-CREDIT </span> &nbsp; <span> 50-54%-C6-CREDIT </span> &nbsp; 
                                <span> &nbsp; 45-49%-D7-PASSED </span> &nbsp; <span> 40-44%-E8-PASSED </span> &nbsp;
                                <span> 0-39%-F9-FAILED </span>
                            </b>
                        </td>';
                            } else {
                                echo ' <td class="grade_color"
                            style="width:80%;border:solid #888181 1px ;font-weight: ; text-transform: uppercase; color: #000;">
                            <b>
                              JUNIOR: &nbsp; <span>70% ABOVE-A-EXCELLENT, </span> &nbsp; <span> 60-69%-C-VERY GOOD, </span>
                                &nbsp;  <span> 50-59%-C-GOOD, </span> &nbsp;   <span> 40-49%-P-PASSED, </span> &nbsp; <span> 0-39%-F-FAILED </span> </b>
                        </td>';
                            }
                            ?>

                        </tr>

                    </tfoot>
                </table>
                <table id="sample_d" style="width:100%;" cellspacing="0" class="table table-bordered-0 ">
                    <tfoot>
                        <tr>
                            <td style=" width:50%; font-weight: bold; text-transform: uppercase; color: black;">
                                <b>TEACHER'S COMMENT :</b> <strong style="width:80%;border-bottom: dotted #444444 2px; font-weight: bold; text-transform: uppercase; color: black;"><?php
                                                                                                                                                                                    $teach    = mysqli_query($con, "SELECT * FROM second_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
                                                                                                                                                                                    $teach_no = mysqli_fetch_array($teach);
                                                                                                                                                                                    $alt      = "SIGNATURE NOT FOUND";
                                                                                                                                                                                    ?>
                                    <?php echo $teach_no['t_comment']; ?></strong>
                            </td>
                            <td><?php
                                $teach_img       = mysqli_query($con, "SELECT * FROM teacher_signature WHERE TRIM(class)<>'$stud_class'");
                                $teach_signature = mysqli_fetch_array($teach_img);
                                error_reporting(0); ?>
                                <img alt="<?php echo $alt ?>"
                                    style="width: 250px; height: 60px; border-radius: 2px; object-fit: contain" ; src="../teacher_signature/uploads/<?php
                                                                                                                                                    if ($teach_signature == "") {
                                                                                                                                                        echo $alt;
                                                                                                                                                    } else {
                                                                                                                                                        echo $teach_signature['image_url'];
                                                                                                                                                    } ?>">
                            </td>
                        </tr>
                        <tr>
                            <td style="width:50%; font-weight: bolder; text-transform: uppercase; color: black;">
                                <b>PRINCIPAL'S COMMENT :</b> <strong style="width:80%;border-bottom: dotted #444444 2px;font-weight: bolder; text-transform: uppercase; color: black;"><?php
                                                                                                                                                                                        $pre         = mysqli_query($con, "SELECT * FROM second_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
                                                                                                                                                                                        $pre_comment = mysqli_fetch_array($pre);
                                                                                                                                                                                        $alt         = "SIGNATURE NOT FOUND";
                                                                                                                                                                                        ?>
                                    <?php echo $pre_comment['p_comment']; ?></strong>
                            </td>

                            <td>
                                <?php
                                $pre_img = mysqli_query($con, "SELECT * FROM principal_signature");
                                $pre_signature = mysqli_fetch_array($pre_img);
                                error_reporting(0);
                                ?>

                                <img alt="<?php echo $alted ?>"
                                    style="width: 250px; height: 60px; border-radius: 2px; object-fit: contain"
                                    src="../principal_signature/uploads/<?php
                                                                        if ($pre_signature == "") {
                                                                            echo $alt;
                                                                        } else {
                                                                            echo $pre_signature['image_url'];
                                                                        }
                                                                        ?>">
                            </td>


                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php
            ?>
</body>
<script>
    $(document).ready(function() {
        var tdCount = $('.count').length;
        var no_subject = $('#no_sub').append(tdCount);
        var max = tdCount * 100;
        var max_score = $("#max_score").append(max);
    });
</script>

</html>