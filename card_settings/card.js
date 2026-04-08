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
          url: "../card_settings/confirm_delete.php",
          data: { del_id: del_id },
          cache: false,
          success: function (response) {
            if (response === "complete") {
              swal({
                title: "Information Successfully Deleted",
                text: "",
                icon: "success",
                button: "OK",
              }).then((confirmed) => {
                window.location.reload();
              });
            } else {
              swal({
                title: "Something is Wrong",
                text: "",
                icon: "warning",
                button: "OK",
              });
            }
          },
        });
      }

      // else {

      // }
      return false;
    });
  });
});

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
