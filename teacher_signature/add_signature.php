<button type="button" class="btn btn-lg shadow btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg"><i
        class="mdi mdi-plus"></i>
    Add Teacher Signature
</button>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Teacher Signature</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="../teacher_signature/save_signature.php" method="POST">
                    <div class="row mt-3 pt-3">

                        <div class="col">
                            <label  class="text-gray-900  fw-600" for="">Name Of the signature owner</label>
                            <select name="name" required class="form-control" id="">

                                <option value="" disabled selected>-Select-</option>
                                <?php ($query11 = mysqli_query(
                                    $con,
                                    'select * from `teachers`  order by fullname asc '

                                )
                                ) or die(mysqli_error($con));
                                while ($rowed = mysqli_fetch_array($query11)) {
                                    ?>
                                    <option value="<?php echo $rowed['fullname']; ?>"><?php
                                       echo $rowed['fullname']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col">
                            <label  class="text-gray-900  fw-600" for="">Class Coordinate</label>

                            <select required name="class" class="form-control">

                                <option value="" disabled selected>-Select-</option>
                                <?php ($query3 = mysqli_query(
                                    $con,
                                    'select * from class order by title asc '
                                )
                                ) or die(mysqli_error($con));
                                while ($rows = mysqli_fetch_array($query3)) {
                                    ?>
                                    <option value="<?php echo $rows['title']; ?>"><?php
                                       echo $rows['title']; ?></option>
                                <?php } ?>
                            </select>

                        </div>
                        <div class="col">
                            <label  class="text-gray-900  fw-600" for="">Signature</label>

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