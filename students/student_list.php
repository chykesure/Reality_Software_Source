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
    <div class="table-responsive" style="">
        <table id="example" class="table table-striped display" style="width:100%;">
            <thead>
                <tr>
                    <th class="" scope="col">ID</th>
                    <th class="" scope="col">Reg No</th>
                    <th class="" scope="col">Fullname</th>
                    <th class="" scope="col">Gender</th>
                    <th class="" scope="col">Basic</th>
                    <th class="" scope="col">Class</th>
                    <th class="" scope="col">Class Ref</th>
                    <th class="" scope="col">Image</th>
                    <th class="" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $host = "localhost";
                $username = "root";
                $password = "";
                $database = "sjca";

                $connection = mysqli_connect($host, $username, $password, $database);

                if (!$connection) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $sql = "SELECT * FROM `students`"; // Use backticks around the table name

                $result = mysqli_query($connection, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["reg_no"] . "</td>";
                        echo "<td>" . $row["fullname"] . "</td>";
                        echo "<td>" . $row["gender"] . "</td>";
                        echo "<td>" . $row["basic"] . "</td>";
                        echo "<td>" . $row["class"] . "</td>";
                        echo "<td>" . $row["class_ref"] . "</td>";
                        echo "<td><img src='../students/uploads/" . $row["image_url"] . "' alt='Student Image' width='50'></td>";
                        echo "<td>";
                        echo '<div class="text-center" id="inline">';
                        echo '<a class="btn btn-success shadow text-white btn-md mr-2 mt-3 edit-button" data-toggle="modal" data-target="#editModal" data-student-id="' . $row['id'] . '">Edit</a>';
                        echo '<button type="button" class="btn shadow btn-danger del_btn shadow btn-md mt-3" value="' . $row['id'] . '" name="delete">Delete</button>';
                        echo '</div>';
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "No records found.";
                }

                mysqli_close($connection);
                ?>
            </tbody>
        </table>

        <!-- Your Modal for Editing Student Data -->
        <div class="modal fade " id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class=" modal-title text-gray-900 fw-600 text-lg">Edit Student</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>

                    </div>
                    <div class="signupp modal-body">
                        <form enctype="multipart/form-data" action="update_student.php" method="POST">

                            <div class="row mb-1">
                                <div class="col text-center">
                                    <label class="text-gray-800 text-center fw-600" for="">Registration no </label>
                                    <input type="text" name="reg_no" readonly class="form-control reg text-center" value="<?php echo $row['reg_no']; ?>">
                                </div>

                            </div>
                            <div class="row mt-1 pt-1">
                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Fullname </label>
                                    <input type="text" value="<?php echo $row['fullname']; ?>" name="fname" class="form-control" placeholder="Fullname">
                                </div>
                                <input type="text" name="old_name" hidden value="<?php echo $row['fullname']; ?>">

                                <div class="col">

                                    <label class="text-gray-800 text-center fw-600" for="">Gender </label>
                                    <select name="gender" class="form-control" id="" required>

                                        <option value="" selected disabled>-Select-</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <input type="hidden" name="gen" value="<?php echo $row['gender']; ?>">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Date of birth </label>
                                    <input type="date" value="<?php echo $row['date_of_birth']; ?>" class="form-control" name="dob">
                                </div>
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Class Ref JSS1(A,B,C) </label>

                                    <select name="class_ref" class="form-control" id="" required>

                                        <option value="" disabled selected>-Select-</option>
                                        <?php ($query11 = mysqli_query(
                                            $con,
                                            'select * from class order by title asc '
                                        )
                                        ) or die(mysqli_error($con));
                                        while ($rowed = mysqli_fetch_array($query11)) {
                                        ?>
                                            <option value="<?php echo $rowed['title']; ?>"><?php
                                                                                            echo $rowed['title']; ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="clas" value="<?php echo $row['class']; ?>">
                                </div>

                            </div>

                            <div class="row mt-3">

                                <div class="col">
                                    <label class="text-gray-800 fw-600" for="">Basic (Lvl) <span class="text-danger">*</span></label>
                                    <select name="basic" class="form-control" id="">

                                        <option value="" disabled selected>-Select-</option>
                                        <option value="None">None</option>
                                        <option value="Basic7">Basic7</option>
                                        <option value="Basic8">Basic8</option>
                                        <option value="Basic9">Basic9</option>
                                    </select>
                                </div>
                                <div class="col">
                                    <label class="text-gray-800 fw-600" for="">Class<span class="text-danger">*</span></label>
                                    <select required name="class" class="form-control" id="">

                                        <option value="" disabled selected>-Select-</option>
                                        <option value="JSS1">JSS1</option>
                                        <option value="JSS2">JSS2</option>
                                        <option value="JSS3">JSS3</option>
                                        <option value="SSS1">SSS1</option>
                                        <option value="SSS2">SSS2</option>
                                        <option value="SSS3">SSS3</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Department</label>


                                    <select name="department" class="form-control" id="">
                                        <option value="" selected disabled>-Select-</option>
                                        </option>
                                        <option value="None">None</option>
                                        <option value="Science">Science</option>
                                        <option value="Art">Art</option>
                                        <option value="Commerce">Commerce</option>

                                    </select>
                                    <input type="hidden" name="depart" value="<?php echo $row['department']; ?>">
                                </div>

                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Parent Number </label>
                                    <input type="tel" class="form-control" value="<?php echo $row['parent_no']; ?>" placeholder="Parent Number" name="number">
                                </div>
                            </div>



                            <div class="row mt-3">
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">State of Origin </label>
                                    <?php include '../state/state_list.php'; ?>
                                    <input type="hidden" name="origin" value="<?php echo $row['state_of_origin']; ?>">
                                </div>

                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Local Government Area </label>
                                    <select name="lga" id="lga" class="form-control  select-lga">
                                    </select>
                                    <input type="hidden" name="local" value="<?php echo $row['lga']; ?>">
                                </div>
                            </div>




                            <div class="row mt-3">
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for="">Home address</label>
                                    <input type="text" name="home" class="form-control" value="<?php echo $row['home_address']; ?>" placeholder="Home address">
                                </div>
                                <div class="col">
                                    <label class="text-gray-800 text-center fw-600" for=""> Image</label>

                                    <input type="file" name="image" class="form-control">
                                    <input type="hidden" name="picture" value="<?php echo $row['image_url']; ?>">

                                </div>

                            </div>
                    </div>
                    <div class="modal-footer text-center buttons">
                        <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                        <input type="submit" name="update" class="btn btn-lg btn-success text-white" value="Update">
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <script src="../ntable/jquery-3.7.0.js"></script> <!-- Include jQuery -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('.edit-button').click(function() {
                    var studentId = $(this).data('student-id');

                    // Use AJAX to fetch the student's data from the server
                    $.ajax({
                        url: 'get_student_data.php', // Create a PHP script to fetch data by student ID
                        type: 'GET',
                        data: {
                            id: studentId
                        },
                        success: function(data) {
                            var studentData = JSON.parse(data);

                            // Populate the modal with the retrieved data
                            $('#editModal .reg').val(studentData.reg_no);
                            $('#editModal input[name="id"]').val(studentData.id);
                            $('#editModal input[name="fname"]').val(studentData.fullname);
                            $('#editModal select[name="gender"]').val(studentData.gender);
                            $('#editModal input[name="dob"]').val(studentData.date_of_birth);
                            $('#editModal select[name="class_ref"]').val(studentData.class_ref);
                            $('#editModal select[name="basic"]').val(studentData.basic);
                            $('#editModal select[name="class"]').val(studentData.class);
                            $('#editModal select[name="department"]').val(studentData.department);
                            $('#editModal input[name="number"]').val(studentData.parent_no);
                            $('#editModal select[name="state_of_origin"]').val(studentData.state_of_origin);
                            $('#editModal select[name="lga"]').val(studentData.lga);
                            $('#editModal input[name="home"]').val(studentData.home_address);
                            $('#editModal input[name="picture"]').val(studentData.image_url);
                        }
                    });
                });
            });
        </script>

    </div>


