<button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i
        class="mdi mdi-plus"></i>
    Add Subject
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Add Subject</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="save_subject.php" method="POST">

                    <div class="row mt-3 pt-3">

                        <div class="col">
                            <label class="text-lg" for="">SUBJECT</label>

                            <input type="text" required class="form-control text-center" name="subject">

                        </div>
                        <div class="col">
                            <label class="text-lg" for="">Section</label>
                            <div class="form-group text-center bg-primary p-1">
                                <label class="radio-inline text-lg text-white mr-3">
                                    <input type="radio" required class="mr-2" value="Junior" name="optradio">Junior
                                    Class</label>
                                <label class="radio-inline text-lg text-white mr-3">
                                    <input type="radio" required class="mr-2" value="Senior" name="optradio">Senior
                                    Class</label>

                            </div>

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