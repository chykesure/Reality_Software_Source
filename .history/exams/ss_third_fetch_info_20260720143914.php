<?php
include "../db/dbcon.php";
session_start();
$nam = $_SESSION['name'];
$res = mysqli_query($con, "SELECT * FROM login WHERE email='$nam'") or die(mysqli_error($con));
$row = mysqli_fetch_array($res);
$validate_name = $row['Username'];

$name = $_POST['name'];
$sess = $_POST['sess'];
$term = $_POST['term'];

$query = mysqli_query($con, "SELECT * from students where fullname='$name'   order by id") or die(mysqli_error($con));
$row        = mysqli_fetch_assoc($query);
$stud_class = $row['class'];
?>
<?php error_reporting(0) ?>

<div class="card-body" id="last_hide">

    <!-- ==========Student Info  Section ========== -->


    <table class="table  shadow  table-bordered mt-1  me-4 text-center" style=" width: 100%; margin-left:10px;">
        <thead class="bg-primary text-white">
            <tr>
                <th scope=""> Fullname</th>
                <th scope="">Gender</th>
                <th scope="">Class</th>
                <th scope="">Class Ref</th>
                <th scope="">Term</th>
                <th scope="">Session</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class=" "> <input type="text" id="fname" class="form-control  text-center" readonly
                        value="<?php echo $row['fullname'] ?> "> </td>
                <?php error_reporting(0) ?>
                <input type="hidden" value="<?php echo $row['fullname'] ?>" readonly name="sub_id"></td>
                <td> <input type="text" class="form-control text-center " id="gender" readonly
                        value="<?php echo $row['gender'] ?> "> </td>
                <td> <input type="text" id="class" class="form-control text-center " readonly
                        value="<?php echo $row['class'] ?> ">
                    <?php error_reporting(0) ?>
                </td>
                <td> <input type="text" id="class_ref" class="form-control text-center" readonly
                        value="<?php echo $row['class_ref'] ?>" name="class_ref">
                    <?php error_reporting(0) ?>
                </td>
                <!--  -->
                <td>
                    <input type="text" class="form-control text-center shadow" id="term" readonly name="term"
                        value="<?php echo $term ?>">
                </td>
                <td class=""><input type="text" id="sess" required class="form-control text-center" readonly
                        value="<?php echo $sess ?>">
                </td>
                <?php error_reporting(0) ?>
            </tr>
        </tbody>
    </table>
    <!-- ========== End Section ========== -->

    <!-- ========== Addition Table Section ========== -->


    <div class="error-message"></div>
    <div class="show-message"></div>

    <table class="table table-bordered  mt-5 table-striped text-center">
        <thead class="bg-primary text-white">
            <tr>
                <th scope="col">Subjects</th>
                <th scope="col">CA Score</th>
                <!-- <th scope="col">Second CA Score</th> -->
                <th scope="col">Exam Score</th>
                <th scope="col">Total Score</th>
                <th scope="col">1st Term Total</th>
                <th scope="col">2nd Term Total</th>
                <th scope="col">Total Sum</th>
                <th scope="col">Cummulative Score</th>
                <th scope="col">Grade</th>
                <th scope="col">Remark</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody id="dyanmic_add">
            <tr>
                <td class=""><select name="subject" class="form-control shadow " id="sub">
                        <option value="" selected disabled>-Select</option>

                        <?php
                        $senior = 'Senior';
                        $query = mysqli_query($con, "select * from subject   where sect='$senior' order by  subject asc") or die(mysqli_error($con));
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                            <option class="form-control" value="<?php echo $row['subject']; ?>"><?php echo $row['subject']; ?></option>
                        <?php } ?>
                    </select> </td>
                <td><input type="number" class="form-control shadow text-center num" name="first" id="first" /></td>
                <!-- <td> <input type="number" class="form-control shadow text-center num" name="second" id="second" /></td> -->
                <td> <input type="number" class="form-control shadow text-center num" name="exam" id="exam" /></td>
                <td> <input type="number" readonly class="form-control shadow text-center num" name="total"
                        id="total" /></td>
                <td><input type="number" readonly class="form-control shadow text-center num  first_term_score"
                        id="term_first" /></td>
                <td><input type="number" readonly class="form-control shadow text-center num  second_term_score"
                        id="term_second" /></td>
                <td><input type="number" readonly class="form-control shadow text-center num" name="actual"
                        id="actual" />
                </td>
                <td><input type="number" readonly class="form-control shadow text-center num" name="cumm" id="cumm" />
                </td>
                <td> <input type="text" readonly class="form-control shadow text-center" name="grade" id="grade" />
                </td>
                <td> <input type="text" readonly class="form-control shadow text-center" name="gen_remark"
                        id="remark" /></td>

                <td class=""><button type="button" id=""
                        class="btn btn-success add_subject btn-md shadow text-white "> Add Subject</button></td>
            </tr>


        </tbody>
    </table>
    <!-- ========== End Section ========== -->


    <!-- ==========  Subject List Section ========== -->


    <table class="table editable_table table-bordered mb-4 shadow-lg" width="100%">

        <thead class="bg-primary text-white ">
            <tr>
                <th hidden>Student Name
                </th>
                <th class="text-center">Subject</th>
                <th class="text-center">CA</th>
                <!-- <th class="text-center">CA2</th> -->
                <th class="text-center">Exam Score</th>
                <th class="text-center">Total</th>
                <th class="text-center">First Term</th>
                <th class="text-center">Second Term</th>
                <th class="text-center">Cummulative Score</th>
                <th hidden></th>
                <th class="text-center">Grade</th>
                <th class="text-center">Class Grade</th>
                <th class="text-center">Username</th>
                <th class="bg-success text-center">Edit</th>
                <th class="bg-danger text-center">Delete</th>
            </tr>
        </thead>
        <tbody class="subject_list">

        </tbody>

        <tfoot>

            </tr>

            <div class="modal fade bd-example-modal-lg" id="edit_modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Subject Score</h5>
                            <!-- <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                            </button> -->
                        </div>
                        <div class="modal-body">
                            <div class="modal-message"></div>
                            <div class="text-center">


                                <h2 class="sub_title"></h2>
                                <input hidden id="subed" type="text" required class="form-control">
                            </div>
                            <div class="row mt-3 pt-3">
                                <input type="text" hidden id="stud_name">
                                <input type="text" id="stud_id" hidden>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">CA Score</label>
                                    <input id="1st" type="num" required class="text-center 1st form-control num">

                                </div>
                                <!-- <div class="col text-center">
                                    <label class="text-nm text-dark " for="">2ND CA Score</label>
                                    <input id="2nd" type="number" required class="text-center 2nd form-control num">
                                </div> -->
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Exam Score</label>
                                    <input id="3rd" type="number" required class="text-center 3rd form-control num">

                                </div>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Total Score</label>
                                    <input id="4th" type="number" required readonly
                                        class="text-center 4th num form-control">
                                </div>

                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">1st Term Total</label>
                                    <input id="7th" type="num" required readonly
                                        class="text-center 5th form-control num">

                                </div>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">2nd Term Total</label>
                                    <input id="10th" type="num" required readonly
                                        class="text-center 10th form-control num">

                                </div>
                            </div>
                            <div class="row mt-3 pt-3">
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Total Sum</label>
                                    <input id="9th" type="num" required readonly
                                        class="text-center 7th form-control num">


                                </div>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Cummulative Score</label>
                                    <input id="8th" type="num" required readonly
                                        class="text-center 6th form-control num">
                                </div>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Grade</label>
                                    <input id="5th" type="text" required readonly readonly
                                        class="text-center 8th form-control">

                                </div>
                                <div class="col text-center">
                                    <label class="text-nm text-dark " for="">Remark</label>
                                    <input id="6th" type="text" required readonly readonly
                                        class="text-center 9th form-control">

                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-center ">
                            <button type="button" class="btn btn-lg btn-danger" id="closed"
                                data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-lg btn-primary save_changes_button">Submit</button>
                        </div>

                    </div>
                </div>
            </div>
            <tr class="bg-dark text-white">
                <th colspan="2"><b>No Of Subjects: <span id="td_count"></span> &nbsp; Subject Attempts: <span id="nonZeroTotalCount"></span> </b> </th>
                <th colspan="2"><b>Over All Score: <span id="count"></span> </b></th>
                <th colspan="2"><b>Obtainabled Score: <span id="score"></span> </b></th>
                <th colspan="2">Average Score: <span id="average"></span></th>
                <th colspan="2"><b>Percentage Average Score: <span id="percentage"></span>%</b></th>
            </tr>
        </tfoot>
        </tbody>
        <div class="card-body mt-5 bg-secondary p-2 text-white rounded">
            <h3 class="text-white">Subjects List <i class="fa fa-clipboard"></i></h3>
        </div>
        <div class="table-responsive">


            <table class="table   shadow-lg ">
                <div class="card-body bg-secondary p-2 mt-5 text-white rounded">
                    <h3 class="fs-lg text-white">Offical Remarks <i class="fa fa-clipboard"></i></h3>
                </div>
                <thead class="bg-grey">
                    <tr>
                        <th class=" text-lg text-dark" scope="col">Teacher Remark</th>
                        <th scope="col" class="d-flex">


                            <select class="form-control  teach-remark text-wrap" name="teach_remark">
                                <option value="" disabled selected>-Select-</option>
                                <?php
                                $query2 = mysqli_query($con, "select * from teacher_remark order by remark asc") or die(mysqli_error($con));
                                while ($row2 = mysqli_fetch_array($query2)) {
                                ?>
                                    <option class="form-control" value="<?php echo $row2['remark']; ?>"><?php echo $row2['remark']; ?></option>
                                <?php } ?>
                            </select>
                            &nbsp;&nbsp;&nbsp;
                            <?php
                            $query_remark = mysqli_query($con, "SELECT * from third_record WHERE fullname='$name' and  session='$sess' and Term='$term' and class ='$stud_class'") or die(mysqli_error($con));
                            $tow_remark = mysqli_fetch_assoc($query_remark);
                            $tom_remark = mysqli_num_rows($query_remark);
                            $t_remark   = $tow_remark['t_comment'];
                            if ($tom_remark > 0) {
                                if ($t_remark !== "") {
                                    echo "<input hidden class='t_remark' type='text' value='$t_remark' >";
                                    echo "<span class='bg-white pl-2 pr-2'><i class='mdi mdi-adjust text-success text-xl' title=' $t_remark'></i></span>";
                                } else {
                                    echo "<span class='bg-white pl-2 pr-2' ><i class='mdi mdi-adjust text-danger text-xl'></i></span>";
                                }
                            } else {
                                echo "<span class='bg-white pl-2 pr-2' ><i class='mdi mdi-adjust text-danger text-xl'></i></span>";
                            }
                            ?>



                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-grey">
                        <th class=" text-lg text-dark" scope="row">Principal Remark</th>
                        <td class="d-flex">
                            <select class="form-control   pre_remark" name="pre_remark">
                                <option value="" disabled selected>-Select-</option>
                                <?php
                                $query2 = mysqli_query($con, "select * from principal_remark order by remark asc") or die(mysqli_error($con));
                                while ($row2 = mysqli_fetch_array($query2)) {
                                ?>
                                    <option class="form-control" value="<?php echo $row2['remark']; ?>"><?php echo $row2['remark']; ?></option>
                                <?php } ?>
                            </select>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <?php
                            $query_remark = mysqli_query($con, "SELECT * from third_record WHERE fullname='$name' and  session='$sess' and Term='$term' and class ='$stud_class'") or die(mysqli_error($con));
                            $pow_remark = mysqli_fetch_assoc($query_remark);
                            $pom_remark = mysqli_num_rows($query_remark);
                            if ($pom_remark > 0) {
                                $p_remark = $pow_remark['p_comment'];
                                if ($p_remark !== "") {
                                    echo "<input class='p_remark' hidden type='text' value='$p_remark'>";
                                    echo "<span class='bg-white pl-2 pr-2' ><i class='mdi mdi-adjust text-success text-xl' title=' $p_remark'></i></span>";
                                } else {
                                    echo "<span class='bg-white pl-2 pr-2' ><i class='mdi mdi-adjust text-danger text-xl'></i></span>";
                                }
                            } else {
                                echo "<span class='bg-white pl-2 pr-2' ><i class='mdi mdi-adjust text-danger text-xl'></i></span>";
                            }


                            ?>
                        </td>
                    </tr>
                    <tr class="bg-grey">
                        <th class=" text-lg text-dark" scope="col">No of Time Present</th>
                        <th scope="col">
                            <input type="number" class="form-control attendance num text-lg" name="" id="">
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center" id="last">
            <button type="submit" id="save_result"
                class="btn shadow-lg p-3 text-lg  btn-lg text-white w-50 mb-3 btn-success">Submit</button>
        </div>


        <script>
            var tdCount = $('.subject_list tr').length;
            if (tdCount < 1) {
                $("#save_result").attr("disabled", true);
            } else {
                $("#save_result").attr("disabled", false);
            }
            $('#td_count').text(tdCount); // Update the count in the <span> element
            var count = tdCount * 100;
            $('#count').text(count);

            //fetch the first term total to the table
            $('#sub').change(function() {
                var sub = $(this).val();
                var fname = $('#fname').val();
                var clas = $('#class').val();
                var sess = $("#sess").val();
                $.ajax({
                    type: "POST",
                    url: "../exams/ss_fetch_first_subject_total.php",
                    data: {
                        'checking': true,
                        'sub': sub,
                        'fname': fname,
                        'clas': clas,
                        'sess': sess,
                    },
                    success: function(response) {
                        $('#term_first').val(response);
                        var total = 0;
                        var v = Number($('#term_first').val());
                        var w = Number($('#term_second').val());
                        var all = $("#first,#exam,#total,#grade,#remark,#term_first");
                        var x = Number($("#first").val());
                        if (x > 30) {
                            $("#first").val('');
                        } else if (x > 30) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");

                        }
                        /* var y = Number($("#second").val());
                        if (y > 30) {
                            $("#second").val('');
                            $("#grade").val('');
                            $("#remark").val('');

                        }
                        else if (y > 30) {

                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");

                        }
                        else {

                        } */
                        var z = Number($("#exam").val());
                        if (z > 70) {


                            $("#exam").val('');
                            $("#grade").val('');

                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");

                        }


                        if (total > 100.0) {
                            $("#grade").val("");
                            $("#remark").val("");
                            $("#total").val("");

                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");

                        } else {
                            var add = x + z;
                            var actual = add + v + w;
                            $('#actual').val(actual);
                            var total = Math.round(actual / 3);
                            $("#total").val(add);
                            $('#cumm').val(total);
                        }
                        if (total <= 100 && total >= 75) {
                            $("#grade").val("A1");
                            $("#remark").val("DISTINCTION");
                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");

                        } else if (total <= 74 && total >= 70) {
                            $("#grade").val("B2");
                            $("#remark").val("VERY GOOD");
                        } else if (total <= 69 && total >= 65) {
                            $("#grade").val("B3")
                            $("#remark").val("GOOD");
                        } else if (total <= 64 && total >= 60) {
                            $("#grade").val("C4");
                            $("#remark").val("CREDIT");
                        } else if (total <= 59 && total >= 55) {
                            $("#grade").val("C5");
                            $("#remark").val("CREDIT");
                        } else if (total <= 54 && total >= 50) {
                            $("#grade").val("C6");
                            $("#remark").val("CREDIT");
                        } else if (total <= 49 && total >= 45) {
                            $("#grade").val("D7");
                            $("#remark").val("PASSED");
                        } else if (total <= 44 && total >= 40) {
                            $("#grade").val("E8");
                            $("#remark").val("PASSED");
                        } else if (total <= 39 && total >= 0) {
                            $("#grade").val("F9");
                            $("#remark").val("FAILED");
                        } else {
                            $("#grade").val("");
                        };
                    }
                });
                $.ajax({
                    type: "POST",
                    url: "../exams/ss_fetch_second_subject_total.php",
                    data: {
                        'checking': true,
                        'sub': sub,
                        'fname': fname,
                        'clas': clas,
                        'sess': sess,
                    },
                    success: function(response) {
                        $('#term_second').val(response);
                        var total = 0;
                        var v = Number($('#term_first').val());
                        var w = Number($('#term_second').val());
                        var all = $("#first,#exam,#total,#grade,#remark,#term_second");
                        var x = Number($("#first").val());
                        if (x > 30) {
                            $("#first").val('');
                        } else if (x > 30) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");
                        }
                        /* var y = Number($("#second").val());
                        if (y > 30) {
                            $("#second").val('');
                            $("#grade").val('');
                            $("#remark").val('');
                        }
                        else if (y > 30) {

                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");
                        }
                        else {
                        } */
                        var z = Number($("#exam").val());
                        if (z > 70) {


                            $("#exam").val('');
                            $("#grade").val('');

                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");
                        }
                        if (total > 100.0) {
                            $("#grade").val("");
                            $("#remark").val("");
                            $("#total").val("");
                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");
                        } else {
                            var add = x + z;
                            var actual = add + v + w;
                            $('#actual').val(actual);
                            var total = Math.round(actual / 3);
                            $("#total").val(add);
                            $('#cumm').val(total);
                        }
                        if (total <= 100 && total >= 75) {
                            $("#grade").val("A1");
                            $("#remark").val("DISTINCTION");
                        } else if (x > 30 || z > 70) {
                            $("#total").val("");
                            $("#grade").val("");
                            $("#remark").val("");
                        } else if (total <= 74 && total >= 70) {
                            $("#grade").val("B2");
                            $("#remark").val("VERY GOOD");
                        } else if (total <= 69 && total >= 65) {
                            $("#grade").val("B3")
                            $("#remark").val("GOOD");
                        } else if (total <= 64 && total >= 60) {
                            $("#grade").val("C4");
                            $("#remark").val("CREDIT");
                        } else if (total <= 59 && total >= 55) {
                            $("#grade").val("C5");
                            $("#remark").val("CREDIT");
                        } else if (total <= 54 && total >= 50) {
                            $("#grade").val("C6");
                            $("#remark").val("CREDIT");
                        } else if (total <= 49 && total >= 45) {
                            $("#grade").val("D7");
                            $("#remark").val("PASSED");
                        } else if (total <= 44 && total >= 40) {
                            $("#grade").val("E8");
                            $("#remark").val("PASSED");
                        } else if (total <= 39 && total >= 0) {
                            $("#grade").val("F9");
                            $("#remark").val("FAILED");
                        } else {
                            $("#grade").val("");
                        };
                    }

                });





            })

            // Update the count in the <span> element
            $(document).ready(function() {
                getdata();

                $('.add_subject').click(function(e) {

                    e.preventDefault();

                    var fname = $("#fname").val();
                    var sub = $("#sub").val();
                    var gender = $("#gender").val();
                    var clas = $('#class').val();
                    var first = $("#first").val();
                    /* var sec = $("#second").val(); */
                    var exam = $("#exam").val();
                    var term = $("#term").val();
                    var sess = $("#sess").val();
                    var grade = $("#grade").val();
                    var cumm = $("#cumm").val();
                    var actual = $("#actual").val();
                    var total = $("#total").val();
                    var term_first = $('#term_first').val();
                    var term_second = $('#term_second').val();
                    var gen_remark = $("#remark").val();
                    var username = "<?php echo $validate_name; ?>";
                    if (fname === '' || sub == null || first === '' || exam === '') {
                        swal({
                            title: "Please Fill the Fields",
                            text: "",
                            icon: "warning",
                            button: "Ok",
                        });

                    } else {
                        $.ajax({
                            type: "POST",
                            url: "../exams/ss_third_add_subject.php",
                            data: {
                                'checking_add': true,
                                'fname': fname,
                                'sub': sub,
                                'gender': gender,
                                'clas': clas,
                                'first': first,
                                /* 'sec': sec, */
                                'exam': exam,
                                'cumm': cumm,
                                'actual': actual,
                                'term_first': term_first,
                                'term_second': term_second,
                                'term': term,
                                'sess': sess,
                                'grade': grade,
                                'total': total,
                                'gen_remark': gen_remark,
                                'username': username,
                            },

                            success: function(response) {
                                if (response === "success") {
                                    toastr.success("Successfully Added", "Operation Status", {
                                        timeOut: 5e3,
                                        closeButton: !0,
                                        debug: !1,
                                        newestOnTop: !0,
                                        progressBar: !0,
                                        positionClass: "toast-top-center",
                                        preventDuplicates: !0,
                                        onclick: null,
                                        showDuration: "300",
                                        hideDuration: "1000",
                                        extendedTimeOut: "1000",
                                        showEasing: "swing",
                                        hideEasing: "linear",
                                        showMethod: "fadeIn",
                                        hideMethod: "fadeOut",
                                        tapToDismiss: !1,
                                    });
                                } else if (response == "fail") {
                                    toastr.error("This Subject had been Already Existed.", "Operation Status", {
                                        timeOut: 5e3,
                                        closeButton: !0,
                                        debug: !1,
                                        newestOnTop: !0,
                                        progressBar: !0,
                                        positionClass: "toast-top-center",
                                        preventDuplicates: !0,
                                        onclick: null,
                                        showDuration: "300",
                                        hideDuration: "1000",
                                        extendedTimeOut: "1000",
                                        showEasing: "swing",
                                        hideEasing: "linear",
                                        showMethod: "fadeIn",
                                        hideMethod: "fadeOut",
                                        tapToDismiss: !1,
                                    });
                                } else {
                                    toastr.error("Something is Wrong", "Operation Status", {
                                        timeOut: 5e3,
                                        closeButton: !0,
                                        debug: !1,
                                        newestOnTop: !0,
                                        progressBar: !0,
                                        positionClass: "toast-top-center",
                                        preventDuplicates: !0,
                                        onclick: null,
                                        showDuration: "300",
                                        hideDuration: "1000",
                                        extendedTimeOut: "1000",
                                        showEasing: "swing",
                                        hideEasing: "linear",
                                        showMethod: "fadeIn",
                                        hideMethod: "fadeOut",
                                        tapToDismiss: !1,
                                    });
                                }
                                $('.subject_list').html("");
                                getdata();
                                $("#first").val('');
                                /* $("#second").val(''); */
                                $("#exam").val('');
                                $("#grade").val('');
                                $("#total").val('');
                                $("#remark").val('');
                                $("#sub").val('');
                                $("#cumm").val('');
                                $("#actual").val('');
                                $("#term_first").val('');
                                $("#term_second").val('');
                                $("#sub").val('');
                            }


                        });

                    }
                })
            })
            $('.subject_list').on('click', '.btn-del', function() {
                var row = $(this).closest('tr');
                var id = row.find('td:first').text(); // Assuming the ID is in the first column

                // Make an AJAX call to delete the record
                $.ajax({
                    type: "POST",
                    url: "../exams/ss_third_delete_subject.php",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response === "success") {
                            toastr.success("Successfully Deleted", "Operation Status", {
                                timeOut: 5e3,
                                closeButton: !0,
                                debug: !1,
                                newestOnTop: !0,
                                progressBar: !0,
                                positionClass: "toast-top-center",
                                preventDuplicates: !0,
                                onclick: null,
                                showDuration: "300",
                                hideDuration: "1000",
                                extendedTimeOut: "1000",
                                showEasing: "swing",
                                hideEasing: "linear",
                                showMethod: "fadeIn",
                                hideMethod: "fadeOut",
                                tapToDismiss: !1,
                            });
                        } else {
                            toastr.error("Something is Wrong", "Operation Status", {
                                timeOut: 5e3,
                                closeButton: !0,
                                debug: !1,
                                newestOnTop: !0,
                                progressBar: !0,
                                positionClass: "toast-top-right",
                                preventDuplicates: !0,
                                onclick: null,
                                showDuration: "300",
                                hideDuration: "1000",
                                extendedTimeOut: "1000",
                                showEasing: "swing",
                                hideEasing: "linear",
                                showMethod: "fadeIn",
                                hideMethod: "fadeOut",
                                tapToDismiss: !1,
                            });

                        }
                        getdata();
                        // If the record is deleted successfully, remove the row from the table
                        row.remove();
                        // Calculate the total sum
                        var totalSum = 0;
                        $('.subject_list .totaled').each(function() {
                            var cellText = $(this).text();
                            var cellValue = parseFloat(cellText);

                            if (!isNaN(cellValue)) {
                                totalSum += cellValue;
                            }
                        });
                        // Update the total sum in the UI
                        $('#count').text(totalSum);

                        // Update the count in the <span> element
                        var tdCount = $('.subject_list tr').length;
                        if (tdCount < 1) {
                            $("#save_result").attr("disabled", true);
                        } else {
                            $("#save_result").attr("disabled", false);
                        }
                        $('#td_count').text(tdCount); // Update the count in the <span> element
                        var count = tdCount * 100;
                        $('#count').text(count);
                        $('#score').text(totalSum); // Update the total sum
                        var number = totalSum;
                        var percentage_score = number / count * 100;
                        var average_score = number / tdCount;
                        var average = average_score.toFixed(1);
                        var percentage = percentage_score.toFixed(2);
                        $('#percentage').text(percentage);
                        $('#average').text(average);

                        // Hide the message after 5 seconds
                        setTimeout(function() {
                            $('.show-message').empty();
                        }, 5000);
                    }
                });
            });
            $(document).ready(function() {
                $("#first,#exam").keyup(function() {
                    var total = 0;
                    var v = Number($('#term_first').val());
                    var w = Number($('#term_second').val());
                    var all = $("#first,#exam,#total,#grade,#remark,#term_first,#term_second");
                    var x = Number($("#first").val());
                    if (x > 30) {
                        $("#first").val('');
                    } else if (x > 30) {
                        $("#total").val("");
                        $("#grade").val("");
                        $("#remark").val("");

                    }
                    /* var y = Number($("#second").val());
                    if (y > 30) {
                        $("#second").val('');
                        $("#grade").val('');
                        $("#remark").val('');

                    }
                    else if (y > 30) {

                        $("#total").val("");
                        $("#grade").val("");
                        $("#remark").val("");

                    }
                    else {
                    } */
                    var z = Number($("#exam").val());
                    if (z > 70) {
                        $("#exam").val('');
                        $("#grade").val('');
                    } else if (x > 30 || z > 70) {
                        $("#total").val("");
                        $("#grade").val("");
                        $("#remark").val("");
                    }
                    if (total > 100.0) {
                        $("#grade").val("");
                        $("#remark").val("");
                        $("#total").val("");
                    } else if (x > 30 || z > 70) {
                        $("#total").val("");
                        $("#grade").val("");
                        $("#remark").val("");
                    } else {
                        var add = x + z;
                        var actual = add + v + w;
                        if (v == 0 && w == 0) {
                            var total = Math.round(actual);
                            $("#total").val(add);
                            $('#cumm').val(total);
                        } else if (v !== 0 && w !== 0 && z == 0) {
                            $("#total").val(0);
                            $("#cumm").val((v + w) / 2);
                            $("#grade").val("ABS");
                            $("#remark").val("ABS");
                        } else if (v == 0 || w == 0) {
                            var total = Math.round(actual / 2);
                            $("#total").val(add);
                            $('#cumm').val(total);
                        } else {
                            var total = Math.round(actual / 3);
                            $("#total").val(add);
                            $('#cumm').val(total);
                        }


                    }

                    if (z == 0 && v == 0) {
                        // If both z and v are 0
                        $("#total").val(0);
                        $("#cumm").val(w);
                        $("#grade").val("ABS");
                        $("#remark").val("ABS");
                    } else if (z == 0 || x == 0) {
                        // If either z or x is 0
                        $("#total").val(0);
                        $("#cumm").val((v + w) / 2);
                        $("#grade").val("ABS");
                        $("#remark").val("ABS");
                    } else if (total <= 100 && total >= 75) {
                        $("#grade").val("A1");
                        $("#remark").val("DISTINCTION");
                    } else if (x > 30 || z > 70) {
                        $("#total").val("");
                        $("#grade").val("");
                        $("#remark").val("");

                    } else if (total <= 74 && total >= 70) {
                        $("#grade").val("B2");
                        $("#remark").val("VERY GOOD");
                    } else if (total <= 69 && total >= 65) {
                        $("#grade").val("B3")
                        $("#remark").val("GOOD");
                    } else if (total <= 64 && total >= 60) {
                        $("#grade").val("C4");
                        $("#remark").val("CREDIT");
                    } else if (total <= 59 && total >= 55) {
                        $("#grade").val("C5");
                        $("#remark").val("CREDIT");
                    } else if (total <= 54 && total >= 50) {
                        $("#grade").val("C6");
                        $("#remark").val("CREDIT");
                    } else if (total <= 49 && total >= 45) {
                        $("#grade").val("D7");
                        $("#remark").val("PASS");
                    } else if (total <= 44 && total >= 40) {
                        $("#grade").val("E8");
                        $("#remark").val("PASS");
                    } else if (total <= 39 && total >= 0) {
                        $("#grade").val("F9");
                        $("#remark").val("FAILED");
                    } else {
                        $("#grade").val("");
                    }
                });
            });

            function getdata() {
                var fname = $("#fname").val();
                var sess = $("#sess").val();
                var sub = $("#sub").val();
                var term = $('#term').val();
                var clas = $('#class').val();

                $.ajax({
                    type: "GET",
                    url: "../exams/ss_third_fetch_subject.php",
                    data: {
                        additionalInfo1: fname,
                        additionalInfo2: sub,
                        additionalInfo3: sess,
                        additionalInfo4: term,
                        additionalInfo5: clas,
                    },
                    success: function(response) {
                        $('.subject_list').empty();
                        var totalSum = 0;
                        var nonZeroTotalCount = 0;

                        $.each(response, function(key, value) {
                            var term_first = parseFloat(value['term_first']) || 0;
                            var term_second = parseFloat(value['term_second']) || 0;
                            var total = parseFloat(value['total']) || 0;
                            var cumm = 0;

                            // Compute cumulative score
                            var available = [term_first, term_second, total].filter(function(v) {
                                return v !== 0;
                            });
                            if (available.length > 0) {
                                cumm = available.reduce(function(a, b) {
                                    return a + b;
                                }, 0) / available.length;
                            }

                            // --- Senior Grade calculation (A1, B2, B3 ... F9) ---
                            var grade = value['grade'];
                            if (!grade) {
                                if (cumm == 0) grade = "ABS";
                                else if (cumm >= 70) grade = "A1";
                                else if (cumm >= 65) grade = "B2";
                                else if (cumm >= 60) grade = "B3";
                                else if (cumm >= 55) grade = "C4";
                                else if (cumm >= 50) grade = "C5";
                                else if (cumm >= 45) grade = "C6";
                                else if (cumm >= 40) grade = "D7";
                                else grade = "F9";
                            }

                            // --- Senior Class Grade / Remark ---
                            var clas_grade = value['remark'] || value['clas_grade'];
                            if (!clas_grade) {
                                if (cumm == 0) clas_grade = "ABS";
                                else if (cumm >= 70) clas_grade = "EXCELLENT";
                                else if (cumm >= 65) clas_grade = "VERY GOOD";
                                else if (cumm >= 60) clas_grade = "GOOD";
                                else if (cumm >= 55) clas_grade = "CREDIT";
                                else if (cumm >= 50) clas_grade = "CREDIT";
                                else if (cumm >= 45) clas_grade = "CREDIT";
                                else if (cumm >= 40) clas_grade = "PASS";
                                else clas_grade = "FAILED";
                            }

                            $('.subject_list').append('<tr>' +
                                '<td hidden>' + value['id'] + '</td>' +
                                '<td hidden>' + value['fullname'] + '</td>' +
                                '<td class="text-center">' + value['subject'] + '</td>' +
                                '<td class="text-center">' + value['first_ca'] + '</td>' +
                                '<td hidden class="text-center">' + value['second_ca'] + '</td>' +
                                '<td class="text-center">' + value['exam'] + '</td>' +
                                '<td class="text-center">' + total + '</td>' +
                                '<td class="text-center">' + term_first + '</td>' +
                                '<td class="text-center">' + term_second + '</td>' +
                                '<td hidden class="text-center">' + value['actual'] + '</td>' +
                                '<td class="totaled text-center">' + cumm.toFixed(2) + '</td>' +
                                '<td class="text-center">' + grade + '</td>' +
                                '<td class="text-center">' + clas_grade + '</td>' +
                                '<td class="text-center">' + value['username'] + '</td>' +
                                '<td class="ps-2 text-center">' +
                                '<button type="button" data-toggle="modal" data-target=".bd-example-modal-lg" class="btn btn-md edit_btn text-white shadow btn-success">Edit</button>' +
                                '</td>' +
                                '<td class="ps-2 text-center">' +
                                '<button type="button" class="btn btn-danger shadow btn-del btn-md">Delete</button>' +
                                '</td>' +
                                '</tr>');

                            var totalCellValue = parseFloat(cumm);
                            if (!isNaN(totalCellValue)) {
                                totalSum += totalCellValue;
                                if (totalCellValue !== 0) {
                                    nonZeroTotalCount++;
                                }
                            }
                        });

                        $('#nonZeroTotalCount').text(nonZeroTotalCount);

                        var tdCount = $('.subject_list tr').length;
                        if (tdCount < 1) {
                            $("#save_result").attr("disabled", true);
                        } else {
                            $("#save_result").attr("disabled", false);
                        }

                        $('#td_count').text(tdCount);
                        var count = nonZeroTotalCount * 100;
                        $('#count').text(count);
                        $('#score').text(totalSum, 2);
                        var number = totalSum;
                        var percentage_score = number / count * 100;
                        var percentage = percentage_score.toFixed(2);
                        var average_score = number / nonZeroTotalCount;
                        var average = average_score.toFixed(1);
                        $('#percentage').text(percentage);
                        $('#average').text(average);

                        setTimeout(function() {
                            $('.show-message').empty();
                        }, 4000);

                        $.ajax({
                            type: "POST",
                            url: "../exams/fetch_third_att.php",
                            data: {
                                checking: true,
                                'fname': fname,
                                'clas': clas,
                                'term': term,
                                'sess': sess
                            },
                            success: function(response) {
                                $('.attendance').val(response);
                            }
                        });
                    }
                });
            }


            var selectedRow; // Store the selected row for editing

            // Edit button click event
            $('.subject_list').on('click', '.edit_btn', function() {
                selectedRow = $(this).closest('tr'); // Get the parent row of the clicked button
                // // Get the data from the selected row
                var id = selectedRow.find('td:eq(0)').text();
                var fname = selectedRow.find('td:eq(1)').text();
                var subject = selectedRow.find('td:eq(2)').text();
                var ca1 = selectedRow.find('td:eq(3)').text();
                /* var ca2 = selectedRow.find('td:eq(4)').text(); */
                var exam = selectedRow.find('td:eq(5)').text();
                var total = selectedRow.find('td:eq(6)').text();
                var term_first = selectedRow.find('td:eq(9)').text();
                var term_second = selectedRow.find('td:eq(10)').text();
                var cumm = selectedRow.find('td:eq(7)').text();
                var actual = selectedRow.find('td:eq(8)').text();
                var grade = selectedRow.find('td:eq(11)').text();
                var clas_grade = selectedRow.find('td:eq(12)').text();
                // // Set the data in the modal input fields
                $('#stud_id').val(id);
                $('#stud_name').val(fname);
                $('.sub_title').text(subject);
                $('#subed').val(subject);
                $('#1st').val(ca1);
                /* $('#2nd').val(ca2); */
                $('#3rd').val(exam);
                $('#4th').val(total);
                $('#5th').val(grade);
                $('#6th').val(clas_grade);
                $('#7th').val(term_first);
                $('#8th').val(cumm);
                $('#9th').val(actual);
                $('#10th').val(term_second);
            });


            // Save Changes button click event
            $('.modal-footer').on('click', '.save_changes_button', function(e) {
                e.preventDefault();
                //     Get the updated data from the modal input fields
                var id = $('#stud_id').val();
                var fname = $('#fname').val();
                var sub = $('#subed').val();
                var gen = $('#gender').val();
                var clas = $('#class').val();
                var term = $('#term').val();
                var sess = $('#sess').val();
                var ca1 = $('#1st').val();
                /* var ca2 = $('#2nd').val(); */
                var exam = $('#3rd').val();
                var total = $('#4th').val();
                var grade = $('#5th').val();
                var clas_grade = $('#6th').val();
                var term_first = $('#7th').val();
                var cumm = $('#8th').val();
                var actual = $('#9th').val();
                var term_second = $('#10th').val();


                if (ca1 === "" || exam === "") {

                    $('.modal-message').append('<div class="alert alert-danger role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button><strong>Please Up the Fields below.</strong></div>');
                    setTimeout(function() {
                        $('.modal-message').empty();
                    }, 3000);
                } else {
                    $.ajax({
                        type: "POST",
                        url: "../exams/ss_edit_result_third.php",
                        data: {
                            'checking_edit': true,
                            'id': id,
                            'fname': fname,
                            'sub': sub,
                            'gen': gen,
                            'clas': clas,
                            'term': term,
                            'sess': sess,
                            'ca1': ca1,
                            /* 'ca2': ca2, */
                            'exam': exam,
                            'term_first': term_first,
                            'term_second': term_second,
                            'cumm': cumm,
                            'actual': actual,
                            'total': total,
                            'grade': grade,
                            'clas_grade': clas_grade,
                        },
                        success: function(response) {
                            $('#closed').trigger('click');
                            window.scrollTo({
                                top: 300,
                                left: 0,
                                behavior: "smooth"
                            });
                            getdata();
                            if (response === "success") {
                                toastr.success("Successfully Updated", "Operation Status", {
                                    timeOut: 5e3,
                                    closeButton: !0,
                                    debug: !1,
                                    newestOnTop: !0,
                                    progressBar: !0,
                                    positionClass: "toast-top-center",
                                    preventDuplicates: !0,
                                    onclick: null,
                                    showDuration: "300",
                                    hideDuration: "1000",
                                    extendedTimeOut: "1000",
                                    showEasing: "swing",
                                    hideEasing: "linear",
                                    showMethod: "fadeIn",
                                    hideMethod: "fadeOut",
                                    tapToDismiss: !1,
                                });
                            } else {
                                toastr.error("Something is Wrong", "Operation Status", {
                                    timeOut: 5e3,
                                    closeButton: !0,
                                    debug: !1,
                                    newestOnTop: !0,
                                    progressBar: !0,
                                    positionClass: "toast-top-center",
                                    preventDuplicates: !0,
                                    onclick: null,
                                    showDuration: "300",
                                    hideDuration: "1000",
                                    extendedTimeOut: "1000",
                                    showEasing: "swing",
                                    hideEasing: "linear",
                                    showMethod: "fadeIn",
                                    hideMethod: "fadeOut",
                                    tapToDismiss: !1,
                                });
                            };



                        }
                    });
                }

            });
            // });

            $(document).ready(function() {
                $(".1st,.3rd").keyup(function() {
                    var tota = 0;
                    var v = Number($('#7th').val());
                    var w = Number($('#10th').val());
                    var all = $(".1st,.3rd,.4th,.5th,.6th,.7th,.8th,.9th,.10th");
                    var x = Number($(".1st").val());
                    if (x > 30) {
                        $(".1st").val('');
                    } else if (x > 30) {
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    }
                    /* var y = Number($(".2nd").val());
                    if (y > 30) {
                        $(".2nd").val('');
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    }
                    else if (y > 30) {

                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    }
                    else {

                    } */
                    var z = Number($(".3rd").val());
                    if (z > 70) {


                        $(".3rd").val("");
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    } else if (x > 30 || z > 70) {
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    }


                    if (tota > 100.0) {
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    } else if (x > 30 || z > 70) {
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");

                    } else {
                        var add = x + z;
                        var cumm = add + v + w;
                        $('#9th').val(cumm);
                        if (v == 0 && w == 0) {
                            var tota = Math.round(cumm);
                            $("#4th").val(add);
                            $('#8th').val(tota);
                        } else if (v == 0 || w == 0) {
                            var tota = Math.round(cumm / 2);
                            $("#4th").val(add);
                            $('#8th').val(tota);
                        } else {
                            var tota = Math.round(cumm / 3);
                            $("#4th").val(add);
                            $('#8th').val(tota);
                        }
                    }

                    if (z === 0) {
                        $(".4th").val("ABS");
                        $(".6th").val("ABS");
                        $(".7th").val("ABS");
                        $(".8th").val("ABS");
                        $(".9th").val("ABS");
                    } else if (tota <= 100 && tota >= 75) {
                        $(".8th").val("A1");
                        $(".9th").val("DISTINCTION");
                    } else if (x > 30 || z > 70) {
                        $(".4th").val("");
                        $(".6th").val("");
                        $(".7th").val("");
                        $(".8th").val("");
                        $(".9th").val("");


                    } else if (tota <= 74 && tota >= 70) {
                        $(".8th").val("B2");
                        $(".9th").val("VERY GOOD");
                    } else if (tota <= 69 && tota >= 65) {
                        $(".8th").val("B3");
                        $(".9th").val("GOOD");
                    } else if (tota <= 64 && tota >= 60) {
                        $(".8th").val("C4");
                        $(".9th").val("CREDIT");
                    } else if (tota <= 59 && tota >= 55) {
                        $(".8th").val("C5");
                        $(".9th").val("CREDIT");
                    } else if (tota <= 54 && tota >= 50) {
                        $(".8th").val("C6");
                        $(".9th").val("CREDIT");
                    } else if (tota <= 49 && tota >= 45) {
                        $(".8th").val("D7");
                        $(".9th").val("PASSED");
                    } else if (tota <= 44 && tota >= 40) {
                        $(".8th").val("E8");
                        $(".9th").val("PASSED");
                    } else if (tota <= 39 && tota >= 0) {
                        $(".8th").val("F9");
                        $(".9th").val("FAILED");
                    } else {
                        $(".5th").val("");
                    }
                });
            });
        </script>

        <script>
            $('#save_result').click(function(e) {
                e.preventDefault();
                var sub_id = $('#sub_id').text();
                var fname = $('#fname').val();
                var gender = $('#gender').val();
                var term = $('#term').val();
                var class_ref = $('#class_ref').val();
                var sess = $('#sess').val();
                var t_remark = $('.t_remark').val();
                var teach_remark = $('.teach-remark').val();
                var p_remark = $('.p_remark').val();
                var pre_remark = $('.pre_remark').val();
                var attendance = $('.attendance').val();
                var clas = $('#class').val();
                var score = $('#score').text();
                var percentage = $('#percentage').text();
                var average = $('#average').text();

                $.ajax({
                    type: "POST",
                    url: "../exams/ss_add_result_third.php",
                    data: {
                        'checking_add': true,
                        'fname': fname,
                        'gender': gender,
                        'term': term,
                        'percentage': percentage,
                        'average': average,
                        'sess': sess,
                        'clas': clas,
                        'class_ref': class_ref,
                        't_remark': t_remark,
                        'p_remark': p_remark,
                        'teach_remark': teach_remark,
                        'pre_remark': pre_remark,
                        'attendance': attendance,
                        'score': score,

                    },
                    success: function(response) {
                        //  console.log(response);
                        if (response === "update") {
                            swal({
                                title: "Successfully Updated",
                                text: "",
                                icon: "success",
                                button: "Ok",
                            });
                        } else if (response === "success") {
                            swal({
                                title: "Successfully Stored",
                                text: "",
                                icon: "success",
                                button: "Ok",
                            });
                        } else {
                            swal({
                                title: "Something is wrong",
                                text: "",
                                icon: "error",
                                button: "Ok",
                            });
                        }



                        window.scrollTo({
                            top: 0,
                            left: 0,
                            behavior: "smooth"
                        });

                        $('#last_hide').fadeOut(200);
                        $('#last').fadeOut(200);


                    }
                });
                // }
            })
        </script>


    </table>






    <!-- ========= End Section ========== -->

</div>