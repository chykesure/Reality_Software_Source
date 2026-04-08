<div class="modal fade class-upgrade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class=" modal-title text-gray-900 fw-600 text-lg">Upgrade Classes</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="update_class_upgrade.php" method="POST">
                    <div class="row">
                        <div class="col text-center">
                            <label class="text-gray-800 fw-600" for="">Class to Upgrade
                            </label> <span class="text-danger">*</span></label>
                            <select required name="real_class" class="form-control" id="">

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
                    <div class="row mt-2 pt-2">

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
                                <option value="GRADUATED">GRADUATED</option>
                            </select>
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
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Basic (Lvl) <span class="text-danger">*</span></label>
                            <select required name="basic" class="form-control" id="">

                                <option value="" disabled selected>-Select-</option>
                                <option value=""></option>
                                <option value="Basic7">Basic7</option>
                                <option value="Basic8">Basic8</option>
                                <option value="Basic9">Basic9</option>
                                <option value="GRADUATED">GRADUATED</option>
                            </select>
                        </div>
                    </div>      
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-lg btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
