<?php

if (isset($_SESSION['mes']) && $_SESSION['mes'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['mes']; ?>",
            icon: "<?php echo $_SESSION['mes_code']; ?>",
            button: "Ok",
        });
    </script>

    <?php unset($_SESSION['mes']);
    } ?>