</div>



<script>
    document.querySelectorAll(".del_btn").forEach(function(button) {
        button.addEventListener("click", function() {
            if (confirm("Are you sure you want to delete?")) {
                var id = button.value;

                fetch("del_student.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: "del_id=" + id,
                    })
                    .then(function(response) {
                        if (response.ok) {
                            return response.text();
                        }
                        throw new Error("Network response was not ok.");
                    })
                    .then(function(data) {
                        alert(data); // Display the response from the server
                        location.reload(); // Refresh the page
                    })
                    .catch(function(error) {
                        console.error("Fetch error:", error);
                    });
            } else {
                window.location = "../students/student_list.php";
            }
        });
    });
</script>







<?php include '../dashboard/footer.php'; ?>
<!-- table -->
<script>
    $(document).ready(function() {
        $("#example").DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "columnDefs": [{
                "searchable": false,
                "orderable": false,
                "targets": 0 // Target the first column for row numbering
            }],
            "order": [
                [1, 'asc'] // Sort by the second column (Fullname) by default
            ],
        });

        // Perform row numbering
        $('#example').DataTable().on('order.dt search.dt', function() {
            $('#example').DataTable().column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
    });
</script>
<script src="../ntable/jquery-3.7.0.js"></script>
<script src="../ntable/jquery.dataTables.min.css"></script>
<script src="../ntable/jquery.dataTables.min.js"></script>
<script src="../ntable/bootstrap.min.js"></script>

<script src="../state/js/lga.min.js"></script>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../students/student.js"></script>
<?php include '../students/del_message.php';
include '../students/mulitple_message.php';
include '../students/message.php';
?>

</html>