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
        $row      = mysqli_fetch_array($query_run);
        $newDate1 = $row['date_of_birth'];
        $newDate  = date("d-m-Y ", strtotime($newDate1));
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
                    clear: both;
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

                .signature {
                    height: 200px;
                    width: 200px;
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

                .Scroll-up:active {
                    transform: scale(0.9);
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

                    h3>.text-warning {
                        color: black;
                    }

                    .Scroll-up,
                    .Scroll-down {
                        display: none;
                    }
                }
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
                            <div class="col stud p-md-0">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0)">View Student Information
                                        </a></li>
                                </ol>
                            </div>
                        </div>
                        <!-- row -->
                        <div class="container-fluid">
                            <div class="row justify-content-center mb-3">
                                <div class="col text-center">
                                    <a href="../admission_portal/student_info.php"
                                        class="btn btn-primary m-3 btn-lg stud shadow-lg"> <i class="fa fa-arrow-left"
                                            aria-hidden="true"></i> View Student List</a>
                                </div>
                                <div class="col text-center">
                                    <a class="btn btn-dark m-3 btn-lg shadow-lg print" href onclick="window.print()"> <i
                                            class="fa fa-print" aria-hidden="true"></i> Print</a>
                                </div>
                                <div class="col text-center">
                                    <a href="../admission_portal/prev_result.php?id=<?= $row['id']; ?>"
                                        class="btn btn-lg text-right  m-3 stud btn-info">View Student previous Result <i
                                            class="fa fa-arrow-right " aria-hidden="true"></i></a>
                                </div>
                            </div>
                            <div class="col-12">
                                <img class="image2" src="../admission_portal/uploads/<?= $row['picture']; ?> ">
                                <img src="../images/pngwing.com.png" class="image1" alt="">
                                <div class="">
                                    <h1 class="  text-center">REALITY HIGH SCHOOL </h1>
                                    <h3 class="text-center mt-2">Admission Information</h3>
                                </div>
                                <div class="form-validation">
                                    <button class="btn btn-lg Scroll-up btn-secondary" id="btn1" title="Scroll back to top"> <i
                                            class="fa fa-arrow-up " aria-hidden="true"></i> </button>
                                    <button class="btn btn-lg Scroll-down btn-secondary" title="Scroll back to bottom"> <i
                                            class="fa fa-arrow-down " aria-hidden="true"></i> </button>
                                    <h2 class="text-center mb-4">Section A</h2>
                                    <p class="text-center d-none p-2 text-white text-lg bg-danger" id="error"> This
                                        Student name is Already in School Register </p>
                                    <div class="form-group row">

                                        <div class="col-4 text-center">

                                            <label class="col-form-label  text-gray-800 fw-600 ">Fullname</label>
                                            <h4> <?= $row['fullname']; ?></h4>
                                        </div>
                                        <div class="col-2 text-center text-gray-800 fw-600">
                                            <label class="col-form-label ">Age</label>
                                            <h4> <?= $row['age']; ?></h4>
                                        </div>
                                        <div class="col-3 text-center">

                                            <label class="col-form-label text-center text-gray-800 fw-600">Date of
                                                Birth</label>
                                            <h4 class=""> <?= $newDate ?></h4>
                                        </div>

                                        <div class="col-2 text-center  ">

                                            <label class="col-form-label  text-gray-800 fw-600 ">Gender</label>
                                            <h4> <?= $row['gender']; ?></h4>
                                        </div>


                                    </div>
                                    <div class="form-group row pt-3">
                                        <div class="col-3 text-center">

                                            <label class="col-form-label text-gray-800 fw-600">State Of Orign
                                            </label>
                                            <h4> <?= $row['state_of_origin']; ?></h4>
                                        </div>
                                        <div class="col-3 text-center ">
                                            <label class="text-gray-800 col-form-label fw-600" for="">Local
                                                Government Area </label>
                                            <h4> <?= $row['lga']; ?></h4>
                                            </select>
                                        </div>
                                        <div class="col-3 text-center ">
                                            <label class="text-gray-800 col-form-label fw-600" for="">Nationality
                                            </label>
                                            <h4> <?= $row['nationality']; ?></h4>
                                        </div>
                                        <div class="col-2 text-center ">
                                            <label class="text-gray-800 col-form-label fw-600" for="">Religion
                                            </label>
                                            <h4> <?= $row['religion']; ?></h4>
                                        </div>
                                    </div>
                                    <h5 class="text-center text-danger  text-lg"> * School Attended Last</h5>
                                    <div class="form-group row">

                                        <div class="col-4 text-center">
                                            <label class="col-form-label  text-gray-800 fw-600 ">Name of
                                                School</label>
                                            <h4> <?= $row['name_of_school']; ?></h4>
                                        </div>
                                        <div class="col-5 text-center">
                                            <label class="col-form-label  text-gray-800 fw-600 ">Address</label>
                                            <h4> <?= $row['school_address']; ?></h4>
                                        </div>
                                        <div class="col-2 text-center">
                                            <label class="col-form-label  text-gray-800 fw-600 ">Present
                                                Class</label>
                                            <h4> <?= $row['present_class']; ?></h4>
                                        </div>


                                    </div>

                                    <h5 class="text-center text-danger  text-lg"> * Into What Class are you seeking
                                        Admission</h5>

                                    <div class="form-group row text-center justify-content-center">

                                        <h4> <?= $row['class_seeking']; ?></h4>
                                    </div>
                                </div>

                                <h2 class="text-center mb-3 mt-5">Section B</h2>
                                <h5 class="text-center text-danger  text-lg"> * Parent / Guardian's Information
                                </h5>
                                <div class="form-group row">
                                    <div class="col-5 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Parent / Guardian's
                                            Name in Full</label>
                                        <h4> <?= $row['parent_name']; ?></h4>
                                    </div>
                                    <div class="col-4 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Home
                                            Address</label>
                                        <h4> <?= $row['home_address']; ?></h4>
                                    </div>
                                    <div class="col-2 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Telephone
                                            Number</label>
                                        <h4> <?= $row['telephone']; ?> </h4>
                                    </div>


                                </div>

                                <div class="form-group row">
                                    <div class="col-4 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Father's
                                            Occupation</label>
                                        <h4> <?= $row['father_occupation']; ?></h4>
                                    </div>
                                    <div class="col-4 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Mother's
                                            Occupation</label>
                                        <h4> <?= $row['mother_occupation']; ?></h4>
                                    </div>
                                    <div class="col-3 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Guardian's
                                            Occupation</label>
                                        <h4> <?= $row['guardian_occupation']; ?></h4>
                                    </div>

                                </div>

                                <h5 class="text-center text-danger  text-lg"> * Does your Child / Ward have any
                                    peculiar sickness</h5>

                                <div class="form-group row">
                                    <div class="col-3 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 "> <span class="text-danger">If
                                                Yes/No state here</span> </label>
                                        <h4> <?= $row['sickness']; ?></h4>
                                    </div>
                                    <div class="col-8 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Method Of
                                            sickness</label>
                                        <h4> <?= $row['method_sickness']; ?></h4>
                                    </div>
                                </div>
                                <h2 class="text-center mb-3 mt-5">Attestation</h2>

                                <div class="text-wrap mb-5">
                                    <h3 class="text-center text-warning">I <span><?= $row['attestation_name']; ?></span> on
                                        behalf
                                        of my child certify that
                                        the information given above is correct and true.</h3>
                                </div>
                                <div class="form-group text-right row">
                                    <div class="col-6 text-center">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Date </label>
                                        <?php
                                        $newDate1 = $row['date_attestation'];
                                        $newDate  = date("d-m-Y ", strtotime($newDate1));
                                        ?>
                                        <h4> <?= $newDate ?> </h4>
                                    </div>
                                    <div class="col-6 ">
                                        <label class="col-form-label  text-gray-800 fw-600 ">Parent's / Guardian
                                            Signature </label> <br>
                                        <img class="signature"
                                            src="../admission_portal/parent_signature/<?= $row['signature']; ?> ">

                                    </div>





                                </div>






                            </div>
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