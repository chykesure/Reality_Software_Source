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

    table {
        clear: both;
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

<head>
    <title>Mouse Move Update</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $(document).mousemove(function(event) {
                // Trigger the AJAX call
                $.ajax({
                    url: 'update_database.php',
                    method: 'POST',
                    data: {
                        action: 'update'
                    },
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr);
                    }
                });
            });
        });
    </script>
</head>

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
        $result = mysqli_query($con, "select * from third_term_temp  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term'  order by subject  asc") or die(mysqli_error($con));
        $row = mysqli_fetch_array($query);


    ?>
        <?php
        $total_score = mysqli_query($con, "select * from third_record  where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term'  order by id  asc") or die(mysqli_error($con));
        $score = mysqli_fetch_array($total_score);
        ?>
        <a class="btn btn-info text-white   btn-lg shadow-lg m-3  text-lg   printbtn" onclick="window.print()"> <i
                class="fa fa-print" aria-hidden="true"></i> Print</a>
        <div class="container-fluid">

            <div class="table-responsive  top">
                <img class="image m-1 mr-3" src="../students/uploads/<?php echo $row['image_url']; ?> ">
            </div>
            <div class="table-responsive d-flex">


                <div class="container-fluid mb-4">


                    <table id="sample_d" style="width:100%;clear:both; border: none;" class="table table-bordered-1">
                        <tbody style="border:none;" class="table1">
                            <td style="vertical-align: middle; border: none;">
                                <?php
                                $tof = 40;
                                $subject_passed = mysqli_query($con, "select * from third_term_temp where session='$ses' and class LIKE '%$class%' and fullname='$name' and Term='$term' and total > '$tof' order by id desc") or die(mysqli_error($con));
                                $output_passed = mysqli_num_rows($subject_passed);
                                ?>
                            <td style="border: none;">
                                <div style="display: flex;">
                                    <div style="margin-right: 20px;">
                                        <center class="mb-1"
                                            style="text-align: center; color:#000; text-transform: Uppercase; font-size: 20px; font-weight: 800;">
                                            <?php echo $term ?> Report Sheet For The
                                            <?php echo $ses ?> Academic Session
                                        </center>
                                    </div>
                                </div>
                                <div style="display: flex;">
                                    <div style="margin-right: 20px;">
                                        <b
                                            style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">FULLNAME:</b>
                                        <?php echo $score['fullname']; ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">ADMISSION
                                            NO:</b>
                                        <?php echo $row['reg_no']; ?>
                                    </div>

                                    <div style="margin-right: 20px;">
                                        <b
                                            style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">CLASS:</b>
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
                                        <b style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">CLASS
                                            REF:</b>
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
                                        <b
                                            style="font-size:16px; font-weight:bold; text-transform:uppercase; color:black">GENDER:</b>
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
                                            FROM third_term_temp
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



                                        $query = "SELECT COUNT(*) as count FROM third_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND total > 0";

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

                                        // Query to fetch subject scores from all three terms
                                        $query = "
        SELECT 
            subject, 
            SUM(first_term_total) AS first_term_total, 
            SUM(second_term_total) AS second_term_total,
            SUM(third_term_total) AS third_term_total
        FROM (
            -- First Term Data
            SELECT 
                ft.subject, 
                COALESCE(ft.total, 0) AS first_term_total, 
                0 AS second_term_total, 
                0 AS third_term_total
            FROM first_term_temp ft
            WHERE ft.session='$ses' 
            AND ft.class LIKE '%$class%' 
            AND ft.fullname='$name' 
            AND ft.Term='First Term'

            UNION ALL

            -- Second Term Data
            SELECT 
                st.subject, 
                0 AS first_term_total, 
                COALESCE(st.total, 0) AS second_term_total, 
                0 AS third_term_total
            FROM second_term_temp st
            WHERE st.session='$ses' 
            AND st.class LIKE '%$class%' 
            AND st.fullname='$name' 
            AND st.Term='Second Term'

            UNION ALL

            -- Third Term Data
            SELECT 
                tt.subject, 
                0 AS first_term_total, 
                0 AS second_term_total, 
                COALESCE(tt.total, 0) AS third_term_total
            FROM third_term_temp tt
            WHERE tt.session='$ses' 
            AND tt.class LIKE '%$class%' 
            AND tt.fullname='$name' 
            AND tt.Term='Third Term'
        ) AS merged_data
        GROUP BY subject
    ";

                                        $result_row = mysqli_query($con, $query) or die(mysqli_error($con));

                                        while ($row_row = mysqli_fetch_assoc($result_row)) {
                                            // Convert scores to integers
                                            $first_term_total = is_numeric($row_row['first_term_total']) ? intval($row_row['first_term_total']) : 0;
                                            $second_term_total = is_numeric($row_row['second_term_total']) ? intval($row_row['second_term_total']) : 0;
                                            $third_term_total = is_numeric($row_row['third_term_total']) ? intval($row_row['third_term_total']) : 0;

                                            // Ignore subjects where all three scores are 0
                                            if ($first_term_total == 0 && $second_term_total == 0 && $third_term_total == 0) {
                                                continue;
                                            }

                                            // Calculate the correct average
                                            $sum = $first_term_total + $second_term_total + $third_term_total;
                                            $count = ($first_term_total > 0 ? 1 : 0) + ($second_term_total > 0 ? 1 : 0) + ($third_term_total > 0 ? 1 : 0);

                                            $average = ($count > 0) ? ($sum / $count) : 0; // Avoid division by zero

                                            // Count passed and failed subjects correctly
                                            if ($average >= 40) {
                                                $passed++;
                                            } elseif ($average > 0 && $average < 40) {  // Exclude 0 from failing count
                                                $failed++;
                                            }
                                        }

                                        // Display results
                                        echo "<b style='color:green;'>$passed</b>";
                                        ?>
                                    </div>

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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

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
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position in class:</b> $rankWithOrdinal<br>";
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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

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
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position in class:</b> $rankWithOrdinal<br>";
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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));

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
                                                echo "<b style='font-size:16px;font-weight:bold;text-transform:uppercase;color:black'>Overall Position in class:</b> $rankWithOrdinal<br>";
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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class_ref='$class_ref' ORDER BY score DESC") or die(mysqli_error($con));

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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class_ref='$class_ref' ORDER BY score DESC") or die(mysqli_error($con));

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
                                        $class_position = mysqli_query($con, "SELECT * FROM third_record WHERE class_ref='$class_ref' ORDER BY score DESC") or die(mysqli_error($con));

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
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">NUMBER
                                            OF TIMES SCHOOL OPENED:</b>
                                        <?php
                                        echo $schl; ?>
                                    </div>
                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Date
                                            School Opened: </b>
                                        <?php echo $openDate; ?>
                                    </div>
                                    <div style="margin-right: 20px;">
                                        <b style="font-size:16px;font-weight:bold;text-transform:uppercase;color:black">Next
                                            Term Resumption:</b>
                                        <?php $newDate1 =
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
                            <th style="border:solid; width:28%; font-weight: 800; text-transform: uppercase; color: black;">
                                Subject</th>
                            <th
                                style="border:solid; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                CA (30)</th>

                            <th
                                style="border:solid; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
                                EXAM (70)</th>
                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                TOTAL Score</th>
                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                First Term total</th>

                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Second Term total</th>
                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Cmlvt total</th>

                            <th
                                style="border:solid; width:6%; font-weight: bolder; text-transform: uppercase; color: black;">
                                Avg %Score</th>
                            <th class="class_average"
                                style="border:solid; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">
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


                        // Database connection and other initial setup

                        // Fetch second term scores
                        $secondTermScores = [];
                        $myres = mysqli_query($con, "SELECT * FROM second_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND Term='Second Term' ORDER BY subject ASC") or die(mysqli_error($con));
                        while ($myrow = mysqli_fetch_array($myres)) {
                            $subject = $myrow['subject'];
                            $secondTermScores[$subject] = ($myrow['total'] === 'ABS' || !is_numeric($myrow['total'])) ? 0 : intval($myrow['total']);
                        }

                        // Fetch third term scores and calculate averages
                        $result = mysqli_query($con, "SELECT * FROM third_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND Term='$term' ORDER BY subject ASC") or die(mysqli_error($con));
                        while ($rows = mysqli_fetch_array($result)) {
                            $subject = $rows['subject'];
                            $termFirst = ($rows['term_first'] === 'ABS' || !is_numeric($rows['term_first'])) ? 0 : intval($rows['term_first']);
                            $termSecond = isset($secondTermScores[$subject]) ? $secondTermScores[$subject] : 0;
                            $termThird = ($rows['total'] === 'ABS' || !is_numeric($rows['total'])) ? 0 : intval($rows['total']);
                            $tot = is_numeric($rows['total']) ? intval($rows['total']) : 0;

                            // Calculate total score
                            $total_score = $termFirst + $termSecond + $termThird;

                            // Calculate average
                            $scoreCount = ($termFirst != 0) + ($termSecond != 0) + ($termThird != 0);
                            if ($tot != 0) {
                                $scoreCount++;
                                $total_score += $tot;
                            }

                            $average = ($scoreCount > 0) ? number_format($total_score / $scoreCount, 1) : 0;

                            // Determine grade and remark based on the average score
                            $grade = '';
                            $remark = '';
                            if ($average == 0) {
                                $grade = "Abs";
                                $remark = "Absent";
                            } elseif (strpos($rows['stud_class'], 'JSS') !== false) {
                                if ($average < 40) {
                                    $grade = "F";
                                    $remark = "FAILED";
                                } elseif ($average < 50) {
                                    $grade = "P";
                                    $remark = "PASSED";
                                } elseif ($average < 60) {
                                    $grade = "C";
                                    $remark = "GOOD";
                                } elseif ($average < 70) {
                                    $grade = "C";
                                    $remark = "VERY GOOD";
                                } else {
                                    $grade = "A";
                                    $remark = "EXCELLENT";
                                }
                            } elseif (strpos($rows['stud_class'], 'SSS') !== false) {
                                if ($average < 40) {
                                    $grade = "F9";
                                    $remark = "FAILED";
                                } elseif ($average < 45) {
                                    $grade = "E8";
                                    $remark = "PASSED";
                                } elseif ($average < 50) {
                                    $grade = "D7";
                                    $remark = "PASSED";
                                } elseif ($average < 55) {
                                    $grade = "C6";
                                    $remark = "CREDIT";
                                } elseif ($average < 60) {
                                    $grade = "C5";
                                    $remark = "CREDIT";
                                } elseif ($average < 65) {
                                    $grade = "C4";
                                    $remark = "CREDIT";
                                } elseif ($average < 70) {
                                    $grade = "B3";
                                    $remark = "GOOD";
                                } elseif ($average < 75) {
                                    $grade = "B2";
                                    $remark = "VERY GOOD";
                                } else {
                                    $grade = "A1";
                                    $remark = "DISTINCTION";
                                }
                            }

                            // Update the cumm column
                            $updateQuery = "UPDATE third_term_temp SET cumm='$average' WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name' AND Term='$term' AND subject='$subject'";
                            mysqli_query($con, $updateQuery) or die(mysqli_error($con));





                        ?>








                            <tr class="count" style="border:solid 2px solid; text-align: center;">
                                <th
                                    style="border:solid; font-weight: bolder; text-align: left; text-transform: uppercase; color: black;">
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
                                            echo "ABS";
                                        }
                                    } else {
                                        echo "Query failed: " . mysqli_error($con);
                                    }
                                    ?>
                                </th>
                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $query = "SELECT * FROM second_term_temp WHERE session='$ses' AND class LIKE '%$class%' AND fullname='$name'";

                                    if ($ress = mysqli_query($con, $query)) {
                                        $dataFound = false; // Flag to check if data is found

                                        while ($roo = mysqli_fetch_assoc($ress)) { // Use a while loop to iterate through all rows
                                            if ($roo['subject'] === $rows['subject']) { // Match the subject from the current row to the row in the database
                                                $dataFound = true; // Set flag to true when data is found

                                                $check_second_score =  $roo['total'];

                                                if ((int)$roo['exam'] === 0) { // Cast to int for strict comparison
                                                    echo "Abs";
                                                } else {
                                                    echo $roo['total']; // Use data from the fetched row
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

                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Check if the second term score is "Abs" (Absent)
                                    if ($check_second_score == 0) {
                                        // If absent, display the total score without the second term score
                                        echo $rows['total'] + $ro['total'];
                                    } else if ($check_second_score === 0) {
                                        // If not absent, add the second term score if present
                                        echo $rows['total'] + $ro['total'];
                                    } else if ($check_second_score === 0) {

                                        echo $rows['total'] + $ro['total'];
                                    } else {

                                        echo $rows['total'] + $roo['total'] + $ro['total'];
                                    }
                                    ?>
                                </th>

                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert term scores to integers or set to 0 if 'ABS' or not numeric
                                    $termFirst = ($ro['total'] === 'ABS' || !is_numeric($ro['total'])) ? 0 : intval($ro['total']);
                                    $termSecond = ($roo['total'] === 'ABS' || !is_numeric($roo['total'])) ? 0 : intval($roo['total']);
                                    $termThird = ($rows['total'] === 'ABS' || !is_numeric($rows['total'])) ? 0 : intval($rows['total']);
                                    $tot = is_numeric($rows['total']) ? intval($rows['total']) : 0;
                                    $total = is_numeric($rows['cumm']) ? intval($rows['cumm']) : 0;

                                    // Check if all term scores are absent
                                    if ($check_first_score === 0 && $check_second_score === 0 && $check_third_score === 0) {
                                        echo "Abs";
                                    } else if ($check_first_score === 0 && $check_second_score === 0 && $termThird != 0) {
                                        // Only third term score is available
                                        echo number_format($termThird, 1) . "%";
                                    } else {
                                        // Count the number of available scores and calculate their sum
                                        $scoreCount = ($check_first_score != 0) + ($check_second_score != 0) + ($check_third_score != 0);
                                        $scoreSum = ($check_first_score != 0 ? $termFirst : 0) + ($check_second_score != 0 ? $termSecond : 0) + ($check_third_score != 0 ? $termThird : 0);

                                        // If total is present, include it in the calculation
                                        if ($tot != 0) {
                                            $scoreSum += $tot;
                                            $scoreCount++;
                                        }

                                        // Calculate the average and format to one decimal point
                                        $chike = number_format($scoreSum / $scoreCount, 1);
                                        echo $scoreCount > 0 ? number_format($scoreSum / $scoreCount, 1) . "%" : "Abs";
                                    }
                                    ?>

                                </th>




                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert term scores to integers or set to 0 if 'ABS' or not numeric
                                    $termFirst = ($ro['total'] === 'ABS' || !is_numeric($ro['total'])) ? 0 : intval($ro['total']);
                                    $termSecond = ($roo['total'] === 'ABS' || !is_numeric($roo['total'])) ? 0 : intval($roo['total']);
                                    $termThird = ($rows['total'] === 'ABS' || !is_numeric($rows['total'])) ? 0 : intval($rows['total']);
                                    $tot = is_numeric($rows['total']) ? intval($rows['total']) : 0;
                                    $total = is_numeric($rows['cumm']) ? intval($rows['cumm']) : 0;

                                    // Check if all term scores are absent
                                    if ($check_first_score === 0 && $check_second_score === 0 && $check_third_score === 0) {
                                        echo "Abs";
                                    } else if ($check_first_score === 0 && $check_second_score === 0 && $termThird != 0) {
                                        // Only third term score is available
                                        echo number_format($termThird, 1) . "%";
                                    } else {
                                        // Count the number of available scores and calculate their sum
                                        $scoreCount = ($check_first_score != 0) + ($check_second_score != 0) + ($check_third_score != 0);
                                        $scoreSum = ($check_first_score != 0 ? $termFirst : 0) + ($check_second_score != 0 ? $termSecond : 0) + ($check_third_score != 0 ? $termThird : 0);

                                        // If total is present, include it in the calculation
                                        if ($tot != 0) {
                                            $scoreSum += $tot;
                                            $scoreCount++;
                                        }

                                        // Calculate the average and format to one decimal point
                                        $chike = number_format($scoreSum / $scoreCount, 1);

                                        // Junior Secondary School (JSS) Grading System
                                        if (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {
                                            if ($chike < 40) {
                                                echo "F";
                                            } elseif ($chike < 50) {
                                                echo "P";
                                            } elseif ($chike < 60) {
                                                echo "C";
                                            } elseif ($chike < 70) {
                                                echo "B";
                                            } else {
                                                echo "A";
                                            }
                                        }
                                        // Senior Secondary School (SSS) Grading System
                                        elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {
                                            if ($chike <= 39) {
                                                echo "F9";
                                            } elseif ($chike < 45) {
                                                echo "E8";
                                            } elseif ($chike < 50) {
                                                echo "D7";
                                            } elseif ($chike < 55) {
                                                echo "C6";
                                            } elseif ($chike < 60) {
                                                echo "C5";
                                            } elseif ($chike < 65) {
                                                echo "C4";
                                            } elseif ($chike < 70) {
                                                echo "B3";
                                            } elseif ($chike < 75) {
                                                echo "B2";
                                            } else {
                                                echo "A1";
                                            }
                                        }
                                    }
                                    ?>
                                </th>



                                <th style="border:solid; font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    // Convert scores to floats or set to 0 if 'ABS' or not numeric
                                    $termFirst = ($ro['total'] === 'ABS' || !is_numeric($ro['total'])) ? 0 : floatval($ro['total']);
                                    $termSecond = ($roo['total'] === 'ABS' || !is_numeric($roo['total'])) ? 0 : floatval($roo['total']);
                                    $termThird = ($rows['total'] === 'ABS' || !is_numeric($rows['total'])) ? 0 : floatval($rows['total']);
                                    $tot = is_numeric($rows['total']) ? floatval($rows['total']) : 0;
                                    $total = is_numeric($rows['cumm']) ? floatval($rows['cumm']) : 0;

                                    // Check if all term scores are absent
                                    if ($check_first_score === 0 && $check_second_score === 0 && $check_third_score === 0) {
                                        echo "Abs";
                                    } else if ($check_first_score === 0 && $check_second_score === 0 && $termThird != 0) {
                                        // Only third term score is available
                                        echo number_format($termThird, 1) . "%";
                                    } else {
                                        // Count and sum available scores
                                        $scoreCount = ($check_first_score != 0) + ($check_second_score != 0) + ($check_third_score != 0);
                                        $scoreSum = ($check_first_score != 0 ? $termFirst : 0) + ($check_second_score != 0 ? $termSecond : 0) + ($check_third_score != 0 ? $termThird : 0);

                                        // Include total if available
                                        if ($tot != 0) {
                                            $scoreSum += $tot;
                                            $scoreCount++;
                                        }

                                        // Calculate raw average
                                        $chikeRaw = $scoreSum / $scoreCount;
                                        $chikeFormatted = number_format($chikeRaw, 1); // Optional display formatting

                                        // Grading
                                        if (strpos($stud_class, 'JSS1') !== false || strpos($stud_class, 'JSS2') !== false || strpos($stud_class, 'JSS3') !== false) {
                                            if ($chikeRaw < 40) {
                                                echo "FAILED";
                                            } elseif ($chikeRaw < 50) {
                                                echo "PASSED";
                                            } elseif ($chikeRaw < 60) {
                                                echo "GOOD";
                                            } elseif ($chikeRaw < 70) {
                                                echo "VERY GOOD";
                                            } else {
                                                echo "EXCELLENT";
                                            }
                                        } elseif (strpos($stud_class, 'SSS1') !== false || strpos($stud_class, 'SSS2') !== false || strpos($stud_class, 'SSS3') !== false) {
                                            if ($chikeRaw < 40) {
                                                echo "FAILED";
                                            } elseif ($chikeRaw < 50) {
                                                echo "PASSED";
                                            } elseif ($chikeRaw < 60) {
                                                echo "CREDIT";
                                            } elseif ($chikeRaw < 70) {
                                                echo "GOOD";
                                            } elseif ($chikeRaw < 75) {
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

                                    // Fetch Third Term Score
                                    $query3 = mysqli_query($con, "SELECT total FROM third_term_temp 
        WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
        AND TRIM(fullname)='$name' AND TRIM(subject)='$sub' LIMIT 1");
                                    $row3 = mysqli_fetch_assoc($query3);
                                    $termThird = isset($row3['total']) && is_numeric($row3['total']) ? intval($row3['total']) : 0;

                                    // Calculate Total Score (Averaging available scores)
                                    $validScores = array_filter([$termFirst, $termSecond, $termThird], fn($score) => $score > 0);
                                    $totalScore = !empty($validScores) ? number_format(array_sum($validScores) / count($validScores), 1) : 0;

                                    // Fetch all students' total scores for this subject
                                    $studentsScores = [];
                                    $queryAll = mysqli_query($con, "
        SELECT DISTINCT fullname FROM third_term_temp 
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

                                        // Fetch third term score
                                        $queryThird = mysqli_query($con, "SELECT total FROM third_term_temp 
            WHERE TRIM(session)='$ses' AND TRIM(class)='$class' 
            AND TRIM(fullname)='$studentName' AND TRIM(subject)='$sub' LIMIT 1");
                                        $third = ($queryThird && mysqli_num_rows($queryThird) > 0) ? intval(mysqli_fetch_assoc($queryThird)['total']) : 0;

                                        // Compute total score (Averaging available scores)
                                        $studentValidScores = array_filter([$first, $second, $third], fn($score) => $score > 0);
                                        $studentTotalScore = !empty($studentValidScores) ? number_format(array_sum($studentValidScores) / count($studentValidScores), 1) : 0;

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


                            </tr>
                    </tbody>
            <?php
                        }
                    } ?>
                </table>

                <!-- <?php echo '<script>alert("Reclick the Validate button")</script>'; ?> -->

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
                                <b>TEACHER'S COMMENT :</b> <strong
                                    style="width:80%;border-bottom: dotted #444444 2px; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php
                                    $teach    = mysqli_query($con, "SELECT * FROM third_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
                                    $teach_no = mysqli_fetch_array($teach);
                                    $alt      = "SIGNATURE NOT FOUND";
                                    ?>
                                    <?php echo $teach_no['t_comment']; ?>
                                </strong>
                            </td>
                            <td>
                                <?php
                                $teach_img       = mysqli_query($con, "SELECT * FROM teacher_signature WHERE TRIM(class)<>'$stud_class'");
                                $teach_signature = mysqli_fetch_array($teach_img);
                                error_reporting(0); ?>
                                <img alt="<?php echo $alt ?>"
                                    style="width: 250px; height: 60px; border-radius: 2px; object-fit: contain" ;
                                    src="../teacher_signature/uploads/<?php
                                                                        if ($teach_signature == "") {
                                                                            echo $alt;
                                                                        } else {
                                                                            echo $teach_signature['image_url'];
                                                                        } ?>">
                            </td>
                        </tr>
                        <tr>
                            <td style="width:50%; font-weight: bolder; text-transform: uppercase; color: black;">
                                <b>PRINCIPAL'S COMMENT :</b> <strong
                                    style="width:80%;border-bottom: dotted #444444 2px;font-weight: bolder; text-transform: uppercase; color: black;">
                                    <?php
                                    $pre         = mysqli_query($con, "SELECT * FROM third_record where  session='$ses' and class LIKE '%$class%' and fullname='$name' and term='$term' ORDER BY id ASC");
                                    $pre_comment = mysqli_fetch_array($pre);
                                    $alt         = "SIGNATURE NOT FOUND";
                                    ?>
                                    <?php echo $pre_comment['p_comment']; ?>
                                </strong>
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