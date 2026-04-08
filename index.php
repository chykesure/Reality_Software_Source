<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/index.css" />
    <link rel="stylesheet" href="poppins/stylesheet.css" />
    <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="images/pngwing.com.png">
    <link rel="stylesheet" href="all.min.css" />
    <title>REALITY HIGH SCHOOL </title>
  </head>
  <body>
    <!-- Add the following HTML at the appropriate place in your webpage -->
    <div id="preloader">
      <div class="loader">
        <h3 class="word">Loading..</h3>
        <svg class="circular" viewBox="25 25 50 50">
          <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
        </svg>
      </div>
    </div>
    <div class="container">
      <div class="forms-container">
        <div class="signin-signup">
          <div class="message"></div>
          <form class="sign-in-form">
            <h2 class="title">ADMIN LOGIN</h2>
            <div class="status_one">
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email_val" placeholder="Email" />
            </div>
            <div class="result_one"></div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" id="pass_val" placeholder="Password" />
            </div>
            <div class="error_one">
            </div>
            <div>
              <div class="input-select">
                <i class="fas fa-user"></i>
                <select name="" id="role_val">
                  <option selected disabled value="" class="role_one">Role</option>
                  <option value="Admin">
                    Admin
                  </option>
                  <option value="Staff">Staff</option>
                </select>
              </div>
            </div>
            <input type="button" id="valid" value="Login" class="btn solid shadow" />
          </form>
          <form action="#" class="sign-up-form">
            <h2 class="title">Admission Portal</h2>
            <div class="status_two">
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email_value" placeholder="Email" id="email" />
            </div>
            <div class="result_second">
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" id="pass_value" placeholder="Password" />
            </div>
            <div class="pass_stats">
            </div>
            <input type="button" id="sign_in" class="btn shadow" value="Sign in" />

          </form>
        </div>
      </div>
      <div class="panels-container">
        <div class="panel left-panel">
          <div class="content">
            <!-- <h2>Reality Group of Schools</h2> -->
            <h2>REALITY HIGH SCHOOL </h2>
            <p>
              <!-- Lorem ipsum, dolor sit amet consectetur adipisicing elit. Debitis,
              ex ratione. Aliquid! -->
            </p>
            <button class="btn-1 transparent" id="sign-up-btn">Admission Portal</button>
          </div>
          <div class="animated">
            <img src="images/register.svg" class="image" alt="" />
          </div>
        </div>
        <div class="panel right-panel">
          <div class="content">
            <!-- <h2>Reality Group of Schools</h2> -->
            <h2>REALITY HIGH SCHOOL </h2>
            <p>
              <!-- Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum
              laboriosam ad deleniti. -->
            </p>
            <button class="btn-1 transparent" id="sign-in-btn">Admin Login</button>
          </div>
          <div class="animated">
            <img src="images/register.svg" class="image" alt="" />
          </div>
        </div>
      </div>
    </div>
  </body>
  <script src="js/jquery-3.6.1.min.js"></script>
  <script src="js/validate.js"></script>
  <script>
    const sign_in_btn = document.querySelector("#sign-in-btn");
    const sign_up_btn = document.querySelector("#sign-up-btn");
    const container = document.querySelector(".container");

    sign_up_btn.addEventListener("click", () => {
      container.classList.add("sign-up-mode");
    });

    sign_in_btn.addEventListener("click", () => {
      container.classList.remove("sign-up-mode");
    });

  </script>

  <script>
    window.setTimeout(function () {
      $(".message").fadeTo(500, 0).slideUp(500, function () {
        $(this).remove();
      });
    }, 4000);

  </script>

</html>