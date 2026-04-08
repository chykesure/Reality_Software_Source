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
          url: "../principal_signature/confirm.php",
          data: { del_id: del_id },
          cache: false,
          success: function (response) {
            swal({
              title: response,
              text: "",
              icon: "success",
              button: "OK",
            }).then((confirmed) => {
          window.location.reload();
              $(".add_btn").show();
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


$(document).ready(function () {
  var sn = $('.sn').text();
  if (sn > 0) {
    $('.add_btn').hide();
  }
  else {
    $(".add_btn").show();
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
