<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Principal Remark</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="update_principal.php" method="POST">
                    <div class="row mt-3">
                        <div class="col text-center">
                            <label style="" class="text-gery-900 text-lg fs-900" for="">Principal Remark</label>


                            <textarea name="remark" class="form-control text-lg" required id="" cols="20"
                                rows="5"><?php echo $row['remark']; ?></textarea>
                            <input type="text" hidden name="sub_id" value=" <?php echo $row['id']; ?>">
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