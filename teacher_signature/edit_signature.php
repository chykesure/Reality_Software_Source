<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Teacher Signature</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form enctype="multipart/form-data" action="../teacher_signature/update_signature.php" method="POST">
                    <div class="row mt-3 pt-3">
 <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                        <div class="col">
                            <label class="text-gray-900  fw-600" for="">Name Of the signature owner</label>
                            <select name="name" class="form-control" id="">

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
                            <input type="hidden" name="name1" value="<?php echo $row['owner']; ?>">
                        </div>
                        <div class="col">
                            <label class="text-gray-900  fw-600" for="">Class Coordinate</label>

                            <select  name="class" class="form-control">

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
                            <input type="hidden" name="class1" value="<?php echo $row['class']; ?>">
                        </div>
                        <div class="col">
                            <label class="text-gray-900  fw-600" for="">Signature</label>

                            <input type="file"  class="form-control" name="image">
                            <input type="hidden" name="image1" value="<?php echo $row['image_url']; ?>">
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