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
          url: "../subject/confirm_del.php",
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
        url: "../subject/clear_sub.php",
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
