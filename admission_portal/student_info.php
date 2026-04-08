<?php
session_start();
require_once "../dashboard/auth_check.php";
include "../db/dbcon.php";
$name = $_SESSION['name'];
$id   = $_SESSION['userid'];

?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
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

        <title>Document</title>
        <style>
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
        </style>
    </head>

    <body>
        <div id="preloader">
            <div class="loader">
                <svg class="circular" viewBox="25 25 50 50">
                    <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
                </svg>
            </div>
        </div>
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
            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">View Students
                                List</a></li>
                    </ol>
                </div>
            </div>
            <div class="container-fluid bg-grey">
                <div class="scroll-up-btn" title="Scroll Up">
                    <i class="fa fa-angle-up" aria-hidden="true"></i>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body" id="find">
                                <div class="text-center">
                                    <a class="btn btn-lg shadow btn-primary" href="../admission_portal/addInfo.php"> <i
                                            class="mdi mdi-account-plus"></i> Add
                                        Student Information</a>
                                    <?php include '../students/student_add_modal.php'; ?>
                                </div>
                                <div class="table-responsive">
                                    <table id="sample_d" cellspacing="0" class="table table-bordered 
                               table-hover">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" scope="col">ID</th>
                                                <th class="text-center" scope="col">Fullname</th>
                                                <th class="text-center" scope="col">Gender</th>
                                                <th class="text-center" scope="col">Image</th>
                                                <th class="text-center col-2" scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-grey text-gray-800 text-nm">
                                            <?php
                                            $sn = 0;
                                            ($query = mysqli_query(
                                                $con,
                                                'select * from admission_portal order by fullname asc '
                                            )
                                            ) or die(mysqli_error($con));
                                            while (
                                                $row = mysqli_fetch_array($query)
                                            ) {
                                                $sn += 1; ?>

                                                <tr id="student-<?php echo $row[
                                                    'id'
                                                ]; ?>">
                                                    <input type="hidden" value="<?php echo $row[
                                                        'id'
                                                    ]; ?>" name="sub_id">

                                                    <td class="text-center"><?php echo $sn; ?></td>
                                                    <td class="text-center" scope="row"><?php echo $row[
                                                        'fullname'
                                                    ]; ?></td>
                                                    <td class="text-center" scope="row"><?php echo $row[
                                                        'gender'
                                                    ]; ?></td>


                                                    <td class="text-center" scope="row"><img style="width:70px;height:70px; 
                                             border-radius:2px;object-fit:cover" ; src="../admission_portal/uploads/<?php echo $row[
                                                 'picture'
                                             ]; ?>"></td>
                                                    <td scope="row" class="text-center ">
                                                        <div class=" d-flex">
                                                            <a class="btn btn-info mr-2 shadow text-white   
                                                 btn-md  mt-3"
                                                                href="../admission_portal/view_studentInfo.php?id=<?= $row['id']; ?>">View</a>
                                                            <form action="" class="" method="post">
                                                                <a type="button"
                                                                    href="../admission_portal/edit_studentInfo.php?id=<?= $row['id']; ?>"
                                                                    class="btn shadow      
                                                 btn-success text-white  shadow  mr-3 btn-md  mt-3 " value="<?php echo $row[
                                                     'id'
                                                 ]; ?>" name="delete">Edit</a>
                                                            </form>
                                                            <button type="button" class="btn shadow      
                                                 btn-danger text-white del_btn shadow   btn-md  mt-3 " value="<?php echo $row[
                                                     'id'
                                                 ]; ?>" name="delete">Delete</button>
                                                        </div>


                                                    </td>
                                    </div>

                                </div>



                                <!------------------------------------ edit dialog modal ---------------------------->

                            </div>
                            </tr>
                            <?php
                                                }
                                            ?>
                        </tbody>

                        </table>

                    </div>
                </div>


            </div>

        </div>

        <!-- #/ container -->
        </div>
        <?php include '../dashboard/footer.php';

        ?>

    </body>

</html>
<script src="../state/js/lga.min.js"></script>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../admission_portal/confirm_delete.php"></script>
<script src="../admission_portal/portal.js"></script>
<?php include '../admission_portal/message.php'; ?>