var sess = $("#session").val();
$("#fetchval").click(function (e) {
  e.preventDefault();
  var name = $("#searchBox").val();
  var sess = $("#session").val();
  var term = $("#term").val();
  if (name === "" || sess === "" || term === "") {
    swal({
      title: "Please Fill the Fields",
      text: "",
      icon: "warning",
      button: "Ok",
    });
  } else {
    $.ajax({
      type: "POST",
      url: "../exams/js_first_fetch_info.php",
      data: { name: name, sess: sess, term: term },
      cache: false,
      success: function (response) {
         window.scrollTo({
           top: 500,
           left: 0,
           behavior: "smooth",
         });
        $("#fetch_info").html(response);
        
      },
    });
  }
});
