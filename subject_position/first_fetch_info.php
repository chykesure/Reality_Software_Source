<?php
session_start();
include "../db/dbcon.php";

?>
<div class="col-12">
    <div class="text-center ">
        <h2 class="text-xl text-grey-300">Subject Ranking</h2>
    </div>
    <button class="btn btn-lg Scroll-up btn-secondary" title="Scroll back to top"> <i class="fa fa-arrow-up "
            aria-hidden="true"></i> </button>
    <button class="btn btn-lg Scroll-down btn-secondary" title="Scroll back to bottom"> <i class="fa fa-arrow-down "
            aria-hidden="true"></i> </button>
    <form action="../subject_position/sub_input.php" method="post">
        <button class="btn btn-lg btn-warning text-white shadow-lg" name="rank" id="saved"> <i class="fa fa-save"
                aria-hidden="true"></i> Save Ranks</button>
        <table id="example" class="table mt-5 shadow    table-bordered table-striped ">


            <thead class="bg-info">
                <tr>

                    <th class="col-1 text-center">
                        S/N
                    </th>
                    <th class="text-center">Check</th>
                    <th class="text-center ">
                        Fullname
                    </th>
                    <th class="text-center">Gender</th>
                    <th class="text-center">Class</th>
                    <th hidden class="text-center">Sub_class</th>
                    <th class="text-center col-1">Session</th>
                    <th class="text-center">Term</th>
                    <th class="text-center">Subject</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Rank</th>
                </tr>
            </thead>
            <tbody class="table-body">

                <?php
                include "../db/dbcon.php";
                if (isset($_POST['checking'])) {
                    $ses        = mysqli_real_escape_string($con, $_POST['ses1']);
                    $class      = mysqli_real_escape_string($con, $_POST['clas1']);
                    $term       = mysqli_real_escape_string($con, $_POST['term1']);
                    $sub        = mysqli_real_escape_string($con, $_POST['sub1']);
                    $total_rank = 0;

                    $sn = 0;

                    error_reporting(0);

                    $result = $con->query("SELECT * FROM `first_term_temp`  where  session='$ses' and Term='$term' and  class LIKE '%$class%' and subject='$sub' order by total  desc") or die(mysqli_error($con));
                    ?>
                    <?php

                    $count = $result->num_rows;
                    if ($count < 1) {

                        } else {

                        while ($row = $result->fetch_assoc()) {
                            $total_rank += $row['total'];


                            $id = $row['id'];
                            if ($id > 0) {

                                $sn += 1; ?><tr>

                                    <td class="text-center"><?php echo $sn; ?></td>
                                    <td class=" text-center"> <input type="checkbox" checked name="rankid[]"></td>
                                    <td title="<?php echo $row['fullname'] ?>" class=" text-center "> <input
                                            title="<?php echo $row['fullname'] ?>" id="" name="fullname[]" readonly type="text"
                                            class="form-control fname" value=" <?php echo $row['fullname'] ?>"></td>
                                    <td class="text-center col-1"> <input readonly type="text" value="<?php echo $row['gender'] ?>"
                                            name="gender[]" class="form-control text-center"> </td>

                                    <td class="text-center col-1" hidden> <input readonly type="text" value="<?php echo $class ?>"
                                            name="class[]" class="form-control text-center class"> </td>
                                    <td class="text-center col-1"> <input readonly type="text" value="<?php echo $row['class'] ?>"
                                            name="sub_class[]" class="form-control text-center"> </td>

                                    <td class="text-center "> <input title="<?php echo $row['session'] ?>" readonly type="text"
                                            class="form-control session" value="<?php echo $row['session'] ?>" name="session[]"> </td>
                                    <td class="text-center col-1"><input readonly type="text" class="form-control term text-center"
                                            value="<?php echo $row['Term'] ?>" name="term[]"> </td>
                                    <td class="text-center col-2"><input readonly type="text" class="form-control text-center subject"
                                            value="<?php echo $row['subject'] ?>" name="subject[]"> </td>
                                    <td class="text-center  col-1"> <input readonly type="text" value="<?php echo $row['total'] ?>"
                                            class="form-control text-center totaled" name="total[]"> </td>

                                    <td class="col-1">
                                        <input type="text" name="rank[]" value="<?php
                                        if ($sn == 1) {
                                            echo $sn . "st";
                                            } else if ($sn == 2) {
                                            echo $sn . "nd";
                                            } else if ($sn == 3) {
                                            echo $sn . "rd";
                                            } else {
                                            echo $sn . "th";
                                            }

                                        ?>" readonly class="form-control text-center">
                                    </td>


                            </tbody>



                            <?php
                                }
                            } ?>
                    <input style="cursor:;" hidden type="text" class="text-center total" value="<?php echo ceil($total_rank / $sn); ?>">
                    <?php


                        } ?>
        </form>

    <?php } ?>

</div>

<script>
    $('#saved').click(function () {
        var session = $(".session").val();
        var clas = $(".class").val();
        var term = $(".term").val();
        var subject = $(".subject").val();
        var total = $(".total").val();
        $.ajax({
            type: "POST",
            url: "../subject_position/average.php",
            data: {
                'checking_add': true,
                'session': session,
                'clas': clas,
                'term': term,
                'subject': subject,
                'total': total,
            },
        });
    });
    $('.Scroll-up').click(function () {
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: "smooth"
        })
    })
    $('.Scroll-down').click(function () {
        window.scrollTo({
            top: 100000,
            left: 0,
            behavior: "smooth"
        });
    });
    var name = $('.fname').length;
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