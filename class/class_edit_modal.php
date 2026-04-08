<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Class</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="update_class.php" method="POST">
                   
                    <div class="alert d-none clad_error2 alert-danger" role="alert">
                    </div>
                    <div class="row mt-3">
                        <div class="col text-center">
                            <label class="text-lg mb-3" for="">
                                CLASS</label>
                            <input type="text" hidden name="sub_id" value=" <?php echo $row['id']; ?>">
                            <input type="text" required id="clad2" class="form-control text-center"
                                value="<?php echo $row['title']; ?>" name="title">
                        </div>

                    </div>
            </div>
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg  btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-lg    
                                     btn-success submit_edit text-white">Update</button>
            </div>
            </form>
        </div>
    </div>
</div>