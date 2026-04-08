<div class="modal fade class-upgrade-2-ss" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-900 fw-600 text-lg">Select Senior Class (SECOND TERM)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="ss_second_term.php" method="POST">
                    <div class="row mt-2 pt-2">
                        <div class="col-4">
                            <label class="text-gray-800 fw-600" for="">Class Ref JSS1(A,B,C) 
                                <span class="text-danger">*</span>
                            </label>
                            <select required name="class_ref" class="form-control">
                                <option value="" disabled selected>-Select-</option>
                                <?php 
                                // Fetch the list of classes from the database
                                $query3 = mysqli_query($con, 'SELECT * FROM class ORDER BY title ASC') or die(mysqli_error($con));
                                
                                // Output each class as an option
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
