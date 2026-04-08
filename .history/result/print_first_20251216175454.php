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

        .top {
            margin-top: 200px;
        }

        .center_color {
            background-color: white;
        }

        .grade_color {
            background: brown;
            color: #fff;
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

        /* .class_average {
            width: 12%;
        } */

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
        // error_reporting(0);
        $query = mysqli_query($con, "select * from `students` where fullname = '$name' order by students.id asc ") or die(mysqli_error($con));
        $result = mysqli_query($con, "select * from first_term_temp  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term'  order by subject  asc") or die(mysqli_error($con));
        $row = mysqli_fetch_array($query);
    ?>
        <?php
        $class_position = mysqli_query($con, "SELECT * from class_position  WHERE  TRIM(session)='$ses' and TRIM(class) = '$class' and TRIM(fullname)='$name' and TRIM(term)='$term'  order by id  asc") or die(mysqli_error($con));
        $overall = mysqli_fetch_array($class_position);
        ?>
        <?php
        $total_score = mysqli_query($con, "select * from first_record  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term'  order by id  asc") or die(mysqli_error($con));
        $score = mysqli_fetch_array($total_score);

        ?>
        <a class="btn btn-info text-white   btn-lg shadow-lg m-3  text-lg   printbtn" onclick="window.print()"> <i
                class="fa fa-print" aria-hidden="true"></i> Print</a>
        <div class="container-fluid ">
            <div class="table-responsive top">

                <img class="image m-1 mr-0" src="../students/uploads/<?php echo $row['image_url']; ?> ">

            </div>


            <div class="table-responsive d-flex">

                <div class="container-fluid mb-4">

                    <table id="sample_d" style="width:100%;clear:both; border: none;" class="table table-bordered-1">
                        <tbody style="border:none;" class="table1">
                            <td style="vertical-align: middle; border: none;">
                                <?php
                                $tof = 40;
                                $subject_passed = mysqli_query($con, "select * from first_term_temp where session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term' and total > '$tof' order by id desc") or die(mysqli_error($con));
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
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">GENDER: </b>
                                        <?php echo $row['gender']; ?> &nbsp;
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
                                            FROM first_term_temp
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



                                        $query = "SELECT COUNT(*) as count FROM first_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND total > 0";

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
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Number Of Subjects Passed:</b>
                                        <?php
                                        $tof = 40; // The threshold value for passing
                                        $query1 = "
                                                SELECT COUNT(*) AS count
                                                FROM first_term_temp
                                                WHERE session='$ses'
                                                AND class LIKE '%$class%'
                                                AND fullname='$name'
                                                AND Term='$term'
                                                AND total >= $tof
                                            ";

                                        $result1 = mysqli_query($con, $query1) or die(mysqli_error($con));
                                        $row1 = mysqli_fetch_assoc($result1);
                                        $passed = $row1['count'];

                                        echo $passed;
                                        ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Number Of Subject(s) Failed: </b><?php echo $output_failed; ?>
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
                                    // Database connection
                                    include "../db/dbcon.php"; // Ensure you have a proper DB connection file

                                    // Query to sum total score
                                    $sql = "SELECT SUM(total) AS total_score FROM first_term_temp 
                                    WHERE session='$ses' 
                                    AND class LIKE '%$class%' 
                                    AND fullname='$name' 
                                    AND Term='$term'";

                                    $toks = mysqli_query($con, $sql);
                                    $chyke = mysqli_fetch_assoc($toks);
                                    $total_score = $chyke['total_score'] ?? 'SCORE NOT FOUND';

                                    // Display total score based on class
                                    if (strpos($class, 'JSS1') !== false || strpos($class, 'JSS2') !== false || strpos($class, 'JSS3') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Total Score Obtained:</b> '
                                            . htmlspecialchars($total_score) .
                                            '</div>';
                                    } else {
                                        echo "";
                                    }
                                    ?>



                                    <?php
                                    if (strpos($stud_class, 'JSS1') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Average Score:</b>';
                                        if ($score == "") {
                                            echo "AVERAGE NOT FOUND";
                                        } else {
                                            echo number_format(($total_score / ($count * 100)) * (100), 1);
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS2') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Average Score:</b>';
                                        if ($score == "") {
                                            echo "AVERAGE NOT FOUND";
                                        } else {
                                            echo number_format(($total_score / ($count * 100)) * (100), 1);
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS3') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Average Score:</b>';
                                        if ($score == "") {
                                            echo "AVERAGE NOT FOUND";
                                        } else {
                                            echo number_format(($total_score / ($count * 100)) * (100), 1);
                                        }
                                        echo '</div>';
                                    } else {
                                        echo "";
                                    }

                                    ?>

                                    <?php
                                    if (strpos($stud_class, 'JSS1') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicator($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "
    SELECT 
        student_id,
        fullname,
        SUM(total) AS total_score
    FROM first_term_temp
    WHERE class_ref='$class_ref'
    AND session='$ses'
    AND Term='$term'
    GROUP BY student_id
    ORDER BY total_score DESC
");


                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicator($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Class Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS2') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicator($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "SELECT * FROM first_record WHERE class_ref='$class_ref' ORDER BY score DESC") or die(mysqli_error($con));

                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicator($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Class Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS3') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicator($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "SELECT * FROM first_record WHERE class_ref='$class_ref' ORDER BY score DESC") or die(mysqli_error($con));

                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicator($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Class Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } else {
                                        echo "";
                                    }

                                    ?>





                                    <?php
                                    if (strpos($stud_class, 'JSS1') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicate($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "SELECT * FROM first_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicate($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS2') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicate($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "SELECT * FROM first_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicate($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS3') !== false) {
                                        echo '<div style="margin-right: 20px;">';
                                        // Function to append the correct ordinal indicator to a number
                                        function addOrdinalIndicate($num)
                                        {
                                            if (!in_array(($num % 100), array(11, 12, 13))) {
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

                                        // Your database query to get the scores and calculate ranks
                                        $class_position = mysqli_query($con, "SELECT * FROM first_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

                                        $scores = [];
                                        while ($row = mysqli_fetch_assoc($class_position)) {
                                            $scores[] = $row;
                                        }

                                        // Initialize the rank
                                        $rank = 1;
                                        $prev_score = null;
                                        foreach ($scores as $index => &$score_row) {
                                            // If the score is the same as the previous one, they share the same rank
                                            if ($prev_score === $score_row['score']) {
                                                $score_row['rank'] = $rank;
                                            } else {
                                                // Update the rank and set the current score as the previous score for the next iteration
                                                $rank = $index + 1;
                                                $score_row['rank'] = $rank;
                                                $prev_score = $score_row['score'];
                                            }
                                        }

                                        // Now, find the particular student's rank
                                        foreach ($scores as $cls) {
                                            if ($cls['fullname'] === $name) {
                                                $rankWithOrdinal = addOrdinalIndicate($cls['rank']);
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position:</b> $rankWithOrdinal<br>";
                                                break; // Once the student is found and the rank is displayed, break out of the loop.
                                            }
                                        }
                                        echo '</div>';
                                    } else {
                                        echo "";
                                    }

                                    ?>



                                </div>


                </div>


                <div style="display: flex;">


                    <?php
                    /* if (strpos($stud_class, 'JSS1') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Percentage Average:</b>';
                                        if ($score == "") {
                                            echo "PERCENTAGE NOT FOUND";
                                        } else {
                                            echo $score['percentage'] . "%";
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS2') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Percentage Average:</b>';
                                        if ($score == "") {
                                            echo "PERCENTAGE NOT FOUND";
                                        } else {
                                            echo $score['percentage'] . "%";
                                        }
                                        echo '</div>';
                                    } elseif (strpos($stud_class, 'JSS3') !== false) {
                                        echo '<div style="margin-right: 20px;">
                                                <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Percentage Average:</b>';
                                        if ($score == "") {
                                            echo "PERCENTAGE NOT FOUND";
                                        } else {
                                            echo $score['percentage'] . "%";
                                        }
                                        echo '</div>';
                                    } else {
                                        echo "";
                                    } */

                    ?>






                    <div style="display: flex;">

                        <div style="margin-right: 20px;">
                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">No Of Times Present:</b> <?php echo $score['attendance'] ?>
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
                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">NO OF TIMES SCHOOL OPENED:</b> <?php
                                                                                                                                            echo $schl; ?>
                        </div>

                        <div style="margin-right: 20px;">
                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Date School Opened: </b><?php echo $openDate; ?>
                        </div>

                        <div style="margin-right: 20px;">
                            <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Next Term Resumption:</b> <?php
                                                                                                                                        $newDate1 = $resume['next_term'];
                                                                                                                                        $newDate = date("d-m-Y ", strtotime($newDate1));
                                                                                                                                        echo $newDate; ?>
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
            <div class="table-responsive ">
                <table id="sample_d" style="width:100%;" cellspacing="0" style=" border: none " class="">
                    <thead style="border:solid 2px #000;text-align: center;">
                        <tr style="background: #fff;border:solid ;">
                            <th
                                style="border:solid 3px black;  width:25%; font-weight: 800; text-transform: uppercase; color: black;">
                                Subject</th>
                            <th
                                style="border:solid 3px black ; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                CA (30)</th>
                            <th
                                style="border:solid 3px black ; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                EXAM (70)</th>
                            <th
                                style="border:solid 3px black ; width:7%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Total (100)</th>

                            <th class="class_average"
                                style="border:solid 3px black ; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Avg %Score</th>
                            <th
                                style="border:solid 3px black; width:4%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Grade</th>

                            <th
                                style="border:solid 3px black; width:10%; font-weight: bolder; text-transform: uppercase; color: black;">
                                GRADE CLASS</th>
                            <th
                                style="border:solid 3px black; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Subject Position</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rows = mysqli_fetch_array($result)) {
                        ?>
                            <tr class="count" style="border:solid ; text-align: center;">
                                <td
                                    style="border:solid 3px black; text-align: left; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php $sub = $rows['subject'];
                                    echo $sub; ?>
                                </td>
                                <th
                                    style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php $test_first = $rows['first_ca'];
                                    if ($test_first == 0) {
                                        echo "Abs";
                                    } else {
                                        echo $rows['first_ca'] + $rows['second_ca'];
                                    }
                                    ?>
                                </th>
                                <th
                                    style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php $test_exam = $rows['exam'];
                                    if ($test_exam == 0) {
                                        echo "Abs";
                                    } else {
                                        echo $rows['exam'];
                                    }
                                    ?>
                                </th>
                                <th
                                    style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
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
                                                    echo $rows['total']; // Use data from the fetched row
                                                }
                                                break; // Break the loop after finding the matching subject
                                            }
                                        }

                                        if (!$dataFound) {
                                            //echo "Data not found for subject: " . $rows['subject'];
                                            echo "ABS";
                                        }
                                    } else {
                                        echo "Query failed: " . mysqli_error($con);
                                    }
                                    ?>
                                </th>
                                <th style="border:solid ; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php
                                    // Check if the second term score is "Abs" (Absent)
                                    if ($rows['total'] == 0) {

                                        echo "Abs";
                                    } else {

                                        echo $rows['total'] . "%";
                                    }
                                    ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $total = $rows['total'];

                                    if ($total == 0) {
                                        echo "Abs";
                                    } elseif (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {

                                        //ECHO $chike;
                                        if ($total == 0 || $total < 40) {
                                            echo "F";
                                        } else if ($total == 40 || $total < 50) {
                                            echo "P";
                                        } else if ($total == 50 || $total < 60) {
                                            echo "C";
                                        } else if ($total == 60 || $total < 70) {
                                            echo "B";
                                        } elseif ($total >= 70) {
                                            echo "A";
                                        }
                                    } elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {

                                        if ($total == 0 || $total < 40) {
                                            echo "F9";
                                        } else if ($total == 40 || $total < 45) {
                                            echo "E8";
                                        } else if ($total == 45 || $total < 50) {
                                            echo "D7";
                                        } else if ($total == 50 || $total < 55) {
                                            echo "C6";
                                        } else if ($total == 55 || $total < 60) {
                                            echo "C5";
                                        } else if ($total == 60 || $total < 65) {
                                            echo "C4";
                                        } else if ($total == 65 || $total < 70) {
                                            echo "B3";
                                        } else if ($total == 70 || $total < 75) {
                                            echo "B2";
                                        } elseif ($total >= 75) {
                                            echo "A1";
                                        }
                                    }
                                    ?>
                                </th>


                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $total = is_numeric($rows['total']) ? floatval($rows['total']) : 0;

                                    if ($total == 0) {
                                        echo "Abs";
                                    } elseif (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {

                                        if ($total < 40) {
                                            echo "FAILED";
                                        } elseif ($total < 50) {
                                            echo "PASSED";
                                        } elseif ($total < 60) {
                                            echo "GOOD";
                                        } elseif ($total < 70) {
                                            echo "VERY GOOD";
                                        } else {
                                            echo "EXCELLENT";
                                        }
                                    } elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {

                                        if ($total < 40) {
                                            echo "FAILED";
                                        } elseif ($total < 45) {
                                            echo "PASSED";
                                        } elseif ($total < 50) {
                                            echo "PASSED";
                                        } elseif ($total < 55) {
                                            echo "CREDIT";
                                        } elseif ($total < 60) {
                                            echo "CREDIT";
                                        } elseif ($total < 65) {
                                            echo "CREDIT";
                                        } elseif ($total < 70) {
                                            echo "GOOD";
                                        } elseif ($total < 75) {
                                            echo "VERY GOOD";
                                        } else {
                                            echo "DISTINCTION";
                                        }
                                    }
                                    ?>
                                </th>


                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $query1 = mysqli_query($con, "SELECT * FROM first_term_temp WHERE TRIM(session)='$ses' AND TRIM(class)='$class' AND TRIM(term)='$term' AND TRIM(fullname)='$name' AND TRIM(subject)='$sub' ORDER BY id DESC");

                                    $rowed = mysqli_fetch_array($query1);

                                    if ($rowed) {
                                        $total = (int)$rowed['total'];
                                        //echo $total;

                                        // Query to rank the totals and find the rank of the current total
                                        $queryRank = mysqli_query($con, "SELECT total, FIND_IN_SET(total, (SELECT GROUP_CONCAT(total ORDER BY total DESC) FROM first_term_temp WHERE TRIM(session)='$ses' AND TRIM(class)='$class' AND TRIM(term)='$term' AND TRIM(subject)='$sub')) AS rank FROM first_term_temp WHERE total = $total AND TRIM(session)='$ses' AND TRIM(class)='$class' AND TRIM(term)='$term' AND TRIM(subject)='$sub'");

                                        $rankRow = mysqli_fetch_array($queryRank);
                                        if ($total == 0) {
                                            echo "Abs";
                                        } elseif ($rankRow) {
                                            $rank = $rankRow['rank'];
                                            if ($rank === "1") {
                                                echo $rank . "st";
                                            } elseif ($rank === "2") {
                                                echo $rank . "nd";
                                            } elseif ($rank === "3") {
                                                echo $rank . "rd";
                                            } else {
                                                echo $rank . "th";
                                            }
                                        } else {
                                            echo "Error calculating rank.";
                                        }
                                    } else {
                                        echo "Error or no data found.";
                                    }
                                    ?>


                                </th>
                            </tr>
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
                            if ($class == "SSS1" || $class == "SSS2" || $class == "SSS3") {
                                echo ' <td
                            class="grade_color"
                            style="border:solid #888181 1px ;width:80%;font-weight: ; text-transform: uppercase; color: #000;">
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
                            style="border:solid #888181 1px ;width:80%;font-weight: ; text-transform: uppercase; color: #000;">
                            <b>
                                JUNIOR: &nbsp; <span>70% ABOVE-A-EXCELLENT, </span> &nbsp; <span> 60-69%-B-VERY GOOD, </span>
                                &nbsp;  <span> 50-59%-C-GOOD, </span> &nbsp;   <span> 40-49%-P-PASSED, </span> &nbsp; <span> 0-39%-F-FAILED </span>
                            </b>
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
                                                                                                                                                                                    $teach    = mysqli_query($con, "SELECT * FROM first_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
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
                                                                                                                                                                                        $pre         = mysqli_query($con, "SELECT * FROM first_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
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

    })
</script>

</html>