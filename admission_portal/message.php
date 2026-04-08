<?php
if (isset($_SESSION['messages']) && $_SESSION['messages'] != '') {
    ?>
    <script>
        $(document).ready(function () {
            toastr.<?= $_SESSION['message_codes']; ?>("<?= $_SESSION['messages']; ?>" + " ", "Operation Status", {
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

    <?php unset($_SESSION['messages']);
    } ?>