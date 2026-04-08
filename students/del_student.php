<?php
include('../db/dbcon.php');

if (isset($_POST['del_id'])) {
  $delete_id = $_POST['del_id'];
  
  // Use prepared statements to prevent SQL injection
  $sql = "DELETE FROM students WHERE id = ?";
  $stmt = $con->prepare($sql);
  $stmt->bind_param("i", $delete_id);

  if ($stmt->execute()) {
    echo "Record deleted successfully";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $con->close();
}
?>