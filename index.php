<?php
session_start();
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }
$user = htmlspecialchars($_SESSION["user"]);
$time = htmlspecialchars($_SESSION["login_time"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Directory</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="wrap">
    <div class="topbar">
      <span>Logged in as <strong><?= $user ?></strong> since <?= $time ?></span>
      <a href="logout.php">Logout</a>
    </div>

    <h1>Student Directory</h1>
    <p class="sub">Type a name to filter live, or press Search.</p>

    <form id="searchForm" class="controls">
      <input type="text" id="search" placeholder="Search by name..." autocomplete="off">
      <select id="department">
        <option value="">All departments</option>
        <option>Computer Science</option>
        <option>Electrical Engineering</option>
        <option>Business</option>
        <option>Architecture</option>
      </select>
      <button type="submit" id="searchBtn">Search</button>
    </form>

    <p id="status" aria-live="polite"></p>

    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th data-sort="name">Name</th>
            <th data-sort="department">Department</th>
            <th data-sort="email">Email</th>
          </tr>
        </thead>
        <tbody id="results"></tbody>
      </table>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>