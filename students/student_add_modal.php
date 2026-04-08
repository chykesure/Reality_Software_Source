<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class=" modal-title text-gray-900 fw-600 text-lg">Add Student</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="save_student.php" method="POST">
                    <div class="row">
                        <div class="col text-center">
                            <label class="text-gray-800 fw-600" for="">Registration no
                            </label> <span class="text-danger">*</span></label>
                            <input type="text" readonly name="reg_no" value="<?php echo 'RHS-' . $num . "-" . $sess ?>"
                                class="form-control  text-center">
                        </div>
                    </div>
                    <div class="row mt-2 pt-2">

                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Fullname
                            </label>
                            <span class="text-danger">*</span></label>
                            <input type="text" name="fname" class="form-control" required placeholder="Fullname">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Gender </label>
                            <span class="text-danger">*</span></label>
                            <select required name="gender" class="form-control" id="">
                                <option value="" disabled selected>-Select-</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Date of birth <span
                                    class="text-danger">*</span></label>
                            <input required type="date" class="form-control" name="dob">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Class Ref JSS1(A,B,C) <span class="text-danger">*</span></label>
                            <select required name="class_ref" class="form-control" id="">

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
                    <div class="row mt-3">
                        
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Basic (Lvl) <span class="text-danger">*</span></label>
                            <select required name="basic" class="form-control" id="">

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
                            <label class="text-gray-800 fw-600" for="">Department</label>
                            <select name="department" class="form-control" id="">

                                <option value="" disabled selected>-Select-</option>
                                <option value="None">None</option>
                                <option value="Science">Science</option>
                                <option value="Art">Art</option>
                                <option value="Commerce">Commerce</option>

                            </select>
                        </div>

                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Parent Number <span
                                    class="text-danger">*</span></label>
                            <input required type="tel" class="form-control" placeholder="Parent Number" name="number">
                        </div>
                    </div>



                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">State of Origin <span
                                    class="text-danger">*</span></label>
                            <?php include '../state/state_list.php'; ?>
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Local Government Area <span
                                    class="text-danger">*</span></label>
                            <select name="lga" required id="lga" class="form-control  select-lga">
                            </select>
                        </div>
                    </div>




                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Home address <span
                                    class="text-danger">*</span></label>
                            <input required type="text" name="home" class="form-control" placeholder="Home address">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for=""> Image</label>

                            <input type="file" name="image" class="form-control">

                        </div>

                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="save" class="btn btn-lg btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
