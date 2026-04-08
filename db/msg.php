<?php
if (isset($_SESSION['msg'])):
  ?>
  <div class="message">
    <strong><?= $_SESSION['msg']; ?></strong>
  </div>
  <?php
  unset($_SESSION['msg']);
endif;
?>