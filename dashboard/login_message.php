<?php

if (isset($_SESSION['mess']) && $_SESSION['mess'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['mess']; ?>",
            icon: "<?php echo $_SESSION['mess_code']; ?>",
            button: "Ok",
        });
    </script>

    <?php unset($_SESSION['mess']);
    } ?>