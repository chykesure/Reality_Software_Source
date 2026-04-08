<?php
session_start();
error_reporting(0);
include "../db/dbcon.php";

if (isset($_POST['check']) && isset($_POST['class_ref'])) {
    $_SESSION['class_ref'] = $_POST['class_ref'];
}

if (isset($_POST['search'])) {
    $response = "<ul class='full'><li>No data Found!</li></ul>";
    $q = $con->real_escape_string($_POST['q']);
    
    // Get the class_ref from the session
    $class_ref = isset($_SESSION['class_ref']) ? $_SESSION['class_ref'] : '';

    // Update the SQL query to include class_ref and sort by fullname
    $sql = $con->query("SELECT fullname FROM students WHERE fullname LIKE '%$q%' AND class_ref LIKE '%$class_ref%' ORDER BY fullname ASC");

    if ($sql->num_rows > 0) {
        $response = "<ul>";
        while ($data = $sql->fetch_array()) {
            $response .= "<li class='full'>" . $data['fullname'] . "</li>";
        }
        $response .= "</ul>";
    }
    exit($response);
}
?>

<?php include '../dashboard/header.php'; ?>


<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Junior school examination and records</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">First Term</a></li>
            </ol>
        </div>
    </div>

    <button class="btn btn-lg Scroll-up btn-secondary" title="Scroll back to top"> <i class="fa fa-arrow-up" aria-hidden="true"></i> </button>
    <button class="btn btn-lg Scroll-down btn-secondary" title="Scroll back to bottom"> <i class="fa fa-arrow-down" aria-hidden="true"></i> </button>

    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-12 ">
                <div class="card" style="background: #d9e3e7">
                    <div class="card-body">
                        <a title="Back" href="../exams/js_term.php" class="btn btn-info mb-3 border-left-light m-2 text-white shadow ">
                            <i class="fa fs-lg fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        <div class="container show_val " id="container">
                            <div class="row justify-content-center h-100">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="form-input-content">
                                        <div class="card login-form form-bg mb-0">
                                            <div class="p-2 text-white sess_error text-lg d-none text-center bg-danger" role="alert">
                                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                                Please Activate a Session.
                                            </div>
                                            <div class="card-body pt-5">
                                                <form class="">
                                                    <div class="form-group" style="gap:20px">
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="searchBox" class="fw-600 text-gray-900">Fullname (<?php echo $_SESSION['class_ref'] ?>)</label>
                                                                <input type="search" name="fname" id="searchBox"
                                                                    placeholder="Enter the name of the student"
                                                                    autocomplete="off" class="form-control input-lg ">
                                                                <div class="" id="response"></div>
                                                            </div>
                                                            <input type="hidden" value="First Term" id="term">
                                                            <div class="col">
                                                                <label for="session" class="fw-600 text-gray-900">Session</label>
                                                                <?php
                                                                $active = "Yes";
                                                                $query = mysqli_query(
                                                                    $con,
                                                                    "SELECT * FROM session WHERE active='$active'"
                                                                ) or die(mysqli_error($con));
                                                                error_reporting(0);
                                                                ($rowed = mysqli_fetch_array($query)) ?>

                                                                <input type="text" name="ses" readonly
                                                                    class="form-control mb-2 text-center sess" value="<?php echo $rowed['session_one']; ?> / <?php echo $rowed['session_two']; ?>" id="session">
                                                            </div>
                                                            <div class="col-lg-2 col-md-2 mt-4">
                                                                <input type="button" name="valid" id="fetchval"
                                                                    class="btn mt-1 btn-success text-white btn-lg shadow-lg check"
                                                                    value="Validate">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card" id="fetch_info"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Class Reference -->
<div class="modal fade class-upgrade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-900 fw-600 text-lg">Select The Class</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="" method="POST">
                    <div class="row mt-2 pt-2">
                        <div class="col-4">
                            <label class="text-gray-800 fw-600" for="">Class Ref JSS1(A,B,C) 
                                <span class="text-danger">*</span>
                            </label>
                            <select required name="class_ref" class="form-control">
                                <option value="" disabled selected>-Select-</option>
                                <?php 
                                $query3 = mysqli_query($con, 'SELECT * FROM class ORDER BY title ASC') or die(mysqli_error($con));
                                while ($rows = mysqli_fetch_array($query3)) { ?>
                                    <option value="<?php echo $rows['title']; ?>">
                                        <?php echo $rows['title']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
            </div>
            <div class="modal-footer text-center">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="check" class="btn btn-lg btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>




<?php include '../dashboard/footer.php'; ?>
<script src="../exams/js_first_exams.js"></script>
<script>
var ses_1 = $('.sess').val();
if (ses_1 === " / ") {
    $(".sess").val("");
    $(".sess_error").removeClass("d-none");
    $(".check").prop("disabled", true);
} else {
    $(".sess_error").addClass("d-none");
    $(".check").prop("disabled", false);
}

$('#searchBox').keyup(function () {
    var query = $(this).val();
    var classRef = '<?php echo isset($_SESSION['class_ref']) ? $_SESSION['class_ref'] : ''; ?>';

    if (query.length != "") {
        $.ajax({
            url: '../exams/js_first_term.php',
            method: 'POST',
            data: {
                search: 1,
                q: query,
                class_ref: classRef
            },
            success: function (data) {
                $('#response').html(data);
                if (data == "<ul class='full'><li>No data Found!</li></ul>") {
                    $("#response").css('pointer-events', 'none');
                } else {
                    $("#response").css('pointer-events', 'visible');
                }
            },
            dataType: "text"
        });
    } else {
        $('#response').html("");
    }
});

$(document).on('click', '.full', function () {
    var name = $(this).text();
    $('#searchBox').val(name);
    $('#response').html("");
    $("#fetchval").css('pointer-events', 'visible');
});

window.scrollTo({
    top: 0,
    left: 0,
    behavior: "smooth"
});
</script>
