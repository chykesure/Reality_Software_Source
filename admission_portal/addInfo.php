<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];

// Calculate the next registration number
$query = mysqli_query($con, "SELECT MAX(id) as max_id FROM students");
$row   = mysqli_fetch_assoc($query);
$maxId = $row['max_id'];
$num   = $maxId ? $maxId + 1 : 1;
// Get the active session
$sessionQuery = mysqli_query($con, "SELECT * FROM session WHERE active = 'Yes' ORDER BY id DESC");
$sessionRow   = mysqli_fetch_array($sessionQuery);
$sess         = $sessionRow['session_one'] . "-" . $sessionRow['session_two'];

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
        .attest {
            background: none;
            outline: none;
            border: 1px solid #ced4da;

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

                        <button onclick="log();" type="button"
                            class="btn text-lg text-white  m-3 btn-rounded btn-secondary"><span class="btn-icon-left"><i
                                    class="fa fa-sign-out text-lg text-dark   color-secondary"></i>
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

            <div class="content-body">

                <div class="row page-titles mx-0">

                    <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                        <h4 class="activity active"></span>



                    </div>
                    <div class="col p-md-0">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Register Student</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->

                <div class="container-fluid">
                    <div class="row justify-content-center">

                        <div>

                            <a href="../admission_portal/student_info.php"
                                class="btn btn-primary m-3 btn-lg shadow-lg">View Student List</a>
                        </div>
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-validation">
                                        <button class="btn btn-lg Scroll-up btn-secondary" id="btn1"
                                            title="Scroll back to top"> <i class="fa fa-arrow-up "
                                                aria-hidden="true"></i> </button>
                                        <button class="btn btn-lg Scroll-down btn-secondary"
                                            title="Scroll back to bottom"> <i class="fa fa-arrow-down "
                                                aria-hidden="true"></i> </button>
                                        <form enctype="multipart/form-data" action="../admission_portal/save_info.php"
                                            method="post">
                                            <h2 class="text-center mb-4">Section A</h2>
                                            <p class="text-center d-none p-2 text-white text-lg bg-danger" id="error">
                                                This
                                                Student name is Already in School Register </p>
                                            <div class="form-group row">
                                                <div class="col-lg-4 text-center">
                                                    <input type="text" hidden readonly name="reg_no"
                                                        value="<?php echo 'RHS-' . $num . "-" . $sess ?>"
                                                        class="form-control  text-center">
                                                    <label
                                                        class="col-form-label  text-gray-800 fw-600 ">Fullname</label>
                                                    <input required class="form-control" name="fname" id="fname"
                                                        type="text">
                                                </div>
                                                <div class="col-lg-2 text-center text-gray-800 fw-600">
                                                    <label class="col-form-label ">Age</label>
                                                    <input required class="form-control text-center num" name="age"
                                                        type="number">
                                                </div>
                                                <div class="col-lg-3 text-center">

                                                    <label class="col-form-label text-center text-gray-800 fw-600">Date
                                                        of
                                                        Birth</label>
                                                    <input required type="date" class="form-control" id="val-username"
                                                        name="dob" placeholder="Enter a username..">
                                                </div>

                                                <div class="col-lg-2 text-center  ">

                                                    <label class="col-form-label  text-gray-800 fw-600 ">Gender</label>
                                                    <select required name="gender" class="form-control" id="">
                                                        <option value="" selected disabled>-Select-</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row pt-3">
                                                <div class="col-lg-3 text-center">

                                                    <label class="col-form-label text-gray-800 fw-600">State Of Orign
                                                    </label>
                                                    <?php include '../state/state_list.php'; ?>

                                                </div>
                                                <div class="col-lg-3 text-center ">
                                                    <label class="text-gray-800 col-form-label fw-600" for="">Local
                                                        Government Area </label>
                                                    <select required name="lga" id="lga"
                                                        class="form-control  select-lga">
                                                    </select>
                                                </div>
                                                <div class="col-lg-3 text-center ">
                                                    <label class="text-gray-800 col-form-label fw-600"
                                                        for="">Nationality
                                                    </label>

                                                    <input required type="text" class="form-control"
                                                        id="autocomplete-input" name="nation" list="autocomplete-list">
                                                    <datalist id="autocomplete-list"></datalist>
                                                </div>
                                                <div class="col-lg-2 text-center ">
                                                    <label class="text-gray-800 col-form-label fw-600" for="">Religion
                                                    </label>
                                                    <select required name="religion" class="form-control">
                                                        <option value="" selected disabled>- Select -</option>
                                                        <option value="Christianity">Christianity</option>
                                                        <option value="Islam">Islam</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <h5 class="text-center text-danger  text-lg"> * School Attended Last</h5>
                                            <div class="form-group row">

                                                <div class="col-lg-4 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Name of
                                                        School</label>
                                                    <input required name="school_prev" class="form-control" type="text">
                                                </div>
                                                <div class="col-lg-5 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Address</label>
                                                    <input required name="address_prev" class="form-control"
                                                        type="text">
                                                </div>
                                                <div class="col-lg-2 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Present
                                                        Class</label>
                                                    <select required class="form-control" name="prev_class" id="">
                                                        <option value="" selected disabled>-Select-</option>

                                                        <option value="JSS1">JSS1</option>
                                                        <option value="JSS2">JSS2</option>
                                                        <option value="JSS3">JSS3</option>
                                                        <option value="SSS1">SSS1</option>
                                                        <option value="SSS2">SSS2</option>
                                                        <option value="SSS3">SSS3</option>
                                                    </select>
                                                </div>


                                            </div>

                                            <h5 class="text-center text-danger  text-lg"> * Into What Class are you
                                                seeking
                                                Admission</h5>

                                            <div class="form-group row text-center justify-content-center">

                                                <div class="col-lg-4 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Class seeking
                                                    </label>
                                                    <select required class="form-control " name="add_class" id="">
                                                        <option value="" selected disabled>-Select-</option>
                                                        <option value="JSS1">JSS1</option>
                                                        <option value="JSS2">JSS2</option>
                                                        <option value="JSS3">JSS3</option>
                                                        <option value="SSS1">SSS1</option>
                                                        <option value="SSS2">SSS2</option>
                                                        <option value="SSS3">SSS3</option>
                                                    </select>
                                                </div>

                                                <div class="col-lg-4 text-center">
                                                    <label
                                                        class="col-form-label  text-gray-800 fw-600 ">Department</label>
                                                    <select name="department" class="form-control " id="">

                                                        <option value="" disabled selected>-Select-</option>
                                                        <option value="Science">Science</option>
                                                        <option value="Art">Art</option>
                                                        <option value="Commerce">Commerce</option>
                                                        <option value="None">None</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <h5 class="text-center mt-5 ">Class Obtained <span
                                                    class="text-danger text-nm">* This is for setting up a class for the
                                                    student</span> </h5>
                                            <div class="form-group row justify-content-center">
                                                <div class="col-lg-4 text-center">
                                                    <select required name="class_obtained" class="form-control" id="">

                                                        <option value="" disabled selected>-Select-</option>
                                                        <?php ($query3 = mysqli_query(
                                                            $con,
                                                            'select * from class order by title asc '
                                                        )
                                                        ) or die(mysqli_error($con));
                                                        while ($rows = mysqli_fetch_array($query3)) {
                                                            ?>
                                                            <option value="<?php echo $rows['title']; ?>"><?php
                                                               echo $rows['title']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <h2 class="text-center mb-3 mt-5">Section B</h2>
                                            <h5 class="text-center text-danger  text-lg"> * Parent / Guardian's
                                                Information
                                            </h5>
                                            <div class="form-group row">
                                                <div class="col-lg-5 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Parent /
                                                        Guardian's
                                                        Name in Full</label>
                                                    <input required class="form-control" name="parent_name" type="text">
                                                </div>
                                                <div class="col-lg-4 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Home
                                                        Address</label>
                                                    <input required class="form-control" name="address" type="text">
                                                </div>
                                                <div class="col-lg-2 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Telephone
                                                        Number</label>
                                                    <input required class="form-control" name="tel" type="text">
                                                </div>


                                            </div>

                                            <div class="form-group row">
                                                <div class="col-lg-4 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Father's
                                                        Occupation</label>
                                                    <input required class="form-control" name="pap" type="text">
                                                </div>
                                                <div class="col-lg-4 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Mother's
                                                        Occupation</label>
                                                    <input required class="form-control" name="mom" type="text">
                                                </div>
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Guardian's
                                                        Occupation</label>
                                                    <input required class="form-control" name="guard" type="text">
                                                </div>

                                            </div>

                                            <h5 class="text-center text-danger  text-lg"> * Does your Child / Ward have
                                                any
                                                peculiar sickness</h5>

                                            <div class="form-group row">
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 "> <span
                                                            class="text-danger">If Yes/No state here</span> </label>
                                                    <select required class="form-control" name="sick_check"
                                                        id="sick_check">
                                                        <option value="" selected disabled>-Select-</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-8 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Method Of
                                                        sickness</label>
                                                    <input type="text" id="sick_method" name="method_sick"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <h2 class="text-center mb-3 mt-5">Attestation</h2>

                                            <div class="text-wrap mb-5">
                                                <h3 class="text-center text-warning">I <input required type="text"
                                                        name="attest_name" class=" attest text-warning "> on behalf of
                                                    my child certify that
                                                    the information given above is correct and true.</h3>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Date </label>
                                                    <input required type="date" name="attest_date" class="form-control">
                                                </div>
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Picture</label>
                                                    <input required type="file" name="picture" class="form-control">
                                                </div>
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Upload of the
                                                        Student Previous result </label>
                                                    <input required type="file" name="prev_result" class="form-control">

                                                </div>
                                                <div class="col-lg-3 text-center">
                                                    <label class="col-form-label  text-gray-800 fw-600 ">Parent's /
                                                        Guardian
                                                        Signature </label>
                                                    <input required type="file" name="signature" class="form-control">
                                                </div>


                                            </div>


                                            <div class="row justify-content-center mt-5">
                                                <button class="btn btn-primary btn-lg w-50 shadow p-3" name="submit"
                                                    id="submit">Submit</button>
                                            </div>

                                        </form>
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