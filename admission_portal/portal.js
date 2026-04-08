$(document).ready(function () {
  window.setTimeout(function () {
    $("#one")
      .fadeTo(500, 0)
      .slideUp(500, function () {
        $(this).remove();
      });
  }, 6000);

  $("#fname").keyup(function () {
    var query = $(this).val();
    if (query.trim() === "") {
      $("#error").addClass("d-none");
      return;
    }
    $("#error").fadeIn();
    $.ajax({
      type: "POST",
      url: "../admission_portal/check.php",
      dataType: "text",
      data: {
        search: 1,
        q: query,
      },
      success: function (response) {
        if (response === "success") {
          $("#error").addClass("d-none");
          $("#submit").attr("disabled", false);
        } else if (response === "error") {
          swal({
            title: "This Student name is Already in School Register",
            text: "",
            icon: "warning",
            button: "OK",
          });
          $("#error").removeClass("d-none");
          $("#submit").attr("disabled", true);
        }
      },
    });
  });
});

function log() {
  swal({
    title: "Do you want to log out?",
    text: "",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  }).then((result) => {
    if (result) {
      $("#preloader").hide();
      $(".container").hide();
      // Show a success message or any other processing indication if needed
      $("#preloader").show();
      $("html").css("overflow", "hidden");
      // Redirect to the dashboard page after 10 seconds
      setTimeout(function () {
        window.location = "../dashboard/logout.php";
        $("html").css("overflow", "auto");
      }, 4000);
    }
  });
}

$(".Scroll-up").click(function () {
  window.scrollTo({
    top: 0,
    left: 0,
    behavior: "smooth",
  });
});
$(".Scroll-down").click(function () {
  window.scrollTo({
    top: 100000,
    left: 0,
    behavior: "smooth",
  });
});
$("#sick_check").change(function () {
  var get = $(this).val();
  if (get === "Yes") {
    $("#sick_method").attr("required", true);
  } else {
    $("#sick_method").attr("required", false);
  }
});
$(".del_btn").click(function (e) {
  e.preventDefault();
  var del_id = $(this).val();
  swal({
    title: "Are you sure?",
    text: "You won't be able to Undo this Process!",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  }).then((willDelete) => {
    if (willDelete) {
      $.ajax({
        type: "POST",
        url: "../admission_portal/confirm_delete.php",
        data: { del_id: del_id },
        cache: false,
        success: function (response) {
          swal({
            title: "Information Successfully Deleted",
            text: "",
            icon: "success",
            button: "OK",
          }).then((confirmed) => {
            window.location.reload();
          });
        },
      });
    }

    // else {

    // }
    return false;
  });
});

$(window).scroll(function () {
  if (this.scrollY > 500) {
    $(".scroll-up-btn").addClass("show");
  } else {
    $(".scroll-up-btn").removeClass("show");
  }
});
$(".scroll-up-btn").click(function () {
  $("html").animate({ scrollTop: 0 });
});

$(function () {
  $("#sample_d").DataTable({
    pageLength: 100,
  });
  $("#example2").DataTable({
    paging: true,
    lengthChange: false,
    searching: false,
    ordering: false,
    info: true,
    autoWidth: false,
  });
});

// Load JSON data
fetch("../admission_portal/data.json")
  .then((response) => response.json())
  .then((data) => {
    // Get input and datalist elements
    const inputElement = document.getElementById("autocomplete-input");
    const datalistElement = document.getElementById("autocomplete-list");

    // Extract "en_short_name" values from JSON data
    const enShortNames = data.map((item) => item.en_short_name);

    // Populate datalist with options from "en_short_name"
    enShortNames.forEach((name) => {
      const option = document.createElement("option");
      option.value = name;
      datalistElement.appendChild(option);
    });

    // Enable autocomplete
    inputElement.setAttribute("list", "autocomplete-list");
  });
