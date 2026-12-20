<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $_SESSION["reg"]["email"] = trim($_POST["email"]);
  header("Location: step2.php");
  exit;
}
?>
<form method="post">
  Email: <input type="text" name="email">
  <input type="submit" value="Next">
</form>
