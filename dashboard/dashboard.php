<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];
$res = mysqli_query($con, "SELECT * FROM login WHERE email='$name'") or die(mysqli_error($con));
$row  = mysqli_fetch_array($res);
$role = $row['role'];
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <!-- theme meta -->
        <meta name="theme-name" content="REALITY HIGH SCHOOL" />

        <title>REALITY HIGH SCHOOL </title>
        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="../images/pngwing.com.png">
        <!-- Custom Stylesheet -->
        <link href="../plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
            rel="stylesheet">
        <!-- Page plugins css -->
        <link href="../plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
        <!-- Color picker plugins css -->
        <link href="../plugins/jquery-asColorPicker-master/css/asColorPicker.css" rel="stylesheet">
        <!-- Date picker plugins css -->
        <link href="../plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">
        <!-- Daterange picker plugins css -->
        <link href="../plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
        <link href="../plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
        <!-- Pignose Calender -->
        <link href="../plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
        <!-- Chartist -->
        <link rel="stylesheet" href="../plugins/chartist/css/chartist.min.css">
        <link rel="stylesheet" href="../plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
        <!-- <link href="../plugins/tables/css/datatable/dataTables.bootstrap4.min.css" rel="stylesheet"> -->
        <link href="../css/sweetalert2.min.css" rel="stylesheet">
        <!-- Custom Stylesheet -->
        <link href="../plugins/toastr/css/toastr.min.css" rel="stylesheet">
        <link href="../css/style.css" rel="stylesheet">



    </head>

    <body>
        <style>
            .load {
                color: #00040a;
                font-size: 18px;
                font-family: monospace;
                letter-spacing: 2px;
                font-weight: 800;
            }

            .prev::after {
                content: '';
                background: #A17DEF;
                width: 80px;
                height: 5px;
                position: relative;
                display: block;
                margin-top: 2px;
                border-radius: 10px;
            }

            #sample_d_filter,
            #example_filter {
                border: 1px solid #787e87;
                font-size: 16px;
                padding-left: 5px;
                padding-top: 8px;
                margin-bottom: 12px;
                border-radius: 8px;
                background: #fff;
            }

            .dataTables_filter {
                border: 1px solid #787e87;
                font-size: 16px;
                padding-left: 5px;
                padding-top: 0px;
                margin-bottom: 12px;
                border-radius: 8px;
                background: #fff;
            }

            .sorting_asc::after {
                display: none;
            }

            #sample_d thead,
            #example thead {
                border: 0;
                background: #525f65;
                color: white;
            }

            .same {
                justify-content: center;
                align-items: center;
                margin: 20px;
            }

            .img-login {
                height: 70px;
                width: 70px;
                border: 3px solid #fff;
                border-radius: 50%;
                margin: 0;
                padding: 0;
                box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.1);
            }

            #sample_d_length select,
            #example_length select {
                border: 1px solid #787e87;
                border-radius: 8px;
                padding: 5px;
            }

            .cardio {
                overflow: hidden;
            }

            #sample_d_paginate #sample_d_previous:hover,
            #example_paginate #example_previous:hover {
                background: #194889;
                color: #fff;
            }

            #sample_d_paginate #sample_d_next:hover,
            #example_paginate #example_next:hover {
                background: #194889;
                color: #fff;
            }

            .paginate_button:hover {
                background: #194889;
                color: #fff;
            }

            .current {
                background: #000;
                color: #fff;
            }

            #inline {
                gap: 12px;
            }

            .num::-webkit-outer-spin-button,
            .num::-webkit-inner-spin-button {
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                -webkit-appearance: none;
                margin: 0;
            }

            #num::-webkit-outer-spin-button,
            #num::-webkit-inner-spin-button {
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                -webkit-appearance: none;
                margin: 0;
            }

            #show {
                cursor: pointer;
            }

            #show1 {
                cursor: pointer;
            }

            .dt-buttons {
                padding: 30px;
            }

            @media print {
                html {
                    display: none;
                }
            }

            .apperance::-webkit-outer-spin-button,
            .apperance::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            .apperance::-webkit-scrollbar-thumb {
                background: linear-gradient(#0dcaf0, #ffff);
                width: 10px;
                border-radius: 5px;
            }

            .apperance::-webkit-scrollbar {
                width: 10px;
                background-color: #0deaf0;
                cursor: pointer;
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

            .capi {
                text-transform: capitalize;
            }

            .user_image {
                z-index: 1;
                object-fit: cover;
                width: 100px;
            }

            .active_check {
                width: 15px;
                z-index: 1000;
                position: absolute;
                left: 125px;
                top: 50px;
                background-image: linear-gradient(360deg, rgb(15, 229, 15), rgb(94, 175, 94));
                height: 15px;
                box-shadow: 0px 0px 20px 0px white;
                border-radius: 50%;
                border: 3px solid #ffff;


            }

            .log_group {
                padding: 5px;
                border-radius: 10px;
                transition: 200ms all ease-in-out;

            }

            .log_group:hover {
                background: linear-gradient(120deg, #d6d3d3, #eee);


            }

            .active_check {

                width: 15px;
                z-index: 1000;
                position: absolute;
                display: inline-block;
                bottom: 0.4rem;
                padding: 0;
                left: 7.8rem;
                top: auto;
                background-image: linear-gradient(360deg, rgb(15, 229, 15), rgb(94, 175, 94));
                height: 15px;
                box-shadow: 0px 0px 20px 0px white;
                border-radius: 50%;
                border: 3px solid #ffff;


            }

            .passive_check {
                width: 15px;
                z-index: 1000;
                position: absolute;
                display: inline-block;
                bottom: 0.4rem;
                padding: 0;
                left: 7.8rem;
                top: auto;
                background-image: linear-gradient(360deg, #aa2121, #e40e0e);
                height: 15px;
                box-shadow: 0px 0px 20px 0px white;
                border-radius: 50%;
                border: 3px solid #ffff;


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

            /* #response {} */

            #response ul {
                z-index: 1000;
                position: absolute;

                min-width: 93%;
                max-height: 45vh;
                padding: 3%;
                background: #eee;
                overflow-x: hidden;
                overflow-y: scroll;

            }

            .pointer-events {
                pointer-events: none;
            }

            #response ul li {
                border: 1px #eee dotted;
                margin: 3px;
                cursor: pointer;
                color: #000;
                padding: 4px;
                min-height: 12px;

            }

            #response ul li:hover {
                background-color: #525f65;
                color: #eee;
                transition: 200ms ease-in-out;
            }
        </style>
        <!--*******************
        Preloader start
    ********************-->
        <div id="preloader">
            <div class="loader">
                <!-- <span class="load d-none" >Please Wait..</span> -->
                <svg class="circular" viewBox="25 25 50 50">
                    <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
                </svg>
            </div>
        </div>
        <!--*******************
        Preloader end
    ********************-->

        <!--**********************************
        Main wrapper start
    ***********************************-->
        <div id="main-wrapper">

            <!--**********************************
            Nav header start
        ***********************************-->
            <div class="nav-header">
                <div class="brand-logo">
                    <a href="">
                        <b class="logo-abbr"><img src="../images/pngwing.com.png" alt=""> </b>
                        <span class="logo-compact"> <img src="../images/pngwing.com.png"
                                style="width: 50px; height:50px ;" class="mb-5" alt=""></span>
                        <span class="brand-title">
                            <h2 class="albobe text-white">REALITY</h2>
                        </span>
                    </a>
                </div>
            </div>
            <!--**********************************
            Nav header end
        ***********************************-->

            <!--**********************************
            Header start
        ***********************************-->
            <div class="header">
                <div class="header-content clearfix">
                    <div class="nav-control">
                        <div class="hamburger">
                            <span class="toggle-icon"><i class="icon-menu"></i></span>
                        </div>
                    </div>
                    <div class="header-right">
                        <ul class="clearfix">
                            <li class="icons dropdown"><a href="javascript:void(0)" data-toggle="dropdown">
                            </li>
                            </a>
                            </li>
                            <li class="icons dropdown">
                                <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                    <span class="activity active"></span>
                                    <span class="word">

                                        <?php
                                        $res = mysqli_query($con, "SELECT * FROM login WHERE email='$name'") or die(mysqli_error($con));

                                        $row = mysqli_fetch_array($res);
                                        echo $row['Username'];
                                        ?>
                                    </span>

                                    <img src="../user/uploads/<?php echo $row['image_url']; ?>" class="user_image"
                                        style="object-fit:cover" alt="">
                                </div>
                                <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                    <div class="dropdown-content-body">
                                        <ul>
                                            <li>
                                                <a href="../user/profile.php"><i class="icon-user text-primary"></i>
                                                    <span>Profile</span></a>
                                            </li>


                                            <hr class="my-2">

                                            <li class="cursor"><a onclick="log();"><i
                                                        class="icon-logout text-warning"></i>
                                                    <span>Logout</span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--**********************************
            Header end ti-comment-alt
        ***********************************-->
            <!--**********************************
            Sidebar start
        ***********************************-->
            <div class="nk-sidebar">
                <div class="nk-nav-scroll">
                    <ul class="metismenu" id="menu">
                        <li class="nav-label">Dashboard</li>
                        <li>
                            <a class="" href="../dashboard/dashboard.php" aria-expanded="false">
                                <i class="mdi mdi-view-dashboard text-info menu-icon"></i><span
                                    class="nav-text">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-label">Students</li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-account-multiple-outline text-success  menu-icon"></i> <span
                                    class="nav-text">Students</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../students/student_add.php">Add Student</a></li>
                                <li><a href="../students/student_list.php">View Student List</a></li>
                                <li><a href="../students/print_student.php">Print Student List</a></li>
                                <!-- <li><a href="../email-compose.html">Compose</a></li> -->
                            </ul>
                        </li>
                        <?php
                        if ($role != "Staff") {
                            echo '<li class="nav-label">Teachers </li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-account-box text-danger menu-icon"></i><span
                                    class="nav-text">Teachers</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../teachers/teacher_list.php">View Teacher List</a></li>
                                <li><a href="../teachers/print_teacher.php">Print Teacher List</a></li>
                            </ul>
                        </li>';
                            } else {
                            echo '';
                            }

                        ?>
                        <li class="nav-label">Grades Page</li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-info  menu-icon"></i><span class="nav-text">
                                    Grade</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../result/grading.php">List Of Grades</a>
                                </li>
                                <!-- <li><a href="../exams/upload_ss.php">Senior Secondary School</a></li> -->
                            </ul>
                        </li>
                        <li class="nav-label"> Exams and Record</li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-info  menu-icon"></i><span class="nav-text">
                                    Examination Record</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../exams/js_term.php">Junior Secondary School</a>
                                </li>
                                <li><a href="../exams/ss_term.php">Senior Secondary School</a></li>
                                <li><a href="../exams/first_sheet_js.php">Teacher's Score Computing</a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="" href="../result/term.php" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-secondary menu-icon"></i><span class="nav-text">
                                    Results</span>
                            </a>
                        </li>
                        <li>
                            <a class="" href="../card_settings/card_list.php" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-success menu-icon"></i><span class="nav-text">
                                    Report Card Settings</span>
                            </a>
                        </li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-warning  menu-icon"></i><span class="nav-text">
                                    Broadsheet</span>
                            </a>
                            <ul aria-expanded="false">
                                <!-- <li><a href="../best_10_broadsheet/validate.php">Best 10 Broadsheet</a>
                                </li> -->
                                <li><a href="../board/validate_sheet.php">Results Broadsheet</a></li>
                            </ul>
                        </li>
                        <li class="nav-label">Setup</li>
                        <li>
                            <a class="" href="../subject/subject_list.php" aria-expanded="false">
                                <i class="mdi mdi-book-open-page-variant text-primary menu-icon"></i><span
                                    class="nav-text"> Subjects</span>
                            </a>
                        </li>
                        <li>
                            <a class="" href="../class/class_list.php" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-warning menu-icon"></i><span class="nav-text">
                                    Class</span>
                            </a>
                        </li>
                        <li>
                            <a class="" href="../session/session_list.php" aria-expanded="false">
                                <i class="mdi mdi-clipboard-outline text-danger menu-icon"></i><span class="nav-text">
                                    Sessions</span>
                            </a>
                        </li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-clipboard-text text-info  menu-icon"></i><span class="nav-text">
                                    Remarks</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../teacher_remarks/teacher_remark_list.php">Teacher Remark</a></li>
                                <li><a href="../principal_remarks/principal_list.php">Principal Remark</a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-grease-pencil text-success  menu-icon"></i><span class="nav-text">
                                    Signature</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../teacher_signature/signature_list.php">Teacher Signature</a></li>
                                <li><a href="../principal_signature/signature_list.php">Principal Signature</a></li>
                            </ul>
                        </li>
                        <li class="nav-label">Positioning</li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-chart-bar text-info menu-icon"></i><span class="nav-text"> Class
                                    Position</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href=" ../class_position/validate_class_postion.php"> Setup Class Position</a>
                                </li>
                                <li><a href="../class_position/class_position_print.php">Print Class
                                        Position</a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-numeric text-info menu-icon"></i><span class="nav-text"> Subject
                                    Position</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href="../subject_position/validate_subject_position.php">Setup Subject
                                        Position</a>
                                </li>
                                <li><a href="../subject_position/sub_position_print.php">Print Subject
                                        Position</a></li>
                            </ul>
                        </li>
                        <?php
                        if ($role != "Staff") {
                            echo '<li class="nav-label">Mangage Users</li>
                            <li>
                                <a class="" href="../user/user.php" aria-expanded="false">
                                    <i class="icon-user text-info"></i><span class="nav-text"> Users</span>
                                </a>

                            </li>';
                            } else {
                            echo '';
                            }

                        ?>
                        <li class="nav-label"> Logout</li>
                        <li>
                            <a onclick="log();" class="cursor " aria-expanded="false">
                                <i class="mdi mdi-logout text-warning"></i><span class="nav-text"> Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!--**********************************
            Sidebar end
        ***********************************-->

            <!--**********************************
            Content body start
        ***********************************-->
            <div class="content-body">
                <div class="container-fluid mt-3">
                    <div class="row">
                        <div class="col-lg-3 col-sm-3">
                            <div class="card gradient-1">
                                <div class="card-body">
                                    <?php
                                    ($result = mysqli_query($con, 'SELECT * FROM teachers WHERE active="Yes"')) or
                                        die(mysqli_error($con));

                                    $row1 = mysqli_num_rows($result);
                                    ?>
                                    <h3 class="card-title text-white"><?php if (
                                        $row1 <= 1
                                    ) {
                                        echo 'Teacher';
                                        } else {
                                        echo 'Teachers';
                                        } ?> </h3>
                                    <div class="d-inline-block">
                                        <h2 class="text-white"><?php echo $row1; ?></h2>

                                    </div>
                                    <span class="float-right display-5 opacity-5"><i
                                            class="mdi mdi-account-box"></i></span>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3">
                            <div class="card gradient-8">
                                <div class="card-body">
                                    <?php
                                    ($result = mysqli_query($con, 'SELECT * FROM students')) or
                                        die(mysqli_error($con));

                                    $row2 = mysqli_num_rows($result);
                                    ?>
                                    <h3 class="card-title text-white"><?php if (
                                        $row2 <= 1
                                    ) {
                                        echo 'Student';
                                        } else {
                                        echo 'Students';
                                        } ?> </h3>
                                    <div class="d-inline-block">
                                        <h2 class="text-white"><?php echo $row2; ?></h2>

                                    </div>
                                    <span class="float-right display-5 opacity-5"><i class="fa fa-users"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3">
                            <div class="card gradient-4">
                                <div class="card-body">
                                    <?php
                                    ($result = mysqli_query($con, 'SELECT * FROM subject')) or
                                        die(mysqli_error($con));

                                    $row2 = mysqli_num_rows($result);
                                    ?>
                                    <h3 class="card-title text-white"><?php if (
                                        $row2 <= 1
                                    ) {
                                        echo 'Subject';
                                        } else {
                                        echo 'Subjects';
                                        } ?> </h3>
                                    <div class="d-inline-block">
                                        <h2 class="text-white"><?php echo $row2; ?></h2>

                                    </div>
                                    <span class="float-right display-5 opacity-5"><i class="icon-lg mdi mdi-book-open-page-variant
 "></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3">
                            <div class="card gradient-6">
                                <div class="card-body">
                                    <?php
                                    ($result = mysqli_query($con, 'SELECT * FROM session')) or
                                        die(mysqli_error($con));

                                    $row2 = mysqli_num_rows($result);
                                    ?>
                                    <h3 class="card-title text-white"><?php if (
                                        $row2 <= 1
                                    ) {
                                        echo 'Session';
                                        } else {
                                        echo 'Sessions';
                                        } ?> </h3>
                                    <div class="d-inline-block">
                                        <h2 class="text-white"><?php echo $row2; ?></h2>

                                    </div>
                                    <span class="float-right display-5 opacity-5"><i
                                            class="icon-lg mdi mdi-clipboard-text"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row ">
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Student Admission Summary</h4>
                                    <div id="morris-bar-chart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-body appearance" style="overflow:hidden;height:430px;">

                                    <div class="card-title text-right mb-4 mt-3 ">


                                        <?php

                                        if ($role != "Staff") {
                                            echo ' <a href="../dashboard/login_history.php"
                                            class="btn btn-md gradient-7 shadow-lg border-0 rounded">View All</a>';
                                            } else {
                                            echo '<a href="" class="mb-5 mt-5" > &nbsp &nbsp &nbsp </a>';
                                            }
                                        ?>
                                        <h4 class="text-left fw-600 text-gray-800 prev"> Previous Login History </h4>
                                    </div>

                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'SELECT * FROM `login_history` ORDER BY `id` DESC'
                                    )
                                    ) or die(mysqli_error($con));
                                    $get = mysqli_num_rows($query);
                                    if ($get > 0) {
                                        while (
                                            $rows = mysqli_fetch_array($query)
                                        ) {
                                            ?>
                                            <div class="mt-4 row log_group shadow ">
                                                <div class="" style="width:10px">
                                                </div>
                                                <div class="col text-center">
                                                    </span> <img src="../user/uploads/<?php echo $rows['image_url']; ?>"
                                                        class="img-login ">
                                                    <?php
                                                    if ($rows['status'] == "logout") {
                                                        echo ' <span class="passive_check">';
                                                        } else {
                                                        echo '<span class="active_check ">';
                                                        }
                                                    ?>
                                                </div>
                                                <div class="col same text-center border-left-primary">
                                                    <h5 class=" text-center"><?php
                                                    echo $rows['user_name'];
                                                    ?></h5>
                                                </div>
                                                <div class="col same border-left-primary">
                                                    <h5 class="text-center">
                                                        <?php
                                                        if ($rows['status'] == "login") {
                                                            echo " Active";
                                                            } else {
                                                            echo " Offline";
                                                            }

                                                        ?>


                                                        <h5>
                                                </div>
                                            </div>

                                            <?php
                                            }

                                        } else {
                                        echo ' <div class="shadow-lg rounded p-5 gradient-4">
                                    <p class="text-lg text-white mt-3  fw-600 text-center">No Record.
                                     <span class="float-right display-5 opacity-5"><i
                                            class="fa fa-exclamation-circle"></i></span>
                                    </p>
                                  </div> ';
                                        } ?>


                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body pb-0 d-flex justify-content-between">
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div class="w-100 mr-2">
                                                    <h6>Junior Secondary School</h6>
                                                    <div class="progress" style="height: 6px">

                                                        <div class="progress-bar bg-danger" style="width:<?php
                                                        ($query_stud1 = mysqli_query(
                                                            $con,
                                                            "SELECT * FROM `students` WHERE class LIKE '%JSS%'"
                                                        )
                                                        ) or die(mysqli_error($con));
                                                        $totalJuniorStudents = mysqli_num_rows($query_stud1);
                                                        if ($totalJuniorStudents <= 25 && $totalJuniorStudents >= 12) {
                                                            echo "2";
                                                            } elseif ($totalJuniorStudents <= 39 && $totalJuniorStudents >= 26) {
                                                            echo "9";
                                                            } elseif ($totalJuniorStudents <= 48 && $totalJuniorStudents >= 40) {
                                                            echo "14";
                                                            } elseif ($totalJuniorStudents <= 69 && $totalJuniorStudents >= 50) {
                                                            echo "20";
                                                            } elseif ($totalJuniorStudents <= 79 && $totalJuniorStudents >= 70) {
                                                            echo "27";
                                                            } elseif ($totalJuniorStudents <= 99 && $totalJuniorStudents >= 80) {
                                                            echo "36";
                                                            } elseif ($totalJuniorStudents <= 159 && $totalJuniorStudents >= 100) {
                                                            echo "40";
                                                            } elseif ($totalJuniorStudents <= 250 && $totalJuniorStudents >= 160) {
                                                            echo "48";
                                                            } elseif ($totalJuniorStudents <= 300 && $totalJuniorStudents >= 251) {
                                                            echo "50";
                                                            } elseif ($totalJuniorStudents <= 400 && $totalJuniorStudents >= 301) {
                                                            echo "55";
                                                            } elseif ($totalJuniorStudents <= 500 && $totalJuniorStudents >= 401) {
                                                            echo "60";
                                                            } elseif ($totalJuniorStudents <= 600 && $totalJuniorStudents >= 501) {
                                                            echo "65";
                                                            } elseif ($totalJuniorStudents <= 700 && $totalJuniorStudents >= 601) {
                                                            echo "70";
                                                            } elseif ($totalJuniorStudents <= 800 && $totalJuniorStudents >= 701) {
                                                            echo "75";
                                                            } elseif ($totalJuniorStudents <= 900 && $totalJuniorStudents >= 801) {
                                                            echo "80";
                                                            } elseif ($totalJuniorStudents <= 1000 && $totalJuniorStudents >= 901) {
                                                            echo "85";
                                                            } elseif ($totalJuniorStudents <= 1501 && $totalJuniorStudents >= 1001) {
                                                            echo "90";
                                                            } elseif ($totalJuniorStudents <= 2000 && $totalJuniorStudents >= 1501) {
                                                            echo "95";
                                                            } else if ($totalJuniorStudents > 2000) {
                                                            echo "100";
                                                            }
                                                              
                                                        ?>%"></div>
                                                    </div>
                                                </div>

                                                <div class="ml-2 w-100">
                                                    <h6>Senior Secondary School</h6>
                                                    <div class="progress" style="height: 6px">
                                                        <div class="progress" style="height: 6px">
                                                            <?php


                                                            ($query_stud2 = mysqli_query(
                                                                $con,
                                                                "SELECT * FROM `students` WHERE class LIKE '%SSS%'"
                                                            )
                                                            ) or die(mysqli_error($con));
                                                            $totalSeniorStudents = mysqli_num_rows($query_stud2);
                                                            ?>
                                                            <div class="progress-bar bg-danger" style="width:<?php
                                                            ($query_stud1 = mysqli_query(
                                                                $con,
                                                                "SELECT * FROM `students` WHERE class LIKE '%JSS%'"
                                                            )
                                                            ) or die(mysqli_error($con));
                                                            $totalJuniorStudents = mysqli_num_rows($query_stud1);
                                                            if ($totalJuniorStudents <= 25 && $totalJuniorStudents >= 12) {
                                                                echo "2";
                                                                } elseif ($totalSeniorStudents <= 39 && $totalSeniorStudents >= 26) {
                                                                echo "9";
                                                                } elseif ($totalSeniorStudents <= 48 && $totalSeniorStudents >= 40) {
                                                                echo "14";
                                                                } elseif ($totalSeniorStudents <= 69 && $totalSeniorStudents >= 50) {
                                                                echo "20";
                                                                } elseif ($totalSeniorStudents <= 79 && $totalSeniorStudents >= 70) {
                                                                echo "27";
                                                                } elseif ($totalSeniorStudents <= 99 && $totalSeniorStudents >= 80) {
                                                                echo "36";
                                                                } elseif ($totalSeniorStudents <= 159 && $totalSeniorStudents >= 100) {
                                                                echo "40";
                                                                } elseif ($totalSeniorStudents <= 250 && $totalSeniorStudents >= 160) {
                                                                echo "48";
                                                                } elseif ($totalSeniorStudents <= 300 && $totalSeniorStudents >= 251) {
                                                                echo "50";
                                                                } elseif ($totalSeniorStudents <= 400 && $totalSeniorStudents >= 301) {
                                                                echo "55";
                                                                } elseif ($totalSeniorStudents <= 500 && $totalSeniorStudents >= 401) {
                                                                echo "60";
                                                                } elseif ($totalSeniorStudents <= 600 && $totalSeniorStudents >= 501) {
                                                                echo "65";
                                                                } elseif ($totalSeniorStudents <= 700 && $totalSeniorStudents >= 601) {
                                                                echo "70";
                                                                } elseif ($totalSeniorStudents <= 800 && $totalSeniorStudents >= 701) {
                                                                echo "75";
                                                                } elseif ($totalSeniorStudents <= 900 && $totalSeniorStudents >= 801) {
                                                                echo "80";
                                                                } elseif ($totalSeniorStudents <= 1000 && $totalSeniorStudents >= 901) {
                                                                echo "85";
                                                                } elseif ($totalSeniorStudents <= 1501 && $totalSeniorStudents >= 1001) {
                                                                echo "90";
                                                                } elseif ($totalSeniorStudents <= 2000 && $totalSeniorStudents >= 1501) {
                                                                echo "95";
                                                                } else if ($totalSeniorStudents > 2000) {
                                                                echo "100";
                                                                }
                                                                
                                                            ?>%"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-none">
                            <div class="card">
                                <div id="world-map" ></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- #/ container -->
            </div>
        </div>

        <!--**********************************
            Content body end
        ***********************************-->
        <!--**********************************
            Footer start
        ***********************************-->
        <?php include '../dashboard/footer.php'; ?>
        <?php include '../dashboard/greeting.php'; ?>