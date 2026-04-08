<button type="button" class="btn btn-lg shadow btn-primary add_btn" data-toggle="modal"
    data-target=".bd-example-modal-lg"><i class="mdi mdi-plus"></i>
    Add  Principal Signature
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Principal Signature</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="../principal_signature/save_signature.php" method="POST">
                    <div class="row mt-3 pt-3">

                        <div class="col">
                            <label class="text-gray-900  fw-600" for="">Name Of the signature owner</label>
                            <input type="text" class="form-control" name="name">
                        </div>
                        <div class="col">
                            <label class="text-gray-900  fw-600" for="">Signature</label>
                            <input type="file" required class="form-control" name="image">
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