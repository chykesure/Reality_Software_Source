<?php

if (isset($_SESSION['messa']) && $_SESSION['messa'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['messa']; ?>",
            icon: "<?php echo $_SESSION['messa_code']; ?>",
            button: "Ok",
        });
    </script>

    <?php unset($_SESSION['messa']);
    } ?>