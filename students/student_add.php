<?php
include('../db/dbcon.php');
include('../dashboard/header.php');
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



<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Students
                        List</a></li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        <div class="scroll-up-btn" title="Scroll Up">
            <i class="fa fa-angle-up" aria-hidden="true"></i>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" id="find">
                        <div class="both d-none">

                            <button type="button" id="edit_multiple_data" name="edit_multiple_data" data-toggle="modal"
                                data-target=".bd-example-modal" class="btn btn-success  text-white btn-md shadow-lg "><i
                                    class="fa fa-pencil text-lg" aria-hidden="true"></i> Edit Multiple Student
                                Class</button>
                            <button type="submit" id="delete_multiple_data" name="delete_multiple_data"
                                class="btn btn-danger  ml-2 btn-md shadow-lg "><i class="fa fa-trash text-lg"
                                    aria-hidden="true"></i> Delete Multiple Students</button>
                        </div>
                        <div class="modal fade bd-example-modal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Student Class</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="bg-danger text-white  p-2 text-center multiple_error fw-600 d-none text-lg"
                                            role="alert">
                                            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                            Select a Class
                                        </div>
                                        <div class="row mt-3 pt-3">
                                            <div class="col text-center">
                                                <label class="text-lg mb-3 fw-600 text-gray-800" for="">
                                                    CLASS </label>
                                                <select required name="class"
                                                    class="form-control edit_class text-center" id="">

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
                                    </div>
                                    <div class="modal-footer text-center ">
                                        <button type="button" id="closed" class="btn btn-lg btn-danger"
                                            data-dismiss="modal">Close</button>
                                        <button type="submit" id="edit_btn" name="edit_btn_mulipelte"
                                            class="btn btn-lg btn-primary">Submit</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="text-center">

                            <?php
                            $sess_check     = "SELECT * FROM session WHERE active = 'Yes'";
                            $sess_verify    = $con->query($sess_check);
                            $row_check      = $sess_verify->fetch_assoc();
                            $buttonDisabled = ($row_check) ? '' : 'disabled';
                            ?>
                            <?php
                            if (!$row_check) {
                                echo '<div class="p-2 text-white sess_error text-lg text-center bg-danger" role="alert">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            Before you can add a student!!!<br>Please activate the current Session.
          </div>';
                                } else {
                                echo '<button type="button"  class="btn btn-lg shadow btn-primary" id="verify_session" data-toggle="modal"
                                data-target=".bd-example-modal-lg"><i class="mdi mdi-account-plus"></i> Add Student
                            </button>&nbsp;&nbsp;&nbsp;';

                            echo '<button type="button"  class="btn btn-lg shadow btn-info" id="verify_session" data-toggle="modal"
                                data-target=".class-upgrade"><i class="mdi mdi-arrow-up"></i> Class Upgrade
                            </button>';
                                }
                            ?>
                            <?php include '../students/student_add_modal.php'; ?>
                            <?php include '../students/student_class_upgrade_modal.php'; ?>
                        </div>
                        <div class="table-responsive">
                            

            </div>
        </div>
        </form>
    </div>
</div>
</div>
</div>

<!-- #/ container -->
</div>
<?php include '../dashboard/footer.php'; ?>
<script src="../state/js/lga.min.js"></script>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../students/student.js"></script>
<?php include '../students/del_message.php';
include '../students/mulitple_message.php';
include '../students/message.php';
?>

</html>