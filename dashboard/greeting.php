<?php

if (isset($_SESSION['greet']) && $_SESSION['greet'] != '') {
    ?>
    <script>
        $(document).ready(function () {
            var wod = $('.word');
            var text = wod.addClass('capi');
            var word = wod.text();
            toastr.success("Welcome" + word, "Greetings", {
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                positionClass: "toast-top-center",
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

    <?php unset($_SESSION['greet']);
    } ?>