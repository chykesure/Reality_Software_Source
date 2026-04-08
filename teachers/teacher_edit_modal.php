<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-900 fw-600 text-lg">Edit Teacher</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="update_teacher.php" method="POST">
                    <div class="row text-center">
                        <div class="col">
                            <label class="text-lg text-gray-900 fw-900" for="">Active</label>
                            <div class="form-group text-center bg-grey p-1">

<?php
$active = $row['active'];

if ($active === "Yes") {
    echo ' <label class="radio-inline text-lg text-dark mr-3"><input type="radio" required class="mr-2"  value="Yes" checked name="optradio">Yes</label>';
    echo ' <label class="radio-inline text-lg text-dark mr-3"><input type="radio" required class="mr-2" value="No" name="optradio">No</label>';
    } else {
    echo ' <label class="radio-inline text-lg text-dark mr-3"><input type="radio" required class="mr-2"  value="Yes" name="optradio">Yes</label>';
    echo ' <label class="radio-inline text-lg text-dark mr-3"><input type="radio" required class="mr-2" value="No" checked name="optradio">No</label>';
    }
?>


                            </div>

                        </div>
                    </div>
                    <div class="row mt-0">
                        <div class="col">
                            <label for="">Profile</label>
                            <select name="prom" class="form-control" id="">
                                <option value="" disabled selected>-Select-</option>
                                <option value="Master">Master</option>
                                <option value="Miss">Miss</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Mr">Mr</option>
                            </select>
                            <input type="hidden" name="profile" value="<?php echo $row['prom']; ?>">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        </div>
                        <div class="col">
                            <label for="">Fullname <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"
                                class="form-control" placeholder="Fullname">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label for="">Discipline <span class="text-danger">*</span></label>
                            <input required type="text" value="<?php echo $row['discipline']; ?>" name="discipline"
                                class="form-control" placeholder="Discipline">
                        </div>
                        <div class="col">
                            <label class="fw-bolder" for="">Subject Taken</label>
                            <select name="sub_taken" class="form-control" id="">

                                <option value="" disabled selected>-Select-</option>
                                <?php ($query3 = mysqli_query(
                                    $con,
                                    'select * from subject order by subject asc '
                                )
                                ) or die(mysqli_error($con));
                                while ($rows = mysqli_fetch_array($query3)) {
                                    ?>
                                    <option value="<?php echo $rows['subject']; ?>"><?php
                                       echo $rows['subject']; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" name="subject_taken" value="<?php echo $row['sub_taken']; ?>">
                        </div>

                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label for="">Class Taken<span class="text-danger">*</span></label>
                            <select name="class_taken" class="form-control" id="">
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
                            <input type="hidden" name="clas_taken" value=" <?php echo $row['class_taken']; ?>">
                        </div>

                        <div class="col">
                            <label for="">Phone Number<span class="text-danger">*</span></label>
                            <input type="tel" name="tel" value="<?php echo $row['tel']; ?>" class="form-control"
                                placeholder="Phone Number">
                        </div>

                        <div class="col">
                            <label class="fw-bolder" for="">Qualification<span class="text-danger">*</span></label>
                            <select name="qualification" class="form-control" id="">
                                <option value="" selected disabled>- Select -</option>
                                <option value="BSC">BSC</option>
                                <option value="NCE">NCE</option>
                                <option value="HND">HND</option>
                                <option value="OTHERS">OTHERS</option>


                            </select>
                            <input type="hidden" name="quali" value="<?php echo $row['qualification']; ?>">
                        </div>
                    </div>

                    <div class="row mt-3">

                        <div class="col">
                            <label for="">Home address <span class="text-danger">*</span></label>
                            <input type="text" name="home" class="form-control"
                                value="<?php echo $row['home_address']; ?>" placeholder="Home address">
                        </div>
                        <div class="col">
                            <label class="fw-bolder" for=""> Image</label>

                            <input type="file" name="image" class="form-control">
                            <input type="hidden" name="picture" value="<?php echo $row['image_url']; ?>">
                        </div>
                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-lg btn-success text-white">Update</button>
            </div>
            </form>
        </div>
    </div>
</div>