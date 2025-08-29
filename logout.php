<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logout</title>
  <link rel="stylesheet" href="css/logout.css">
</head>
<body>
  <div class="wrapper fade-in">
    <div class="logout-card">
      <h2>Are you sure you want to logout?</h2>
      <div class="logout-buttons">
        <button onclick="window.location.href='logoutBackend.php'">Yes, Logout</button>
        <button onclick="window.location.href='index.php'">Cancel</button>
      </div>
    </div>
  </div>

  <script src="js/logout.js"></script>
</body>
</html>