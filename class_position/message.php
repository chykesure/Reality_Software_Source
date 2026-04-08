<?php
if (isset($_SESSION['message'])&& isset($_SESSION['message'])!=""):
    ?>
   <div class='alert alert-<?=$_SESSION[ 'message_code' ]; ?> p-3' id='one' role='alert'>
        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
            <span aria-hidden='true'>&times;
            </span>
        </button>
        <strong>
            <?=$_SESSION[ 'message' ]; ?>
        </strong>
    </div>
    <?php
    unset($_SESSION['message']);
endif;
?>
