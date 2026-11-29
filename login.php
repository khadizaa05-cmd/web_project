<?php
session_start();
if (isset($_SESSION["user"])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="wrap login-box">
    <h1>Login</h1>
    <p class="sub">Sign in to open the student directory.</p>

    <form id="loginForm">
      <label for="username">Username</label>
      <input type="text" id="username" required autocomplete="username">

      <label for="password">Password</label>
      <input type="password" id="password" required autocomplete="current-password">

      <button type="submit" id="loginBtn">Login</button>
      <p id="loginMsg" aria-live="polite"></p>
    </form>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $("#loginForm").on("submit", function (e) {
      e.preventDefault();
      $("#loginBtn").prop("disabled", true).text("Logging in...");
      $("#loginMsg").text("").removeClass("error");

      $.ajax({
        url: "login_process.php",
        method: "POST",
        dataType: "json",
        data: { username: $("#username").val(), password: $("#password").val() }
      })
      .done(function (res) {
        if (res.status === "success") {
          window.location.href = "index.php";
        } else {
          $("#loginMsg").text(res.message).addClass("error");
          $("#loginBtn").prop("disabled", false).text("Login");
        }
      })
      .fail(function () {
        $("#loginMsg").text("Server error. Check that PHP is running.").addClass("error");
        $("#loginBtn").prop("disabled", false).text("Login");
      });
    });
  </script>
</body>
</html>
