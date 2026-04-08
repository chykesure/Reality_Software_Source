<?php
if (isset($_SESSION['multiple_del']) && $_SESSION['multiple_del'] != '') {
    ?>
    <script>
        $(document).ready(function () {
            toastr.<?= $_SESSION['multiple_del_code']; ?>("<?= $_SESSION['multiple_del']; ?>" + " ", "Operation Status", {
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                positionClass: "toast-top-right",
                preventDuplicates: !0,
                onclick: null,
                showDuration: "300",
                hideDuration: "1000",
                extendedTimeOut: "1000",
                showEasing: "swing",
                hideEasing: "linear",
                showMethod: "fadeIn",
                hideMethod: "fadeOut",
                tapToDismiss: !1,
            });
        })
    </script>

    <?php unset($_SESSION['multiple_del']);
    } ?>



<?php
if (isset($_SESSION['multiple_edit']) && $_SESSION['multiple_edit'] != '') {
    ?>
    <script>
        $(document).ready(function () {
            toastr.<?= $_SESSION['multiple_edit_code']; ?>("<?= $_SESSION['multiple_edit']; ?>" + " ", "Operation Status", {
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                positionClass: "toast-top-right",
                preventDuplicates: !0,
                onclick: null,
                showDuration: "300",
                hideDuration: "1000",
                extendedTimeOut: "1000",
                showEasing: "swing",
                hideEasing: "linear",
                showMethod: "fadeIn",
                hideMethod: "fadeOut",
                tapToDismiss: !1,
            });
        })
    </script>

    <?php unset($_SESSION['multiple_edit']);
    } ?>