<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>REALITY HIGH SCHOOL </title>
        <link rel="icon" type="image/png" sizes="16x16" href="../images/pngwing.com.png">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <style>
            @media print {
                .printbtn {
                    display: none;
                }

                .table1 {
                    border: none;
                }

                .Scroll-down,
                .Scroll-up {
                    display: none;
                }

                .page-titles {
                    display: none;
                }

                #cardi {
                    display: none;
                }

                .footer {
                    display: none;
                }
            }

            .Scroll-down {
                position: fixed;
                right: 10px;
                bottom: 20px;
                z-index: 100;
                width: 50px;
                height: 50px;
                /* border-radius: 50%; */
                box-shadow: 0 0 10px rgba(0, 0, 0, .28);
            }

            .Scroll-up {
                position: fixed;
                right: 10px;
                bottom: 90px;
                z-index: 100;
                width: 50px;
                height: 50px;
                /* border-radius: 50%; */
                box-shadow: 0 0 10px rgba(0, 0, 0, .28);
            }

            .Scroll-down:active {
                transform: scale(0.9);
            }

            .Scroll-up:active {
                transform: scale(0.9);
            }
        </style>

        <div class="contenti mb-xl-5" style="min-height:0px;">

            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Result</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Print Result</a></li>
                    </ol>
                </div>
            </div>
            <button class="btn btn-lg Scroll-up btn-secondary" title="Scroll back to top"> <i class="fa fa-arrow-up "
                    aria-hidden="true"></i> </button>
            <button class="btn btn-lg Scroll-down btn-secondary" title="Scroll back to bottom"> <i
                    class="fa fa-arrow-down " aria-hidden="true"></i> </button>

            <!-- row -->

            <div class="container-fluid ">
                <div class="row h-100">
                    <div class="col-12">
                        <div class="card" style="background: #d9e3e7">
                            <div class="card-body" id="cardi">
                                <a title="Back" href="../dashboard/dashboard.php"
                                    class="btn btn-info mb-3 border-left-light btn text-white shadow ">
                                    <i class="fa fs-lg fa-arrow-left" aria-hidden="true"></i> </a>
                                <div class="container show_val " id="container">

                                    <div class="row  justify-content-center h-100">
                                        <div class="col-xl-8 rounded col-lg-9">
                                            <div class="form-input-content">

                                                <div class="card  login-form form-bg  mb-0">

                                                    <div class="card-body shadow-lg pt-5">
                                                        <div class="p-2 text-white sess_error text-lg d-none text-center  bg-danger"
                                                            role="alert">
                                                            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                                            Please Activate a Session.
                                                        </div>


                                                        <div class="card-body ">
                                                            <h4 class="card-title"></h4>
                                                            <ul
                                                                class="nav nav-pills rounded justify-content-center align-items-center bg-grey p-3 mb-3">
                                                                <li class="nav-item"><a href="#navpills-1"
                                                                        class="nav-link active text-lg show"
                                                                        data-toggle="tab" aria-expanded="false">First
                                                                        Term</a>
                                                                </li>
                                                                <li class="nav-item"><a href="#navpills-2"
                                                                        class="nav-link text-lg" data-toggle="tab"
                                                                        aria-expanded="false">Second Term</a>
                                                                </li>
                                                                <li class="nav-item"><a href="#navpills-3"
                                                                        class="nav-link text-lg" data-toggle="tab"
                                                                        aria-expanded="true">Third Term</a>
                                                                </li>
                                                            </ul>
                                                            <div class="tab-content br-n pn">
                                                                <div id="navpills-1" class="tab-pane active show">
                                                                    <div class="row align-items-center">
    <div class="row justify-content-center align-items-center">
        <div class="col-6 mb-3">
            <label class="text-lg" for="">Session</label>
            <?php
            $active = "Yes";
            $query = mysqli_query($con, "select * from session  where active='$active'")
                or die(mysqli_error($con));
            ($rowed = mysqli_fetch_array($query))
            ?>
            <input type="text" readonly class="form-control mb-2 sess_one" id="sessionInput"
                value="<?php echo $rowed['session_one']; ?> / <?php echo $rowed['session_two']; ?>">
        </div>
        <div class="col-6 mb-3">
            <label class="text-lg" for="">Term</label>
            <input type="text" class="form-control text-lg term_one mb-2" readonly value="First Term" id="termInput">
        </div>
        <div class="col-6 mb-3">
            <label class="text-lg" for="">Class</label>
            <select required class="form-control clas_one" id="classSelect">
                <option value="" selected disabled>-Select-</option>
                <option value="JSS1">JSS1</option>
                <option value="JSS2">JSS2</option>
                <option value="JSS3">JSS3</option>
                <option value="SSS1">SSS1</option>
                <option value="SSS2">SSS2</option>
                <option value="SSS3">SSS3</option>
            </select>
        </div>
        <div class="col-6 mb-3">
            <label class="text-lg" for="">Fullname</label>
            <select name="" class="form-control name1" id="nameSelect">
                <option selected disabled></option>
            </select>
            <select class="form-control d-none append1" id="appendSelect">
                <option value="" selected disabled>-Select-</option>
            </select>
        </div>
        <div class="col-5">
            <button type="button" class="btn shadow-lg btn-lg w-100 mt-2 p-3 text-white btn-success check1">Validate
            </button>
        </div>
    </div>
