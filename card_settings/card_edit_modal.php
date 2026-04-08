<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Information</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>
            <div class="modal-body">
                <form action="../card_settings/update_card.php" method="POST">
                    <div class="alert d-none clad_error2 alert-danger" role="alert">

                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                            <label class="text-gray-800 fw-600" for="">Session</label>
                            <select name="session" class="form-control sesst">
                                <option value="" disabled selected class="">-Select-</option>
                                <?php

                                $queryed = mysqli_query(
                                    $con,
                                    "select * from session  order by session_one asc"
                                )
                                    or die(mysqli_error($con));
                                while ($rows = mysqli_fetch_array($queryed)) {
                                    ?>
                                    <option value="<?php echo $rows['session_one'] ?> / <?php echo $rows['session_two']; ?>">
                                        <?php echo $rows['session_one'] ?> / <?php echo $rows['session_two']; ?></option>
                                    <?php
                                    }
                                ?>
                            </select>
                            <input type="hidden" name="sess_old" value="<?php echo $row['session']; ?>">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Term</label>
                            <select class="form-control term" name="term" id="">
                                <option value="" disabled selected class="">-Select-</option>
                                <option value="First Term">First Term</option>
                                <option value="Second Term">Second Term </option>
                                <option value="Third Term">Third Term</option>
                            </select>
                            <input type="hidden" name="term_old" value="<?php echo $row['term']; ?>">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">When School Opens</label>
                            <input required type="date" value="<?php echo $row['open_term']; ?>" name="now"
                                class="form-control ">
                        </div>
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Next Term Resumption Date</label>
                            <input required type="date" value="<?php echo $row['next_term']; ?>" name="next"
                                class="form-control ">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <label class="text-gray-800 fw-600" for="">Number of School Opens</label>
                            <input required type="number" name="no_schl" value="<?php echo $row['no_school_open']; ?>" class="form-control">
                        </div>
                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-lg    
                                     btn-success text-white">Update</button>
            </div>
            </form>
        </div>
    </div>
</div>