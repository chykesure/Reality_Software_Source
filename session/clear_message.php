<?php

if (isset($_SESSION['messas']) && $_SESSION['messas'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['messas']; ?>",
            icon: "<?php echo $_SESSION['messas_code']; ?>",
            button: "Ok",
        });
    </script>

    <?php unset($_SESSION['messas']);
    } ?>