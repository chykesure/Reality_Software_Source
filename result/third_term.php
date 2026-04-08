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
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Results</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Print Third Term Result</a></li>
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
                                <a title="Back" href="../result/term.php"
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
                                                            <div class="row align-items-center">
                                                                <div
                                                                    class="row justify-content-center align-items-center">
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Session</label>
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
                                                                            id="sessionInput"
                                                                            value="<?php echo $rowed['session_one']; ?> / <?php echo $rowed['session_two']; ?>">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Term</label>
                                                                        <input type="text"
                                                                            class="form-control text-lg term_third mb-2"
                                                                            readonly value="Third Term" id="termInput">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Class</label>
                                                                        <select required class="form-control clas_third"
                                                                            id="classSelect">
                                                                            <option value="" selected disabled>-Select-
                                                                            </option>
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
                                                                        <select name="" class="form-control name3"
                                                                            id="nameSelect">
                                                                            <option selected disabled></option>
                                                                        </select>
                                                                        <select class="form-control d-none append3"
                                                                            id="appendSelect">
                                                                            <option value="" selected disabled>-Select-
                                                                            </option>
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

        <!-- #/ container -->
        </div>
        <div id="fetch_info">

        </div>
        </div>
        <?php include '../dashboard/footer.php'; ?>

        <script>




            $('.clas_third').change(function (e) {
                e.preventDefault();
                var clas = $(this).val();
                var sess = $('#sessionInput').val();
                var term = $('#termInput').val();
                var nameSelect = $('#nameSelect');
                var appendSelect = $('#appendSelect');
                nameSelect.css('display', 'none');
                appendSelect.removeClass("d-none")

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
                            appendSelect.empty();
                            $.each(response, function (key, values) {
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


            var ses_3 = $('.sess_third').val();
            if (ses_3 === " / ") {
                $(".sess_third").val("");

                $(".sess_error").removeClass("d-none");

                $(".check3").prop("disabled", true);
            }
            else {
                $(".sess_error").addClass("d-none");
                $(".check3").prop("disabled", false);
            }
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
                                top: 600,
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