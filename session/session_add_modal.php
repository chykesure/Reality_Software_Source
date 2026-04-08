<button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i
        class="mdi mdi-plus"></i>
    Add Session
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Session</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="save_session.php" method="POST">
                    <div class="text-white bg-danger d-none add_error1 p-2 rounded text-lg"><i
                            class="fa  fa-exclamation-circle" aria-hidden="true"></i> A Session Is Already Activated ,
                        Please Deactivate the Activated Session . </div>
                    <div class="row mt-3 pt-3">
                        <?php $date      = date("Y");
                        $date_next = date("Y") + 1 ?>
                        <div class="col">
                            <label class="fw-600 text-gray-600" for="">Year</label>
                            <input id="num" maxlength="5" type="text" required class="text-center form-control"
                                name="session_one" value="<?php echo $date; ?>">
                        </div>
                        <label for="">To</label>
                        <div class="col">
                            <label class="fw-600 text-gray-600" for="">Year</label>
                            <input type="text" maxlength="5" required id="num" class="text-center form-control"
                                value="<?php echo $date_next ?>" name="session_two">
                        </div>
                        <div class="col">
                            <label class="fw-600 text-gray-600 " for="">Active</label>
                            <select required name="active" class="form-control text-center actived_add" id="">
                                <option value="" disabled selected>-Select-</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="save" class="btn btn-lg save  btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>