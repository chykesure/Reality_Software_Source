$(document).ready(function () {
  $("#email_val").keyup(function () {
    var query = $(this).val();
    if (query.trim() === "") {
      $(".result_one").empty();
      return;
    }
    $(".result_one").fadeIn();
    $.ajax({
      type: "POST",
      url: "db/validate.php",
      dataType: "text",
      data: {
        search: 1,
        q: query,
      },
      success: function (response) {
        $(".result_one").html(response);
      },
    });
  });
  $("#email_value").keyup(function () {
    var query = $(this).val();
    if (query.trim() === "") {
      $(".result_second").empty();
      return;
    }
    $(".result_second").fadeIn();
    $.ajax({
      type: "POST",
      url: "db/validate.php",
      dataType: "text",
      data: {
        searched: 1,
        q: query,
      },
      success: function (response) {
        $(".result_second").html(response);
      },
    });
  });

  $("#pass_val").keyup(function () {
    var pass = $(this).val();
    var email = $("#email_val").val();
    if (pass.trim() === "") {
      $(".error_one").empty();
      $(".error_one").css("display", "none");
      return;
    }
    $(".error_one").fadeIn();
    $.ajax({
      type: "POST",
      url: "db/validate.php",
      dataType: "text",
      data: {
        checking_pass: 1,
        email: email,
        pass: pass,
      },
      success: function (response) {
        if (response == "error") {
          $(".error_one").css("display", "block");
          $(".error_one").css("background", "#dc3545");
          $(".error_one").html(
            " <i class='fa fa-exclamation-circle'></i> Password not invalid"
          );
        } else {
          $(".error_one").css("display", "block");
          $(".error_one").css("background", "#2FA82F");
          $(".error_one").html(
            " <i class='fa fa-check-circle'></i> Password Verified"
          );
        }
      },
    });
  });

  $("#email_val, #pass_val").keyup(function () {
    $(".status_one").css("display", "none");
    $(".status_one").text("");
    $(".error_one").css("display", "none");
    $(".error_one").text("");
  });

  $("#email_value, #pass_value").keyup(function () {
    $(".status_two").css("display", "none");
    $(".status_two").text("");
    $(".error_two").css("display", "none");
    $(".error_two").text("");
    $(".pass_stats").css("display", "none");
    $(".error_two").text("");
  });
  $("#role_val").change(function () {
    $(".status_one").css("display", "none");
    $(".status_one").text("");
  });

  $("#valid").click(function () {
    var email = $("#email_val").val();
    var pass = $("#pass_val").val();
    var role = $("#role_val").val();
    if (email.trim() === "" && pass.trim() === "" && role === null) {
      $(".status_one").css("display", "block");
      $(".status_one").html("Email, Password & Role are required &#33");
    } else if (email.trim() === "") {
      $(".status_one").css("display", "block");
      $(".status_one").html("Email is required &#33");
    } else if (pass.trim() === "") {
      $(".status_one").css("display", "block");
      $(".status_one").html("Password is required &#33");
    } else if (role === null) {
      $(".status_one").css("display", "block");
      $(".status_one").html("Role is required &#33");
    } else {
      $.ajax({
        type: "POST",
        url: "db/validate.php",
        data: {
          checking: 1,
          email: email,
          pass: pass,
          role: role,
        },
        beforeSend: function () {
          // Show the spinner preloader before the AJAX request
        },
        success: function (response) {
          if (response == "success") {
            // Hide the spinner preloader after the success response
            $("#preloader").hide();
            $(".container").hide();
            // Show a success message or any other processing indication if needed
            $("#preloader").show();
            
            // Redirect to the dashboard page after 10 seconds
            setTimeout(function () {
              window.location = "dashboard/dashboard.php";
            }, 3000);
          } else {
            // Hide the spinner preloader if the response is not a success
            $(".spinner-wrapper").hide();
            $(".status_one").css("display", "block");
            $(".status_one").html(
              "This Role is Not Assigned to this User &#33"
            );
          }
        },
        error: function () {
          // Hide the spinner preloader if an error occurs
          $(".spinner-wrapper").hide();
          $(".error_one").css("display", "block");
          $(".error_one").html(" An error has occurred &#33");
        },
      });
    }
  });

  $("#sign_in").click(function (e) {
    e.preventDefault();
    var email = $("#email_value").val();
    var pass = $("#pass_value").val();
    if (email.trim() === "" && pass.trim() === "") {
      $(".status_two").css("display", "block");
      $(".status_two").html("Email and Password  are required &#33");
    } else if (email.trim() === "") {
      $(".status_two").css("display", "block");
      $(".status_two").html("Email is required &#33");
    } else if (pass.trim() === "") {
      $(".status_two").css("display", "block");
      $(".status_two").html("Password is required &#33");
    } else {
      $.ajax({
        type: "POST",
        url: "db/validate.php",
        data: {
          checking_admission: true,
          email: email,
          pass: pass,
        },
        beforeSend: function () {
          // Show the spinner preloader before the AJAX request
        },
        success: function (response) {
          if (response == "success") {
            // Hide the spinner preloader after the success response
            $("#preloader").hide();
            $(".container").hide();
            // Show a success message or any other processing indication if needed
            $("#preloader").show();
            // Redirect to the dashboard page after 10 seconds
            setTimeout(function () {
              window.location = "admission_portal/student_info.php";
            }, 4000);
          } else {
            // Hide the spinner preloader if the response is not a success
            // $(".spinner-wrapper").hide();
            // $(".status_one").css("display", "block");
            // $(".status_one").text("This Role is Not Assigned to this User");
            $(".pass_stats").css("display", "block");
            $(".pass_stats").html("Password is Invalid &#33");
          }
        },
        error: function () {
          // Hide the spinner preloader if an error occurs
          $(".spinner-wrapper").hide();
          $(".error_one").css("display", "block");
          $(".error_one").html("An error has occurred &#33");
        },
      });
    }
  });
});
