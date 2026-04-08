<div class="modal fade " id="bd-example-modal-edit<?php echo $row['id']; ?>" tabindex="-1"
                            role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                         <h5  class="text-gery-600 modal-title  text-lg  fs-700">Edit User</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                   
                                   <div class="modal-body">
                                            <form enctype="multipart/form-data" action="../user/update_user.php" method="POST">
                                                <div class="row mt-3 pt-3">

                                                    <div class="col">
                                                        <label class="text-gray-900 fw-600" for="">Username</label>
                                                        <input type="text" value="<?php echo $row['Username']; ?>" name="uname" class="form-control text-center" required
                                                            placeholder="Username">

                                                    </div>
                                                   
                                        <input type="hidden"  value="<?php echo $row['password']; ?>" name="pass">
                                         <input type="hidden" name="role"  value="<?php echo $row['role'];?>"> 
                                           <input type="hidden" name="id"  value="<?php echo $row['id'];?>">     
                                           
                                           
             <div class="col">
                                                        <!-- <input type="text" class="form-control" placeholder="Last name"> -->
                                                        <label class="text-gray-900 fw-600" for="">Email</label>
                                                        <div class="mb-3">
                                                            <input type="text" class="form-control text-center" name="email" id="" value="<?php echo $row['email']; ?>"
                                                                 placeholder="Email" required>
                                                        </div>
                                                </div>
                                                </div>
                                                <div class="row mt-3">                                                 
                                                <div class="col">
                                                    <label class="text-gray-900 fw-600" for=""> Role</label>
                                                   <select  class="form-control text-center" name="role" id="role">
                                                            <option value="" selected disabled>-Select-</option>
                                                            <option value="Staff">Staff</option>
                                                            <option value="Admin">Admin</option>
                                                        </select>
                                                </div>

                                             

                                                    <div class="col">
                                                        <label class="text-gray-900 fw-600" for=""> Image</label>

                                                        <input type="file" name="image" class="form-control">
                                                        <input type="hidden" name="picture" value="<?php echo $row['image_url']; ?>" >
                                                    </div>
                                                </div>
                                        </div>
                                    <div class="modal-footer text-center ">
                                        <button type="button" class="btn btn-lg btn-danger"
                                            data-dismiss="modal">Close</button>
                                        <button type="submit" name="update" class="btn btn-lg    
                                     btn-success text-white">Update</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>