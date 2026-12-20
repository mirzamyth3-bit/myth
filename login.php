<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user = trim($_POST["username"] ?? "");
  $pass = $_POST["password"] ?? "";

  if ($user === "rahim" && password_verify($pass, $hash)) {
    session_regenerate_id(true);
    $_SESSION["user"] = $user;
    hesder("Location: dashboard.php");
    exit;
  }
  $error = "Wrong username or password";
}
?>