</div>

                                                                </div>
                                                                <div id="navpills-2" class="tab-pane">
                                                                    <div class="row align-items-center">
                                                                        <div
                                                                            class="row justify-content-center align-items-center">
                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Session</label>
                                                                                <?php
                                                                                $active = "Yes";
                                                                                $query = mysqli_query(
                                                                                    $con,
                                                                                    "select * from session  where active='$active' "
                                                                                )
                                                                                    or die(mysqli_error($con));
                                                                                ($rowed = mysqli_fetch_array($query)) ?>

                                                                                <input type="text" readonly
                                                                                    class="form-control mb-2 sess_two"
                                                                                    value="<?php echo $rowed[
                                                                                        'session_one'
                                                                                    ]; ?> / <?php echo $rowed[
                                                                                          'session_two'
                                                                                      ]; ?>">
                                                                            </div>
                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Term</label>
                                                                                <input type="text"
                                                                                    class="form-control text-lg mb-2 term_two"
                                                                                    readonly value="Second Term">
                                                                            </div>

                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Class</label>
                                                                                <select required name="class"
                                                                                    class="form-control clas_two" id="">

                                                                                    <option value="" selected disabled>
                                                                                        -Select-</option>
                                                                                    <option value="JSS1">JSS1</option>
                                                                                    <option value="JSS2">JSS2</option>
                                                                                    <option value="JSS3">JSS3</option>
                                                                                    <option value="SSS1">SSS1</option>
                                                                                    <option value="SSS2">SSS2</option>
                                                                                    <option value="SSS3">SSS3</option>
                                                                                </select>
                                                                            </div>

                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Fullname</label>
                                                                                <select name=""
                                                                                    class="form-control name2"
                                                                                    id=""></select>
                                                                                <select
                                                                                    class=" form-control append2  d-none">
                                                                                </select>
                                                                            </div>

                                                                            <div class="col-5">
                                                                                <button type="button"
                                                                                    class="btn shadow-lg btn-lg w-100 mt-2 p-3 text-white btn-success check2">Validate</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="navpills-3" class="tab-pane">
                                                                    <div class="row align-items-center">
                                                                        <div
                                                                            class="row justify-content-center align-items-center">
                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Session</label>
                                                                                <?php
                                                                                $active = "Yes";
                                                                                $query = mysqli_query(
                                                                                    $con,
                                                                                    "select * from session  where active='$active' "
                                                                                )
                                                                                    or die(mysqli_error($con));
                                                                                ($rowed = mysqli_fetch_array($query)) ?>

                                                                                <input type="text" readonly
                                                                                    class="form-control mb-2 sess_third"
                                                                                    value="<?php echo $rowed[
                                                                                        'session_one'
                                                                                    ]; ?> / <?php echo $rowed[
                                                                                          'session_two'
                                                                                      ]; ?>">
                                                                            </div>
                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Term</label>
                                                                                <input type="text"
                                                                                    class="form-control text-lg mb-2 term_third"
                                                                                    readonly value="Third Term">
                                                                            </div>

                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Class</label>
                                                                                <select required name="class"
                                                                                    class="form-control clas_third"
                                                                                    id="">
                                                                                    <option value="" selected disabled>
                                                                                        -Select-</option>
                                                                                    <option value="JSS1">JSS1</option>
                                                                                    <option value="JSS2">JSS2</option>
                                                                                    <option value="JSS3">JSS3</option>
                                                                                    <option value="SSS1">SSS1</option>
                                                                                    <option value="SSS2">SSS2</option>
                                                                                    <option value="SSS3">SSS3</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-6 mb-3">
                                                                                <label class="text-lg"
                                                                                    for="">Fullname</label>
                                                                                <select name=""
                                                                                    class="form-control name3"
                                                                                    id=""></select>
                                                                                <select
                                                                                    class="form-control d-none append3">
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-5">
                                                                                <button type="button"
                                                                                    class="btn shadow-lg btn-lg w-100 mt-2 p-3 text-white btn-success check3">Validate</button>
                                                                            </div>

                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- #/ container -->
        </div>
        <div id="fetch_info">

        </div>
        </div>
        <?php include '../dashboard/footer.php'; ?>
        <script>
            $('.clas_one').change(function (e) {
    e.preventDefault();
    var clas = $(this).val();
    var sess = $('#sessionInput').val();
    var term = $('#termInput').val();
    var nameSelect = $('#nameSelect');
    var appendSelect = $('#appendSelect');

    nameSelect.css('display', 'none');
    appendSelect.removeClass("d-none");

    if (clas != null) {
        $.ajax({
            type: "GET",
            url: "../result/name_val_first.php",
            data: {
                clas: clas,
                sess: sess,
                term: term,
            },
            success: function (response) {
                var data = JSON.parse(response);

                appendSelect.empty();
                $.each(data, function (key, values) {
                    appendSelect.append('<option value="' + values['fullname'] + '">' + values['fullname'] + '</option>');
                });

                if (appendSelect.val() == null) {
                    swal({
                        title: "There is no Student in this Class.",
                        text: "",
                        icon: "error",
                        button: "Ok",
                    });
                }
            }
        });
    }
});



            $('.clas_two').change(function (e) {
                e.preventDefault();
                var clas = $(this).val();
                var sess = $('.sess_two').val();
                var term = $('.term_two').val();
                $('.name2').css('display', 'none');
                $('.append2').removeClass("d-none");
                if (clas != null) {
                    $.ajax({
                        type: "GET",
                        url: "../result/name_val_second.php",
                        data: {
                            clas: clas,
                            sess: sess,
                            term: term,

                        },
                        success: function (response) {
                            $('.append2').empty();
                            $.each(response, function (key, values) {
                                $('.append2').append('<option value="' + values['fullname'] + '">' + values['fullname'] + '</option>');
                            });
                            if ($('.append2').val() == null) {
                                swal({
                                    title: "There is no Student in this Class.",
                                    text: "",
                                    icon: "error",
                                    button: "Ok",
                                });
                            }

                        }

                    });
                }
            });
            $('.clas_third').change(function (e) {
                e.preventDefault();
                var clas = $(this).val();
                var sess = $('.sess_third').val();
                var term = $('.term_third').val();
                $('.name3').css('display', 'none');

                $('.append3').removeClass("d-none");
                if (clas != null) {
                    $.ajax({
                        type: "GET",
                        url: "../result/name_val_third.php",
                        data: {
                            clas: clas,
                            sess: sess,
                            term: term,
                        },
                        success: function (response) {
                            $('.append3').empty();
                            $.each(response, function (key, values) {
                                $('.append3').append('<option value="' + values['fullname'] + '">' + values['fullname'] + '</option>');
                            });
                            if ($('.append3').val() == null) {
                                swal({
                                    title: "There is no Student in this Class.",
                                    text: "",
                                    icon: "error",
                                    button: "Ok",
                                });
                            }
                        }

                    });
                }
            });

            var ses_1 = $('.sess_one').val();
            if (ses_1 === " / ") {
                $(".sess_one").val("");
                $(".sess_two").val("");
                $(".sess_third").val("");
                $(".sess_error").removeClass("d-none");
                $(".check1").prop("disabled", true);
                $(".check2").prop("disabled", true);
                $(".check3").prop("disabled", true);
            }
            else {
                $(".sess_error").addClass("d-none");
                $(".check1").prop("disabled", false);
                $(".check2").prop("disabled", false);
                $(".check3").prop("disabled", false);
            }

            $('.check1').click(function (e) {
                e.preventDefault();
                var sess = $('.sess_one').val();
                var term = $('.term_one').val();
                var clas = $('.clas_one').val();
                var append = $('.append1').val();
                if (sess === "" || term === "" || clas === null || append === null) {
                    swal({
                        title: "Fill up the fields Above.",
                        text: "",
                        icon: "warning",
                        button: "Ok",
                    });
                }
                else {
                    $.ajax({
                        type: "POST",
                        url: "../result/print_first.php",
                        data: {
                            'checking': true,
                            'sess': sess,
                            'term': term,
                            'clas': clas,
                            'append': append,
                        },
                        success: function (reponse) {
                            $('#fetch_info').html(reponse);
                            window.scrollTo({
                                top: 700,
                                left: 0,
                                behavior: "smooth"
                            })
                        }
                    });
                }
            });

            $('.check2').click(function (e) {
                e.preventDefault();
                var sess = $('.sess_two').val();
                var term = $('.term_two').val();
                var clas = $('.clas_two').val();
                var append = $('.append2').val();
                if (sess === "" || term === "" || clas === null || append === null) {
                    swal({
                        title: "Fill up the fields Above.",
                        text: "",
                        icon: "warning",
                        button: "Ok",
                    });
                }
                else {
                    $.ajax({
                        type: "POST",
                        url: "../result/print_second.php",
                        data: {
                            'checking': true,
                            'sess': sess,
                            'term': term,
                            'clas': clas,
                            'append': append,
                        },
                        success: function (reponse) {
                            $('#fetch_info').html(reponse);
                            window.scrollTo({
                                top: 700,
                                left: 0,
                                behavior: "smooth"
                            })
                        }
                    });
                }
            });


            $('.check3').click(function (e) {
                e.preventDefault();
                var sess = $('.sess_third').val();
                var term = $('.term_third').val();
                var clas = $('.clas_third').val();
                var append = $('.append3').val();
                if (sess === "" || term === "" || clas === null || append === null) {
                    swal({
                        title: "Fill up the fields Above.",
                        text: "",
                        icon: "warning",
                        button: "Ok",
                    });
                }
                else {
                    $.ajax({
                        type: "POST",
                        url: "../result/print_third.php",
                        data: {
                            'checking': true,
                            'sess': sess,
                            'term': term,
                            'clas': clas,
                            'append': append,
                        },
                        success: function (reponse) {
                            $('#fetch_info').html(reponse);
                            window.scrollTo({
                                top: 700,
                                left: 0,
                                behavior: "smooth"
                            })
                        }
                    });
                }
            });

        </script>

</html>
</body>

</html>