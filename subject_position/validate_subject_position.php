<?php
include '../dashboard/header.php'; ?>
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Subject Position </a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">Subject Position Setup</a></li>
            </ol>
        </div>
    </div>
    <!-- row -->
    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-12 ">
                <div class="card" style="background: #d9e3e7">
                    <div class="card-body">
                        <div class="container  show_val " id="container">

                            <div class="row  justify-content-center h-100">
                                <div class="col-xl-8 rounded col-lg-9">
                                    <div class="form-input-content">
                                        <?php include '../class_position/message.php'; ?>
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
                                                                class="nav-link active text-lg show" data-toggle="tab"
                                                                aria-expanded="false">First Term</a>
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
                                                                            class="form-control mb-2 sess_one" value="<?php echo $rowed[
                                                                                'session_one'
                                                                            ]; ?> / <?php echo $rowed[
                                                                                  'session_two'
                                                                              ]; ?>" id="session">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Term</label>
                                                                        <input type="text"
                                                                            class="form-control text-lg mb-2 term_one"
                                                                            readonly value="First Term">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Class</label>
                                                                        <select required name="class"
                                                                            class="form-control clas_one" id="">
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
                                                                        <label class="text-lg" for="">Subject</label>
                                                                        <select name="" class="form-control sub1" id="">
                                                                            <option selected disabled>

                                                                            </option>
                                                                        </select>
                                                                        <select class=" form-control d-none append1 ">
                                                                            <option value="" selected disabled>
                                                                                -Select-</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-5">
                                                                        <button type="button"
                                                                            class="btn shadow-lg btn-lg w-100 mt-2 p-3 text-white btn-success check1">Validate</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="navpills-2" class="tab-pane">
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
                                                                            class="form-control mb-2 sess_two" value="<?php echo $rowed[
                                                                                'session_one'
                                                                            ]; ?> / <?php echo $rowed[
                                                                                  'session_two'
                                                                              ]; ?>" id="session">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Term</label>
                                                                        <input type="text"
                                                                            class="form-control text-lg mb-2 term_two"
                                                                            readonly value="Second Term">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Class</label>
                                                                        <select required name="class"
                                                                            class="form-control clas_two" id="">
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
                                                                        <label class="text-lg" for="">Subject</label>
                                                                        <select name="" class="form-control sub2" id="">
                                                                            <option selected disabled>

                                                                            </option>
                                                                        </select>
                                                                        <select class=" form-control d-none append2 ">
                                                                            <option value="" selected disabled>
                                                                                -Select-</option>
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
                                                                            class="form-control mb-2 sess_third" value="<?php echo $rowed[
                                                                                'session_one'
                                                                            ]; ?> / <?php echo $rowed[
                                                                                  'session_two'
                                                                              ]; ?>" id="session">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Term</label>
                                                                        <input type="text"
                                                                            class="form-control text-lg mb-2 term_third"
                                                                            readonly value="Third Term">
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="text-lg" for="">Class</label>
                                                                        <select required name="class"
                                                                            class="form-control clas_third" id="">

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
                                                                        <label class="text-lg" for="">Subject</label>
                                                                        <select name="" class="form-control sub3" id="">
                                                                            <option selected disabled>

                                                                            </option>
                                                                        </select>
                                                                        <select class=" form-control d-none append3 ">
                                                                            <option value="" selected disabled>
                                                                                -Select-</option>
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
                <div class="card  d-none shadow-lg" id="card_show">
                    <div class="card-body">
                        <div class="container-lg">
                            <div id="table"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- #/ container -->
    </div>
    <?php include '../dashboard/footer.php'; ?>
    <script>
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

        $(".clas_one").change(function () {
            var clas = $(this).val();
            $('.sub1').css('display', 'none');
            $('.append1').removeClass("d-none");
            if (clas == "SSS1" || clas == "SSS2" || clas == "SSS3") {
                var value = "Senior";
            }
            else {
                var value = "Junior";
            }

            $.ajax({
                type: "GET",
                url: "../subject_position/sub_val.php",
                data: {
                    value: value,
                },
                success: function (response) {
                    $('.append1').empty();
                    $.each(response, function (key, values) {
                        $('.append1').append('<option value="' + values['subject'] + '">' + values['subject'] + '</option>');
                    });


                }

            });

        })
        $('.check1').click(function (e) {
            e.preventDefault();
            var ses1 = $(".sess_one").val();
            var clas1 = $(".clas_one").val();
            var term1 = $(".term_one").val();
            var sub1 = $(".append1").val();
            if (ses1 === "" || clas1 === null || term1 === "" || term1 === "/" || sub1 === null) {
                swal({
                    title: "Please  fill the  fields",
                    text: "",
                    icon: "warning",
                    button: "Ok",
                });
            }

            else {
                $.ajax({
                    type: "POST",
                    url: "../subject_position/first_fetch_info.php",
                    data: {
                        'checking': true,
                        'ses1': ses1,
                        'clas1': clas1,
                        'term1': term1,
                        'sub1': sub1,
                    },
                    success: function (response) {
                        $('#card_show').removeClass('d-none');
                        window.scrollTo({
                            top: 800,
                            left: 0,
                            behavior: "smooth"
                        });
                        $("#table").html(response);
                    }
                });
            }
        });

        window.setTimeout(function () {
            $("#one").fadeTo(500, 0).slideUp(500, function () {
                $(this).remove();
            });
        }, 6000);



        $(".clas_two").change(function () {
            var clas = $(this).val();
            $('.sub2').css('display', 'none');
            $('.append2').removeClass("d-none");
            if (clas == "SSS1" || clas == "SSS2" || clas == "SSS3") {
                var value = "Senior";
            }
            else {
                var value = "Junior";
            }

            $.ajax({
                type: "GET",
                url: "../subject_position/sub_val.php",
                data: {
                    value: value,
                },
                success: function (response) {
                    $('.append2').empty();
                    $.each(response, function (key, values) {
                        $('.append2').append('<option value="' + values['subject'] + '">' + values['subject'] + '</option>');
                    });
                }

            });

        })
        $('.check2').click(function (e) {
            e.preventDefault();
            var ses2 = $(".sess_two").val();
            var clas2 = $(".clas_two").val();
            var term2 = $(".term_two").val();
            var sub2 = $(".append2").val();
            if (ses2 === "" || clas2 === null || term2 === "" || term2 === "/" || sub2 === null) {
                swal({
                    title: "Please  fill the  fields",
                    text: "",
                    icon: "warning",
                    button: "Ok",
                });
            }
            else {
                $.ajax({
                    type: "POST",
                    url: "../subject_position/second_fetch_info.php",
                    data: {
                        'checking': true,
                        'ses2': ses2,
                        'clas2': clas2,
                        'term2': term2,
                        'sub2': sub2,
                    },
                    success: function (response) {
                        $('#card_show').removeClass('d-none');
                        window.scrollTo({
                            top: 800,
                            left: 0,
                            behavior: "smooth"
                        });
                        $("#table").html(response);
                    }
                });
            }
        });

        $(".clas_third").change(function () {
            var clas = $(this).val();
            $('.sub3').css('display', 'none');
            $('.append3').removeClass("d-none");
            if (clas == "SSS1" || clas == "SSS2" || clas == "SSS3") {
                var value = "Senior";
            }
            else {
                var value = "Junior";
            }

            $.ajax({
                type: "GET",
                url: "../subject_position/sub_val.php",
                data: {
                    value: value,
                },
                success: function (response) {
                    $('.append3').empty();
                    $.each(response, function (key, values) {
                        $('.append3').append('<option value="' + values['subject'] + '">' + values['subject'] + '</option>');
                    });
                }

            });

        })
        $('.check3').click(function (e) {
            e.preventDefault();
            var ses3 = $(".sess_third").val();
            var clas3 = $(".clas_third").val();
            var term3 = $(".term_third").val();
            var sub3 = $(".append3").val();
            if (ses3 === "" || clas3 === null || term3 === "" || term3 === "/" || sub3 === null) {
                swal({
                    title: "Please  fill the  fields",
                    text: "",
                    icon: "warning",
                    button: "Ok",
                });
            }
            else {
                $.ajax({
                    type: "POST",
                    url: "../subject_position/third_fetch_info.php",
                    data: {
                        'checking': true,
                        'ses3': ses3,
                        'clas3': clas3,
                        'term3': term3,
                        'sub3': sub3,
                    },
                    success: function (response) {
                        $('#card_show').removeClass('d-none');
                        window.scrollTo({
                            top: 800,
                            left: 0,
                            behavior: "smooth"
                        });
                        $("#table").html(response);
                    }
                });
            }
        })
    </script>

    </html>