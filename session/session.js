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
          url: "../session/confirm_delete.php",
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
        url: "../session/clear_sess.php",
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

$(".actived_add").change(function () {
  var active = $(this).val();

  if (active == "Yes") {
    $.ajax({
      type: "POST",
      url: "../session/session_active_check.php",
      data: {
        checking_active_add: true,
        active: active,
      },
      success: function (data) {
        if (data === "error") {
          $(".save").prop("disabled", true);
          $(".add_error1").removeClass("d-none");
        } else if (data === "success") {
        }
      },
    });
  } else {
    $(".save").prop("disabled", false);
    $(".add_error1").addClass("d-none");
  }
});
$(".closed").click(function () {
  $(".add_error2").addClass("d-none");
});

$(".actived_edit").change(function () {
  var active = $(this).val();
  if (active == "Yes") {
    $.ajax({
      type: "POST",
      url: "../session/session_active_check.php",
      data: {
        checking_active_edit: true,
        active: active,
      },
      success: function (data) {
        if (data === "error") {
          $(".edit").prop("disabled", true);
          $(".add_error2").removeClass("d-none");
        } else if (data === "success") {
        }
      },
    });
  } else {
    $(".edit").prop("disabled", false);
    $(".add_error2").addClass("d-none");
  }
});

/*    */
$(function () {
  $("#sample_d").DataTable({
    pageLength: 5,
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
