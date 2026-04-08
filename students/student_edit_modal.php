<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id'];?>" tabindex="-1" role="dialog"
    aria-hidden="true">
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
                            <input type="text" name="reg_no" readonly class="form-control reg text-center" value="<?php echo $row[
                                'reg_no'
                            ]; ?>">
                        </div>

                    </div>
                    <div class="row mt-1 pt-1">
                        <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                        <div class="col">
                            <label class="text-gray-800 text-center fw-600" for="">Fullname </label>
                            <input type="text" value="<?php echo $row[
                                'fullname'
                            ]; ?>" name="fname" class="form-control" placeholder="Fullname">
                        </div>
                        <input type="text" name="old_name" hidden value="<?php echo $row[
                            'fullname'
                        ]; ?>">

                        <div class="col">

                            <label class="text-gray-800 text-center fw-600" for="">Gender </label>
                            <select name="gender" class="form-control" id="">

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
                            <input type="date" value="<?php echo $row[
                                'date_of_birth'
                            ]; ?>" class="form-control" name="dob">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 text-center fw-600" for="">Class Ref JSS1(A,B,C) </label>

                            <select name="class_ref" class="form-control" id="">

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
                            <select required name="basic" class="form-control" id="">

                                <option value="" disabled selected>-Select-</option>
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
                            <input type="tel" class="form-control" value="<?php echo $row[
                                'parent_no'
                            ]; ?>" placeholder="Parent Number" name="number">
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
                            <input type="text" name="home" class="form-control" value="<?php echo $row[
                                'home_address'
                            ]; ?>" placeholder="Home address">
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
