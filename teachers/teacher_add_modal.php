<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-900 fw-600 text-lg">Add Teacher</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="save_teacher.php" method="POST">
                    <div class="row mt-1 pt-1">
                        <div class="col">
                            <label for="">Profile</label>
                            <select required name="prom" class="form-control" id="">
                                <option value="" disabled selected>-Select-</option>
                                <option value="Master">Master</option>
                                <option value="Miss">Miss</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Mr">Mr</option>
                            </select>

                        </div>
                        <div class="col">
                            <label for="">Fullname <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="fullname" class="form-control" required placeholder="Fullname">
                        </div>

                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <label for="">Discipline<span class="text-danger">*</span></label>
                            <input required type="text" name="discipline" class="form-control" placeholder="Discipline">
                        </div>
                        <div class="col">
                            <label class="fw-bolder" for="">Subject Taken</label>
                            <select required name="sub_taken" class="form-control" id="">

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

                        </div>

                    </div>
                    <div class="row mt-3">

                        <div class="col">
                            <label for="">Class Taken<span class="text-danger">*</span></label>
                            <select required name="class_taken" class="form-control" id="">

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
                        <div class="col">
                            <label class="fw-bolder" for="">Qualification<span class="text-danger">*</span></label>
                            <select name="qualification" class="form-control" required id="">
                                <option value="" selected disabled>- Select -</option>
                                <option value="BSC">BSC</option>
                                <option value="NCE">NCE</option>
                                <option value="HND">HND</option>
                                <option value="OND">OND</option>
                                <option value="OTHERS">OTHERS</option>


                            </select>
                        </div>
                        <div class="col">
                            <label for="">Phone Number<span class="text-danger">*</span></label>
                            <input required type="tel" name="tel" class="form-control" placeholder="Phone Number">
                        </div>

                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label for="">Home address <span class="text-danger">*</span></label>
                            <input required type="text" name="home" class="form-control" placeholder="Home address">
                        </div>

                        <div class="col">
                            <label class="fw-bolder" for=""> Image</label>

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