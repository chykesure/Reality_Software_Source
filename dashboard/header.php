<?php

session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];
error_reporting(0);
$res = mysqli_query($con, "SELECT * FROM login WHERE email='$name'") or die(mysqli_error($con));

$row  = mysqli_fetch_array($res);
$role = $row['role'];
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

            #sample_d_length select,
            #example_length select {
                border: 1px solid #787e87;
                border-radius: 8px;

                padding: 5px;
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

            .scroll-up-btn {
                position: fixed;
                height: 45px;
                width: 42px;
                background: crimson;
                right: 30px;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
                bottom: 30px;
                line-height: 45px;
                text-align: center;
                color: white;
                cursor: pointer;
                z-index: 9999;
                font-size: 30px;
                border-radius: 6px;
                opacity: 0;
                pointer-events: none;
                transition: all 0.3s ease;
            }

            .scroll-up-btn:active {
                transform: scale(1.1);
            }

            .scroll-up-btn.show {
                bottom: 30px;
                opacity: 1;
                pointer-events: auto;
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

            .checkbox-grey {
                background: red;
                color: red;

            }

            #show {
                cursor: pointer;
            }

            #show1 {
                cursor: pointer;
            }

            .profile_pic {
                width: 300px;
                height: 250px;
                border-radius: 10%;
                cursor: pointer;
                object-fit: cover;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .20);
            }

            #display_image {
                width: 300px;
                height: 250px;
                background-position: center;
                background-size: cover;
                background-position: 50% 50%;
                border-radius: 10%;
                background-repeat: no-repeat;
                cursor: pointer;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .20);
            }

            .dt-buttons {
                padding: 30px;
            }

            @media print {
                html {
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

            #response li {
                background: #dedcdc;
            }

            #response ul {
                z-index: 1000;
                position: absolute;
                min-width: 93%;
                max-height: 20vh;
                padding: 2%;
                background: #eee;
                overflow-x: hidden;
            }

            .user_image {
                z-index: 1;
                object-fit: cover;
                width: 100px;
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
                max-height: 30px;
            }

            #response ul li:hover {
                background-color: #525f65;
                color: #eee;
                transition: 200ms ease-in-out;
            }

            @media screen and(max-width:769px) {
                .profile_pic {
                    width: 120px;
                    height: 50px;
                }
            }
        </style>
        <!--*******************
        Preloader start
    ********************-->
        <!-- <div id="preloader">
            <div class="loader">
                <h3 class="load" >Loading...</h3>
                <svg class="circular" viewBox="25 25 50 50">
                    <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
                </svg>
            </div>
        </div> -->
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
                                style="width: 70px; height:70px ;" class="mb-5" alt=""></span>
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
                                        height="70px" width="40px" alt="">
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

                        <li class="nav-label">Exams and Record</li>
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
                                <i class="mdi mdi-clipboard-text text-warning menu-icon"></i><span
                                    class="nav-text">Class</span>
                            </a>

                        </li>

                        <li>
                            <a class="" href="../session/session_list.php" aria-expanded="false">
                                <i class="mdi mdi-clipboard-outline text-danger menu-icon"></i><span
                                    class="nav-text">Sessions</span>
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
                                <i class="mdi mdi-chart-bar text-info menu-icon"></i><span class="nav-text">Class
                                    Position</span>
                            </a>
                            <ul aria-expanded="false">
                                <li><a href=" ../class_position/validate_class_postion.php">Setup Class Position</a>
                                </li>

                                <li><a href="../class_position/class_position_print.php">Print Class
                                        Position</a></li>
                            </ul>
                        </li>

                        <li>
                            <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                                <i class="mdi mdi-numeric text-info menu-icon"></i><span class="nav-text">Subject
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
                                <i class="mdi mdi-logout-variant text-warning"></i><span class="nav-text"> Logout</span>
                            </a>

                        </li>
                    </ul>
                </div>
            </div>