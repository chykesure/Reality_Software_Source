<button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i
        class="mdi mdi-plus"></i>
    Add Class
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Class</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
           
            <div class="modal-body">
                <form action="save_class.php" method="POST">
                    
                         <div class="alert d-none clad_error alert-danger" role="alert">
             
            </div>
                    <div class="row mt-3 pt-3 ">
<div class="col text-center">
                            <label class="text-lg mb-3" for="">
                         CLASS </label>

                            <input type="text" required class="form-control text-center" id="clad" name="class">

                        </div>

                    </div>
            </div>                                          
            <div class="modal-footer text-center ">
                <button type="button" class="btn btn-lg btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" name="save" class="btn btn-lg submit_add btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>