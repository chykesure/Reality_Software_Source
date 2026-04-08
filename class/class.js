window.setTimeout(function () {
  $("#one")
    .fadeTo(500, 0)
    .slideUp(500, function () {
      $(this).remove();
    });
}, 6000);

window.setTimeout(function () {
  $("#mars")
    .fadeTo(500, 0)
    .slideUp(500, function () {
      $(this).remove();
    });
}, 24000);

$(document).ready(function () {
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
          url: "../class/confirm_delete.php",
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
      return false;
    });
  });
});

$("#clad").keyup(function () {
  var clad = $("#clad").val();
  if (
    clad == "SS1" ||
    clad == "SS2" ||
    clad == "SS3" ||
    clad == "SS1A" ||
    clad == "SS1B" ||
    clad == "SS1C" ||
    clad == "SS1D" ||
    clad == "SS2A" ||
    clad == "SS2B" ||
    clad == "SS2C" ||
    clad == "SS2D" ||
    clad == "SS3A" ||
    clad == "SS3B" ||
    clad == "SS3C" ||
    clad == "SS3D" ||
    clad == "ss1" ||
    clad == "ss2" ||
    clad == "ss3" ||
    clad == "ss1a" ||
    clad == "ss1b" ||
    clad == "ss1c" ||
    clad == "ss1d" ||
    clad == "ss2a" ||
    clad == "ss2b" ||
    clad == "ss2c" ||
    clad == "ss2d" ||
    clad == "ss3a" ||
    clad == "ss3b" ||
    clad == "ss3c" ||
    clad == "ss3d"
  ) {
    $(".clad_error").removeClass("d-none");
    $(".clad_error").text("The class Format is SSS not SS .");
    $(".submit_add").prop("disabled", true);
  } else {
    $(".clad_error").addClass("d-none");
    $(".submit_add").prop("disabled", false);
  }
});


$("#clad2").keyup(function () {
  var clad = $("#clad2").val();
  if (
    clad == "SS1" ||
    clad == "SS2" ||
    clad == "SS3" ||
    clad == "SS1A" ||
    clad == "SS1B" ||
    clad == "SS1C" ||
    clad == "SS1D" ||
    clad == "SS2A" ||
    clad == "SS2B" ||
    clad == "SS2C" ||
    clad == "SS2D" ||
    clad == "SS3A" ||
    clad == "SS3B" ||
    clad == "SS3C" ||
    clad == "SS3D" ||
    clad == "ss1" ||
    clad == "ss2" ||
    clad == "ss3" ||
    clad == "ss1a" ||
    clad == "ss1b" ||
    clad == "ss1c" ||
    clad == "ss1d" ||
    clad == "ss2a" ||
    clad == "ss2b" ||
    clad == "ss2c" ||
    clad == "ss2d" ||
    clad == "ss3a" ||
    clad == "ss3b" ||
    clad == "ss3c" ||
    clad == "ss3d"
  ) {
    $(".clad_error2").removeClass("d-none");
    $(".clad_error2").text("The class Format is SSS not SS .");
    $(".submit_edit").prop("disabled", true);
  } else {
    $(".clad_error2").addClass("d-none");
    $(".submit_edit").prop("disabled", false);
  }
});




function clears() {
  swal({
    title: "This Action Can't be Undo",
    text: "",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  }).then((result) => {
    if (result) {
      $.ajax({
        type: "POST",
        url: "../class/clear_class.php",
        data: {
          checking_del: true,
        },
        success: function (data) {
          window.location.reload();
        },
      });
    }
  });
}
var sn = $(".sn").length;
if (sn <= 0) {
  $("#del").hide();
} else {
  $("#del").show();
}
/*    */
$(function () {
  $("#sample_d").DataTable({});
  $("#example2").DataTable({
    paging: true,
    lengthChange: false,
    searching: false,
    ordering: false,
    info: true,
    autoWidth: false,
  });
});
