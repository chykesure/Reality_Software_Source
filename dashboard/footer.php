<div class="footer">
    <input type="text" class="d-none" id="my_id" value="<?php echo $id ?>">
    <div class="copyright">
        <p>Designed & Developed by <a href="javascript:void()">Chyke IT Institute </a> <span class="lastDate"> 2023
            </span> <span class="newDate"></span> </p>
    </div>
</div>
<!--**********************************
            Footer end
        ***********************************-->
</div>
<!--**********************************
        Main wrapper end
    ***********************************-->

<!--**********************************
        Scripts
    ***********************************-->

<script src="../plugins/common/common.min.js"></script>
<script src="../js/custom.min.js"></script>
<script src="../js/settings.js"></script>
<script src="../js/gleek.js"></script>
<script src="../js/styleSwitcher.js"></script>
<script src="../js/jquery-3.6.1.min.js"></script>
<script src="../js/sweetalert.min.js"></script>
<!-- Chartjs -->
<script src="../plugins/chart.js/Chart.bundle.min.js"></script>
<!-- Circle progress -->
<script src="../plugins/circle-progress/circle-progress.min.js"></script>
<!-- Datamap -->
<script src="../plugins/d3v3/index.js"></script>
<script src="../plugins/topojson/topojson.min.js"></script>
<script src="../plugins/datamaps/datamaps.world.min.js"></script>
<!-- Morrisjs -->
<script src="../plugins/raphael/raphael.min.js"></script>
<script src="../plugins/morris/morris.min.js"></script>
<!-- Pignose Calender -->
<script src="../plugins/moment/moment.min.js"></script>
<script src="../plugins/pg-calendar/js/pignose.calendar.min.js"></script>
<!-- ChartistJS -->
<script src="../plugins/chartist/js/chartist.min.js"></script>

<script src="../plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js"></script>
<script src="../plugins/moment/moment.js"></script>
<script src="../plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Clock Plugin JavaScript -->
<script src="../plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
<!-- Color Picker Plugin JavaScript -->
<script src="../plugins/jquery-asColorPicker-master/libs/jquery-asColor.js"></script>
<script src="../plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js"></script>
<script src="../plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js"></script>
<!-- Date Picker Plugin JavaScript -->
<script src="../plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<!-- Date range Plugin JavaScript -->
<script src="../plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script src="../plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- Toastr -->
<script src="../plugins/toastr/js/toastr.min.js"></script>
<script src="../plugins/toastr/js/toastr.init.js"></script>
<script src="../js/plugins-init/form-pickers-init.js"></script>
<!-- <script src="../plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="../plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../plugins/tables/js/datatable-init/datatable-basic.min.js"></script> -->


<script src="../js/dashboard/dashboard-1.js"></script>
<script>

    function log() {
        var id = $('#my_id').val();
        swal({
            title: 'Do you want to log out?',
            text: "",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {

                // Redirect to the dashboard page after 10 seconds
                $.ajax({
                    type: "POST",
                    url: "../user/logout_update.php",
                    data: { id: id },
                    cache: false,
                    success: function (response) {
                    }
                });
                $("#preloader").hide();
                $(".container").hide();
                // Show a success message or any other processing indication if needed
                $("#preloader").show();
                $("html").css("overflow", "hidden");
                $(".load").removeClass('d-none');
                setTimeout(function () {
                    window.location = '../dashboard/logout.php';
                    $("html").css("overflow", "auto");
                }, 4000);
            }
        })
    };
    //    var ldate= $('.lastDate').text();
    var dated = new Date().getFullYear();
    if (dated !== 2023) {
        $(".newDate").text("--" + " " + dated);
    }
    else {

        $(".newDate").text("");

    }
</script>
<script>
    $('.Scroll-up').click(function () {
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: "smooth"
        })
    })
    $('.Scroll-down').click(function () {
        window.scrollTo({
            top: 100000,
            left: 0,
            behavior: "smooth"
        })
    })
</script>
</body>

</html>