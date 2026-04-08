<?php
session_start();
if (isset($_SESSION['message']) && $_SESSION['message'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['message']; ?>",
            icon: "<?php echo $_SESSION['message_code']; ?>",
            button: "Ok",
        });
    </script>

    <?php unset($_SESSION['message']);
    } ?>