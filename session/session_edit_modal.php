<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Session</h5>
                <button type="button" class="close closed" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="update_session.php" method="POST">
                    <div class="text-white bg-danger d-none add_error2 p-2 rounded text-lg"><i
                            class="fa  fa-exclamation-circle" aria-hidden="true"></i> A Session Is Already Activated ,
                        Please Deactivate the Activated Session . </div>
                    <div class="row mt-3 pt-3">
                        <div class="col">
                            <label class="fw-600 text-gray-900" for="">Year</label>
                            <input type="hidden" value="<?php echo $row['id']; ?>" name="sub_id" id="">

                            <input id="num" maxlength="5" type="text" required class="text-center form-control"
                                name="session_one" value="<?php echo $row['session_one']; ?>">

                        </div>
                        <label for="">To</label>
                        <div class="col">
                            <label style="font-weight:60;font- 
                                                         size:20px" class="fw-600 text-gray-900" for="">Year</label>
                            <input type="text" maxlength="5" required id="num" class="text-center form-control"
                                value="<?php echo $row['session_two']; ?>" name="session_two">
                        </div>

                        <div class="col">
                            <label class="fw-600 text-gray-900" for="">Active</label>
                            <select name="active" class="form-control text-center actived_edit" id="">
                                <option value="" disabled selected>-Select-</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <input hidden type="text" name="active2" class="active2"
                                value="<?php echo $row['active'] ?>">

                        </div>



                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg closed btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-lg btn-success edit text-white">Update</button>
            </div>
            </form>
        </div>
    </div>