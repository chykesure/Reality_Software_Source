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
}, 5000);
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
          url: "../students/confirm_delete.php",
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

// function toogleCheckbox(box) {
//   var id = $(box).attr("value");
//   if ($(box).prop("checked") == true) {
//     var visible = 1;
//     $("#delete_multiple_data").removeClass("d-none");
//     $("#edit_multiple_data").removeClass("d-none");
//   } else {
//     var visible = 0;
//     $("#delete_multiple_data").addClass("d-none");
//     $("#edit_multiple_data").addClass("d-none");
//     $(".check_all").removeClass("d-none");
//   }
//   var data = {
//     search_data: 1,
//     id: id,
//     visible: visible,
//   };
//   $.ajax({
//     type: "post",
//     url: "../students/student_delete_check.php",
//     data: data,
//     success: function (response) {},
//   });
// }

// Wait for the document to be fully loaded before running the script
$(document).ready(function () {
  // Attach a click event handler to the "Delete Multiple Students" button
  $("#delete_multiple_data").click(function (e) {
    e.preventDefault();

    // Create an array to store the IDs of selected students
    var selectedStudentIds = [];

    // Loop through all checkboxes with the class "checkItem"
    $(".checkItem:checked").each(function () {
      selectedStudentIds.push($(this).val());
    });

    // Check if any checkboxes were selected
    if (selectedStudentIds.length === 0) {
      // Show an error message to the user
      alert("Please select at least one student to delete.");
      return;
    }

    // Show a confirmation dialog using SweetAlert
    swal({
      title: "Are you sure?",
      text: "You won't be able to Undo this Process!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        // Send an AJAX request to delete the selected students
        $.ajax({
          type: "POST",
          url: "../students/student_delete_check.php",
          data: {
            checking_del: true,
            id: selectedStudentIds,
          },
          success: function (response) {
            // Reload the page after successful deletion
            window.location.reload();
          },
        });
      }
    });
  });
});

$("#checkAll").click(function () {
  if ($(this).is(":checked")) {
    $(".checkItem").prop("checked", true);
    $(".both").removeClass("d-none");
    $(".select-error").addClass("d-none");
  } else {
    $(".checkItem").prop("checked", false);
    $(".both").addClass("d-none");
    $(".select-error").addClass("d-none");
  }
});
$(".checkItem").click(function () {
  var id = [];
  $(".checkItem:checked").each(function () {
    id.push($(this).val());
  });
  var ner = id.length;
  if (ner > 1) {
    $(".both").removeClass("d-none");
    $(".select-error").addClass("d-none");
  } else if (ner === 0) {
    $(".select-error").addClass("d-none");
    $(".both").addClass("d-none");
  } else {
    $(".select-error").removeClass("d-none");
    $(".both").addClass("d-none");
  }
});

$(".edit_class").change(function () {
  $(".multiple_error").addClass("d-none");
});
$("#edit_btn").click(function () {
  var id = [];
  // Loop through all checkboxes with the class "checkItem"
  $(".checkItem:checked").each(function () {
    id.push($(this).val());
  });
  var clas = $(".edit_class").val();
  if (clas !== null) {
    $(".multiple_error").addClass("d-none");
    $.ajax({
      type: "POST",
      url: "../students/edit_multiple_student.php",
      data: {
        checking_edit_multiple: true,
        clas: clas,
        id: id,
      },
      success: function (response) {
        if (response == "success") {
          window.location.reload();
        } else {
          swal({
            title: "Operation Failed",
            text: "",
            icon: "error",
            button: "OK",
          });
        }
        $("#closed").trigger("click");
        $("#delete_multiple_data").addClass("d-none");
        $("#edit_multiple_data").addClass("d-none");
      },
    });
  } else {
    $(".multiple_error").removeClass("d-none");
  }
});
$(".reg").dblclick(function () {
  $(this).prop("readonly", false);
});
$(".reg").blur(function () {
  $(this).prop("readonly", true);
});
var sn = $(".sn").length;
if (sn <= 0) {
  $(".check_bg").hide();
} else {
  $(".check_bg").show();
}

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
/*    */
$(function () {
  $("#sample_d").DataTable({
    pageLength: 10000,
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
