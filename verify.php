<?php
include('config.php');

if(isset($_GET['token'])) {
  $token = $_GET['token'];

  $query = "UPDATE users SET verified = 1 WHERE token = '$token'";
  if(mysqli_query($conn, $query)) {
    echo "<h3>Email verified successfully! ✅</h3>";
    echo "<a href='success.html'>Continue to Dashboard</a>";
  } else {
    echo "<h3>Invalid or expired token.</h3>";
  }
} else {
  echo "<h3>No token provided.</h3>";
}
?>
