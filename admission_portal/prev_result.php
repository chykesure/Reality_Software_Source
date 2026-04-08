<?php
include('../db/dbcon.php');

session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];


if (isset($_GET['id'])) {
    $student_id = mysqli_real_escape_string($con, $_GET['id']);
    $query      = "SELECT* FROM admission_portal WHERE id='$student_id'  ";
    $query_run  = mysqli_query($con, $query);
    if (mysqli_num_rows($query_run) > 0) {
        $row = mysqli_fetch_array($query_run);
        ?>
        <!DOCTYPE html>
        <html lang="en">

            <head>
                <meta charset="utf-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width,initial-scale=1">
                <title>REALITY HIGH SCHOOL </title>
                <!-- Favicon icon -->
                <link rel="icon" type="image/png" sizes="16x16" href="../images/pngwing.com.png">
                <!-- Custom Stylesheet -->
                <link href="../css/style.css" rel="stylesheet">

            </head>
            <style>
                .row {
                    display: flex;
                    flex-wrap: wrap;
                    margin-right: 15px;
                    padding-left: 70px;
                    margin-left: 60px;
                }

                .form-validation {
                    clear: both;
                }

                .attest {

                    outline: none;
                    border: 1px solid #ced4da;

                }

                .image2 {
                    width: 200px;
                    float: right;
                    object-fit: cover;
                }

                .image1 {
                    width: 200px;
                    float: left;
                    object-fit: cover;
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

                .image {
                    height: 1000px;
                    width: 100%;
                    object-fit: contain;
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

                .name {
                    text-transform: uppercase;
                }

                .Scroll-up:active {
                    transform: scale(0.9);
                }

                @media print {
                    .header-right {
                        display: none;
                    }

                    .header {
                        display: none;
                    }

                    .print {
                        display: none;
                    }

                    .stud {
                        display: none;
                    }

                    .helo {
                        display: none;
                    }

                    .footer {
                        display: none;
                    }
                }

                /* .user_image {
                                                z-index: 1;
                                                object-fit: cover;
                                                width: 100px;
                                            }
                                             .profile_pic {
                                                width: 300px;
                                                height: 250px;
                                                border-radius: 10%;
                                                cursor: pointer;
                                                object-fit: cover;
                                                box-shadow: 0 10px 30px rgba(0, 0, 0, .20);
                                            }
                                               @media screen and(max-width:769px) {
                                                .profile_pic {
                                                    width: 120px;
                                                    height: 50px;
                                                }
                                            } */
            </style>

            <body>

                <!--*******************
        Preloader start
    ********************-->
                <div id="preloader">
                    <div class="loader">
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
                <div id="main-wrapper" class="show menu-toggle">

                    <div class="header">
                        <div class="header-content clearfix">
                            <div class="header-left">
                                <a href="../admission_portal/view_studentInfo.php?id=<?= $row['id']; ?>"
                                    class="btn text-lg text-white stud  m-3 btn-rounded btn-secondary"> <span
                                        class="btn-icon-left"><i
                                            class="fa fa-arrow-left text-lg text-dark   color-secondary"></i> </span> Student
                                    Information</a>
                                <button onclick="log();" type="button"
                                    class="btn stud text-lg text-white  m-3 btn-rounded btn-secondary"><span
                                        class="btn-icon-left"><i class="fa fa-sign-out text-lg text-dark   color-secondary"></i>
                                    </span>Logout</button>




                            </div>

                            <div class="header-right">
                                <ul class="clearfix">
                                    <li class="icons dropdown">
                                        <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                            <span class="activity active"></span>
                                            <span class="word">

                                                <?php
                                                $res = mysqli_query($con, "SELECT * FROM login WHERE email='$name'") or die(mysqli_error($con));
                                                $rowed = mysqli_fetch_array($res);
                                                echo $rowed['Username'];
                                                ?>
                                            </span>

                                            <img src="../user/uploads/<?php echo $rowed['image_url']; ?>" class="user_image"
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

                    <div class="content-body">

                        <div class="row page-titles mx-0">

                            <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                <h4 class="activity active"></span>



                            </div>
                            <div class="col helo p-md-0">
                                <ol class="breadcrumb">

                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0)"> Previous School Result</a>
                                    </li>
                                </ol>
                            </div>
                        </div>
                        <!-- row -->


                        <a class="btn btn-dark  btn-lg m-3 btn-lg shadow-lg print" href onclick="window.print()"> <i
                                class="fa fa-print" aria-hidden="true"></i> Print</a>

                        <div class="container-fluid ">
                            <h2 class=" name text-center"><?= $row['fullname']; ?> Previous School Result</h2>
                            <div class="row justify-content-center">





                            </div>
                            <div class="row justify-content-center align-items-center">
                                <img class="image" src="../admission_portal/result_uploads/<?= $row['prev_result']; ?> ">
                            </div>
                        </div>
                    </div>
                    <!-- #/ container -->
                </div>
                <!--**********************************
            Content body end
        ***********************************-->


                <!--**********************************
            Footer start
        ***********************************-->
                <div class="footer">
                    <div class="copyright">
                        <p>Copyright &copy; Designed & Developed by <a href="javascript:void()">Chyke IT Institute </a> 2023</p>
                    </div>
                </div>
                </div>
                <!--**********************************
            Footer end
        ***********************************-->
                </div>
            <?php }
    } ?>
        <!--**********************************
        Main wrapper end
    ***********************************-->

        <!--**********************************
        Scripts
    ***********************************-->
        <script src="../plugins/common/common.min.js"></script>
        <script src="../js/custom.min.js"></script>
        <script src="../js/settings.js"></script>
        <script src="../js/jquery-3.6.1.min.js"></script>
        <script src="../js/sweetalert.min.js"></script>
        <script src="../js/gleek.js"></script>
        <script src="../js/styleSwitcher.js"></script>
        <script src="../state/js/lga.min.js"></script>
        <script src="../admission_portal/portal.js"></script>
        <script src="../plugins/validation/jquery.validate.min.js"></script>
        <script src="../plugins/validation/jquery.validate-init.js"></script>

    </body>

</html>