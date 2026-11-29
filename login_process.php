<?php
session_start();
header("Content-Type: application/json");
require __DIR__ . "/config.php";

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if (!isset($USERS[$username]) || !password_verify($password, $USERS[$username]["hash"])) {
    echo json_encode(["status" => "error", "message" => "Wrong username or password."]);
    exit;
}

// Login OK
session_regenerate_id(true);
$loginTime = date("d M Y, h:i:s A");
$ip        = $_SERVER["REMOTE_ADDR"] ?? "unknown";

$_SESSION["user"]       = $username;
$_SESSION["login_time"] = $loginTime;

// 1) Always save to a log file, so the time is recorded even if email fails
file_put_contents(
    __DIR__ . "/data/login_log.txt",
    "$loginTime | user: $username | IP: $ip\n",
    FILE_APPEND | LOCK_EX
);

// 2) Send the email notification
$to      = $USERS[$username]["email"];
$subject = "New login to Student Directory";
$message = "Hello $username,\n\n"
         . "A login was made to your account.\n\n"
         . "User: $username\n"
         . "Time: $loginTime\n"
         . "IP address: $ip\n\n"
         . "If this was not you, please change your password.";
$headers = "From: $MAIL_FROM\r\nContent-Type: text/plain; charset=UTF-8";

$sent = @mail($to, $subject, $message, $headers);

echo json_encode(["status" => "success", "email_sent" => $sent]);