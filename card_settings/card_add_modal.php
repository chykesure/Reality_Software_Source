<button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i
        class="mdi mdi-plus"></i>
    Add Information
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Information</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../card_settings/save_card.php" method="POST">

                    <div class="row mt-3">


                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Session</label>
                            <select required name="session" class="form-control" id="">
                                <option value="" disabled selected class="">-Select-</option>
                                <?php

                                $query = mysqli_query(
                                    $con,
                                    "select * from session  order by session_one asc  "
                                )
                                    or die(mysqli_error($con));
                                while ($rowed = mysqli_fetch_array($query)) { ?>
                                    <option value="<?php echo $rowed[
                                        'session_one'
                                    ]; ?> / <?php echo $rowed[
                                          'session_two'
                                      ]; ?>"><?php echo $rowed[
                                           'session_one'
                                       ]; ?> / <?php echo $rowed[
                                             'session_two'
                                         ]; ?></option>
                                    <?php
                                    }
                                ?>
                            </select>

                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Term</label>
                            <select required class="form-control" name="term" id="term">
                                <option value="" disabled selected class="">-Select-</option>
                                <option value="First Term">First Term</option>
                                <option value="Second Term">Second Term </option>
                                <option value="Third Term">Third Term</option>
                            </select>
                        </div>

                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">When School Opens</label>
                            <input required type="date" name="now" class="form-control">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Next Term Resumption Date</label>
                            <input required type="date" name="next" class="form-control ">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Number of School Opens</label>
                            <input required type="number" name="no_schl" class="form-control">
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