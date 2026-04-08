<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
<h5>Edit Subject</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="update_subject.php" method="POST">
                    <h4 class="text-danger text-center"><i class="fa  fa- 
                                                 exclamation-circle" aria-hidden="true"></i>
                        Write in Uppercase</h4>
                    <div class="row mt-3">
                        <div class="col text-center">
                            <label class="text-lg" for="">
                                Subject</label>
                            <input type="text" hidden name="sub_id" value=" <?php echo $row['id']; ?>">
                            <input type="text" required class="form-control text-center" value="<?php echo $row['subject']; ?>"
                                name="subject">
                        </div>
                         <div class="col text-center">
                            <label class="text-lg" for="">Section</label>
                            <div class="form-group text-center  bg-primary p-1">
                               
                                    <?php
                                    $sect=$row['sect'];
                                    
                                    if($sect==="Junior"){
                                        echo ' <label class="radio-inline text-lg text-white mr-3"><input type="radio" required class="mr-2"  value="Junior" checked name="optradio">Junior Class</label>';
                                        echo ' <label class="radio-inline text-lg text-white mr-3"><input type="radio" required class="mr-2" value="Senior" name="optradio">Senior Class</label>';
                                    }
                                    else{
                                        echo ' <label class="radio-inline text-lg text-white mr-3"><input type="radio" required class="mr-2"  value="Junior" name="optradio">Junior Class</label>';
                                        echo ' <label class="radio-inline text-lg text-white mr-3"><input type="radio" required class="mr-2" value="Senior" checked name="optradio">Senior Class</label>';
                                    }
                                    ?>
                                    
                                

                            </div>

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