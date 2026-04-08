<?php include '../dashboard/header.php'; ?>
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Principal Signature</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">View Principal Signature lists</a></li>
            </ol>
        </div>
    </div>
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <?php include '../principal_signature/add_signature.php' ?>
                        </div>
                        <div class="table-responsive">
                            <table id="sample_d" cellspacing="0" class="table table-bordered 
                             table-hover">
                                <thead class="bg-dark">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th class="text-center" scope="col">Signature</th>
                                        <th scope="col" class="text-center">Name of the Signature Owner</th>
                                        <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-grey">
                                    <?php
                                    $sn = 0;
                                    ($query = mysqli_query(
                                        $con,
                                        'SELECT * FROM `principal_signature` ORDER BY  owner ASC '
                                    )
                                    ) or die(mysqli_error($con));
                                    while ($row = mysqli_fetch_array($query)) {
                                        $sn += 1; ?>
                                        <tr class="text-gray-900">
                                            <input type="hidden" value="<?php echo $row[
                                                'id'
                                            ]; ?>" name="sub_id">
                                            <td class="sn" ><?php echo $sn; ?></td>
                                            <td class="text-center" scope="row"><img style="width:100px;height:100px; 
                                             border-radius:2px;object-fit:cover" ; src="../principal_signature/uploads/<?php echo $row[
                                                 'image_url'
                                             ]; ?>"></td>
                                            <td class="text-center"><?php echo $row[
                                                'owner'
                                            ]; ?></td>
                                            <td class="text-center" scope="row">
                                                <div class="text-center " id="inline">
                                                    <a class="btn btn-success shadow text-white   
                                                 btn-md m-2" href="#bd-example-modal-edit<?php
                                                 echo $row['id']; ?>" data-target="#bd-example-modal-edit<?php
                                                   echo $row['id']; ?>" data-toggle="modal">Edit</a>
                                                    <button type="button" class="btn shadow      
                                                 btn-danger del_btn shadow  btn-md  m-2 "
                                                        value="<?php echo $row['id']; ?>" name="delete">Delete</button>
                                                </div>
                            </div>
                        </div>
                        <!-- edit dialog modal -->
                        
                            <?php include '../principal_signature/edit_signature.php' ?> 
                    </div>
                    </tr>
                    <?php
                                        }
                                    ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!-- #/ container -->
</div>
<?php include '../dashboard/footer.php'; ?>
<script src="../state/js/lga.min.js"></script>
<?php include '../teacher_signature/message.php'; ?>
<script src="../table/jquery.min.js"></script>
<script src="../table/jquery.dataTables.min.js"></script>
<script src="../principal_signature/signature.js"></script>

</html>