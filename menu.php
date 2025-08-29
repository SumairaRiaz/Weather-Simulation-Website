<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// echo $_SESSION['role'];exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="img/icon.png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/menu.css" />
  <title>Menu</title>
</head>
<body>

  <div id="alert-bar" class="alert-bar">Loading alerts...</div>


  <div class="pc">
    <!-- Navigation -->
    <nav>
      <ul>
        <li><a href="index.php"><i class="fa-solid fa-location-arrow"></i></a></li>
        <li><a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a></li>
        <li><a href="world.php"><i class="fa-solid fa-earth-americas"></i></a></li>
        <li><a class="active" href="menu.php"><i class="fa-solid fa-bars icon"></i></a></li>
      </ul>
    </nav>

    <!-- Heading -->
    <h3>Menu</h3>

    <!-- Menu Content Box -->
    <div class="return">
      <div class="box">
        <ul class="menu-list">
          <?php if ($_SESSION['role'] == 'admin'): ?>
          <li ><i class="fa-solid fa-user-shield"></i><a href="admin.php" style="text-decoration: none;"> Admin</a></li>
          <?php endif; ?>
          <li><i class="fa-solid fa-user"></i><a href="profile.php"  style="text-decoration: none;"> Profile</a></li>
          <!-- <li><i class="fa-solid fa-gear"></i> <a href="setting.php"> Settings</a></li> -->
          <li><i class="fa-solid fa-info-circle"></i> <a href="about.php"  style="text-decoration: none;"> About</a></li>
          <li><i class="fa-solid fa-comment-dots"></i> <a href="feedback.php"  style="text-decoration: none;">Feedback</a></li>
          <li><i class="fa-solid fa-right-from-bracket"></i> <a href="logout.php"  style="text-decoration: none;"> Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
  <!-- <script src="js/alerts.js"></script> -->
</body>
</html>