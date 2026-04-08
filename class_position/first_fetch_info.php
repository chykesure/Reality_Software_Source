<?php
session_start();
include "../db/dbcon.php";

?>
<div class="col-12" class="load">
    <div class="text-center ">
        <h2 class="text-xl text-grey-300">Class Ranking</h2>
    </div>
    <button class="btn btn-lg Scroll-up btn-secondary" title="Scroll back to top"> <i class="fa fa-arrow-up "
            aria-hidden="true"></i> </button>
    <button class="btn btn-lg Scroll-down btn-secondary" title="Scroll back to bottom"> <i class="fa fa-arrow-down "
            aria-hidden="true"></i> </button>
    <form action="../class_position/term_input.php" method="post">
        <button type="submit" class="btn btn-lg btn-warning text-white shadow-lg" name="rank" id="saved"> <i
                class="fa fa-save" aria-hidden="true"></i> Save Ranks</button>
        <table id="example" class="table mt-5 shadow    table-bordered table-striped ">

            <thead class="bg-info">
                <tr>

                    <th class="col-1 text-center">
                        S/N
                    </th>
                    <th class="text-center">Check</th>
                    <th class="text-center ">Fullname</th>
                    <th class="text-center">Gender</th>
                    <th class="text-center">Class</th>
                    <th class="text-center" hidden>Sub class</th>
                    <th class="text-center" >Class Ref</th>
                    <th class="text-center col-1">Session</th>
                    <th class="text-center">Term</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Rank</th>
                </tr>
            </thead>
            <tbody class="">
                <?php
                include "../db/dbcon.php";
                if (isset($_POST['checking'])) {
                    $ses   = mysqli_real_escape_string($con, $_POST['ses1']);
                    $class = mysqli_real_escape_string($con, $_POST['clas1']);
                    $term  = mysqli_real_escape_string($con, $_POST['term1']);
                    $sn    = 0;
                    error_reporting(0);
                    $result = $con->query("SELECT * FROM first_record  where  session='$ses' and class LIKE '%$class%'  and term='$term'  order by score  desc") or die(mysqli_error($con));
                    ?>
                    <?php
                    $count = $result->num_rows;
                    if ($count < 1) {

                        } else {

                        while ($row = $result->fetch_assoc()) {
                            $id = $row['id'];
                            if ($id > 0) {
                                $sn += 1; ?><tr>
                                    <td class="text-center"><?php echo $sn; ?></td>
                                    <td class=" text-center"> <input type="checkbox" name="rankid[]" checked></td>
                                    <td title="<?php echo $row['fullname'] ?>" class=" text-center "><input
                                            title="<?php echo $row['fullname'] ?>" id="" name="fullname[]" readonly type="text"
                                            class="form-control fname" value=" <?php echo $row['fullname'] ?>"></td>
                                    <td class="text-center col-1"> <input readonly type="text" value="<?php echo $row['gender'] ?>"
                                            name="gender[]" class="form-control text-center"> </td>

                                    <td class="text-center col-1" hidden> <input readonly type="text" value="<?php echo $class ?>"
                                            name="class[]" class="form-control text-center"> </td>
                                    <td class="text-center col-1"> <input readonly type="text" value="<?php echo $row['class'] ?>"
                                            name="sub_class[]" class="form-control text-center"> </td>
                                    <td class="text-center col-1"> <input readonly type="text" value="<?php echo $row['class_ref'] ?>"
                                            name="class_ref[]" class="form-control text-center"> </td>
                                    <td class="text-center "> <input title="<?php echo $row['session'] ?>" readonly type="text"
                                            class="form-control fod" value="<?php echo $row['session'] ?>" name="session[]"> </td>
                                    <td class="text-center col-1"><input readonly type="text" class="form-control text-center"
                                            value="<?php echo $row['term'] ?>" name="term[]"> </td>
                                    <td class="text-center  col-2"> <input readonly type="text" value="<?php echo $row['score'] ?>"
                                            class="form-control text-center" name="total[]"> </td>

                                    <td class="col-1">
                                        <input type="text" name="position[]" value="<?php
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
                    </form>

                    <?php
                                }
                            }
                        }

                    } ?>

</div>

<script>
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