<?php include('../dashboard/header.php'); ?>
<div class="content-body">
  <div class="container-fluid">
    <div class="row justify-content-center ">
      <div class="col-8 ">
        <div class="card shadow-lg p-4">
          <? $name = $_SESSION['name']; ?>
          <p class="card-title mb-4 text-gray-800">My Profile</p>


          <?php
          include "../db/dbcon.php";
          $query2 = mysqli_query($con, "select * from login where email='$name' order by id") or die(mysqli_error($con));
          $row2 = mysqli_fetch_array($query2);

          ?>
          <form enctype="multipart/form-data" action="../user/update_profile.php" method="POST">
            <h3 class="text-right text-lg text-gray-600" ><?php echo $row['role']; ?></h3>
            <div class="text-center ">
              <div class="alert bg-primary text-white" role="alert">
                <span class="text-lg"> <i class="fa fa-exclamation-circle " aria-hidden="true"></i>
                  Click on the image below to change your Profile Picture.</span>
              </div>
              <label for="file">
                <img class="profile_pic" src="../user/uploads/<?php echo $row['image_url']; ?>" alt="">
                <div id="display_image" class="d-none"></div>
              </label>
            </div>

            <div class="input-group input-group-lg mt-5 mb-3">
              <input required type="hidden" name="id" value="<?php echo $row2['id']; ?>" class="form-control">
              <div class="input-group-prepend"><span class="input-group-text shadow "> <i class="fa fa-user fa-2x" aria-hidden="true"></i> </span>
              </div>
              <input required type="text" value="<?php echo $row2['Username']; ?>" name="uname" class="form-control">
            </div> 
            <div class="input-group input-group-lg mt-5 mb-3">
              <div class="input-group-prepend"><span class="input-group-text shadow"> <i class="fa fa-envelope fa-2x" aria-hidden="true"></i> </span>
              </div>
              <input required type="email" value="<?php echo $row2['email']; ?>" name="email" class="form-control">
            </div>
            <div class="input-group input-group-lg mt-5 mb-3">
              <div class="input-group-prepend"><span class="input-group-text shadow"> <i class="fa fa-key fa-2x " aria-hidden="true"></i> </span>
              </div>
              <input required type="password" value="<?php echo $row2['password']; ?>" name="pass"
                class="form-control pass">
              <div class="input-group-prepend "><span id="show" class="input-group-text shadow "><i class="fa fa-eye"
                    aria-hidden="true"></i></span>

              </div>

              <div class="input-group input-group-lg mt-1 mb-0">
                
                <input type="hidden" name="img" value="<?php echo $row2['image_url']; ?>">
                <input   type="hidden" value="<?php echo $row2['role']; ?>" name="role" id="role"
                  class="form-control">
              </div>
              <input type="file" hidden name="image" id="file">
            </div>
            <div class="text-center">
              <button name="update" id="" class="btn btn-success  w-50 p-3 shadow-lg btn-lg  mt-3">UPDATE</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php include('../dashboard/footer.php'); ?>
<?php include('../user/message.php'); ?>
<script>
  const pass_field = document.querySelector(".pass");
  const showBtn = document.querySelector("#show");
  showBtn.addEventListener('click', function () {
    if (pass_field.type === "password") {
      pass_field.type = "text";
      showBtn.innerHTML = '<i class="fa fa-eye-slash" aria-hidden="true"></i>';
      showBtn.style.background = "#525f65";
      showBtn.style.color = "#eee";
    }
    else {
      pass_field.type = "password";
      showBtn.innerHTML = '<i class="fa fa-eye" aria-hidden="true"></i>';
      showBtn.style.background = "#e9ecef";
      showBtn.style.color = "#495057";
    }
  });
</script>

<script>
  const image_input = document.querySelector('#file');
  var uploaded_image = "";
  image_input.addEventListener("change", function () {
    const reader = new FileReader();
    reader.addEventListener("load", () => {
      uploaded_image = reader.result;
      document.querySelector("#display_image").style.backgroundImage = `url(${uploaded_image})`
    });
    reader.readAsDataURL(this.files[0]);
  })
</script>
<script>

  $('#file').change(function () {
    var image = $(this).val();
    if (image !== "") {
      $('.profile_pic').addClass('d-none');
      $('#display_image').removeClass('d-none');
    }
  })
</script>