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
            margin-top:200px;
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
        .table-bordered-1 td{
            border: 1px solid #888181 ;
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

         

        // Function to append the correct ordinal indicator to a number
        function addOrdinalIndicator($num) {
            if (!in_array(($num % 100), array(11, 12, 13))) {
                switch ($num % 10) {
                    case 1:  return $num . "st";
                    case 2:  return $num . "nd";
                    case 3:  return $num . "rd";
                }
            }
            return $num . "th";
        }

        // Function to calculate ranks
        function calculateRanks($con, $class) {
            $ses   = mysqli_real_escape_string($con, $_POST['sess']);
        $class = mysqli_real_escape_string($con, $_POST['clas']);
        $term  = mysqli_real_escape_string($con, $_POST['term']);
               // Determine the table name based on the selected term
        $tableName = '';
        if ($term == 'First Term') {
            $tableName = 'first_record';
        } elseif ($term == 'Second Term') {
            $tableName = 'second_record';
        } elseif ($term == 'Third Term') {
            $tableName = 'third_record';
        }
            $class_position = mysqli_query($con, "SELECT * FROM {$tableName} WHERE class='$class' ORDER BY score DESC") or die(mysqli_error($con));
            $scores = [];
            while ($row = mysqli_fetch_assoc($class_position)) {
                $scores[] = $row;
            }

            $rank = 1;
            $prev_score = null;
            foreach ($scores as $index => &$score_row) {
                if ($prev_score === $score_row['score']) {
                    $score_row['rank'] = $rank;
                } else {
                    $rank = $index + 1;
                    $score_row['rank'] = $rank;
                    $prev_score = $score_row['score'];
                }
            }
            return $scores;
        }

        // Call the rank calculation function once
        $scoresWithRanks = calculateRanks($con, $class);
        $ses   = mysqli_real_escape_string($con, $_POST['sess']);
        $class = mysqli_real_escape_string($con, $_POST['clas']);
        $term  = mysqli_real_escape_string($con, $_POST['term']);
               // Determine the table name based on the selected term
        $tableName = '';
        if ($term == 'First Term') {
            $tableName = 'first_record';
        } elseif ($term == 'Second Term') {
            $tableName = 'second_record';
        } elseif ($term == 'Third Term') {
            $tableName = 'third_record';
        }

        // Query to fetch the total scores
        $total_score = mysqli_query($con, "SELECT * FROM {$tableName} WHERE session='$ses' AND class LIKE '%$class%' AND term='$term' ORDER BY id ASC") or die(mysqli_error($con));
        ?>
        <a class="btn btn-info text-white btn-lg shadow-lg m-3 text-lg printbtn" onclick="window.print()"> <i class="fa fa-print" aria-hidden="true"></i> Print</a>
        
        <div class="container-fluid">
            <div class="table-responsive mt-0 mb-0" style="background-color:brown; height:30px;">
                <b>
                    <center class="center_color" style="text-align: center; color:white; font-size:15px; font-weight: bold; text-transform: uppercase;">
                        <span class="change_color">GRADE PERFORMANCE</span>
                    </center>
                </b>
            </div>
            <div class="table-responsive">
                <table id="sample_d" style="width:100%;" cellspacing="0" class="">
                    <thead style="border:solid 2px #000;text-align: center;">
                        <tr style="background: #fff;border:solid ;">
                            <th style="border:solid 3px black; width:25%; font-weight: 800; text-transform: uppercase; color: black;">Name</th>
                            <th style="border:solid 3px black; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">Class</th>
                            <th style="border:solid 3px black; width:5%; font-weight: bolder; text-transform: uppercase; color: black;">Class Ref</th>
                            <th style="border:solid 3px black; width:7%; font-weight: bolder; text-transform: uppercase; color: black;">Score</th>
                            <th style="border:solid 3px black; width:7%; font-weight: bolder; text-transform: uppercase; color: black;">Overall Position</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rows = mysqli_fetch_array($total_score)) {
                            $fullname = $rows['fullname'];
                            $class = $rows['class'];
                            $class_ref = $rows['class_ref'];
                            $sco = $rows['score'];

                            // Find the rank for the current student
                            foreach ($scoresWithRanks as $score) {
                                if ($score['fullname'] === $rows['fullname']) {
                                    $rankWithOrdinal = addOrdinalIndicator($score['rank']);
                                    break;
                                }
                            }
                            ?>
                            <tr class="count" style="border:solid ; text-align: center;">
                                <td style="border:solid 3px black; text-align: left; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php echo htmlspecialchars($fullname); ?>
                                </td>
                                <th style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php echo htmlspecialchars($class); ?>
                                </th>
                                <th style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php echo htmlspecialchars($class_ref); ?>
                                </th>
                                <th style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php echo htmlspecialchars($sco); ?>
                                </th>
                                <th style="border:solid 3px black; font-weight: bold; text-transform: uppercase; color: black;">
                                    <?php echo $rankWithOrdinal; ?>
                                </th>
                                <!-- The overall position column (if needed) goes here -->
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php
    }
    ?>
    <script>
        $(document).ready(function () {
            var tdCount = $('.count').length;
            var no_subject = $('#no_sub').append(tdCount);
            var max = tdCount * 100;
            var max_score = $("#max_score").append(max);
        })
    </script>
</body>
</html>
