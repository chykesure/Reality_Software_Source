<?php include '../dashboard/header.php'; ?>




<div class="content-body">

    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)"></a></li>Junior school examination and records
                <li class="breadcrumb-item active"><a href="javascript:void(0)">Terms</a></li>
            </ol>
        </div>
    </div>



    <!-- row -->

    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-12 ">
                <div class="card" style="background: #d9e3e7">
                    <div class="card-body">

                        <div class="container show_val " id="container">
                            <div class="row  justify-content-center h-100">
                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card gradient-9  shadow h-100 py-4">

                                        <div class="card-body">

                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">

                                                    <button type="button" class="btn btn-lg shadow btn-info" id="verify_session" data-toggle="modal"
                                                        data-target=".class-upgrade-1"><i class="mdi mdi-arrow-up"></i> FIRST TERM
                                                    </button>
                                                    <div
                                                        class="text-nm font-weight-bold text-gray-900 text-white  text-uppercase mb-1">
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"></div>
                                                </div>

                                                <div class="col-auto">
                                                    <i
                                                        class="mdi mdi-clipboard-text  menu-icon opacity-5 display-5"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card gradient-4  shadow h-100 py-4">

                                        <div class="card-body">

                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">

                                                    <button type="button" class="btn btn-lg shadow btn-success" id="verify_session" data-toggle="modal"
                                                        data-target=".class-upgrade-2"><i class="mdi mdi-arrow-up"></i> SECOND TERM
                                                    </button>
                                                    <div
                                                        class="text-nm font-weight-bold text-gray-900 text-white  text-uppercase mb-1">
                                                    </div>

                                                </div>
                                                <div class="col">

                                                </div>
                                                <div class="col-auto">
                                                    <i
                                                        class="mdi mdi-clipboard-text opacity-5 display-5 menu-icon "></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 mb-4 ">
                                    <div class="card gradient-8 shadow h-100 py-4">

                                        <div class="card-body">

                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">

                                                    <button type="button" class="btn btn-lg shadow btn-warning" id="verify_session" data-toggle="modal"
                                                        data-target=".class-upgrade-3"><i class="mdi mdi-arrow-up"></i> THIRD TERM
                                                    </button>

                                                    <div class=" text-white text-uppercase mb-1 fw-600">
                                                    </div>

                                                </div>
                                                <div class="col">

                                                </div>
                                                <div class="col">
                                                    <i
                                                        class="mdi mdi-clipboard-text menu-icon opacity-5 display-5"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- <div class="d-flex justify-content-between">
                    <div class="col">
                        <form enctype="multipart/form-data" action="first_sheet_js.php" method="POST">
                            <button type="submit" class="btn btn-lg shadow btn-info">
                                <i class="mdi mdi-arrow-up"></i> Result Input
                            </button>
                            <div class="text-nm font-weight-bold text-gray-900 text-white text-uppercase mb-1">
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"></div>
                        </form>
                    </div>
                    <div class="col">
                        <form enctype="multipart/form-data" action="first_sheet_js.php" method="POST">
                            <button type="submit" class="btn btn-lg shadow btn-info">
                                <i class="mdi mdi-arrow-up"></i> Result Input
                            </button>
                            <div class="text-nm font-weight-bold text-gray-900 text-white text-uppercase mb-1">
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"></div>
                        </form>
                    </div>
                    <div class="col">
                        <form enctype="multipart/form-data" action="first_sheet_js.php" method="POST">
                            <button type="submit" class="btn btn-lg shadow btn-info">
                                <i class="mdi mdi-arrow-up"></i> Result Input
                            </button>
                            <div class="text-nm font-weight-bold text-gray-900 text-white text-uppercase mb-1">
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"></div>
                        </form>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>
<!-- #/ container -->
</div>
<?php include '../exams/pop_class_first.php'; ?>
<?php include '../exams/pop_class_second.php'; ?>
<?php include '../exams/pop_class_third.php'; ?>
<?php include '../dashboard/footer.php'; ?>
<script src="../state/js/lga.min.js"></script>
<script src="../exams/exams.js"></script>

</html>