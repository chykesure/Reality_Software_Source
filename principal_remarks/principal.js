$(document).ready(function () {
  $('.del_btn').click(function (e) {
    e.preventDefault()
    var del_id = $(this).val()
    swal({
      title: 'Are you sure?',
      text: "You won't be able to Undo this Process!",
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        $.ajax({
          type: 'POST',
          url: '../principal_remarks/confirm_delete.php',
          data: { del_id: del_id },
          cache: false,
          success: function (response) {
            swal({
              title: 'Information Successfully Deleted',
              text: '',
              icon: 'success',
              button: 'OK',
            }).then((confirmed) => {
              window.location.reload()
            })
          },
        })
      }

      // else {

      // }
      return false
    })
  })
})

/*  Table Js  */
$(function () {
  $('#sample_d').DataTable({
    pageLength: 5,
  })
  $('#example2').DataTable({
    paging: true,
    lengthChange: false,
    searching: false,
    ordering: false,
    info: true,
    autoWidth: false,
  })
})
