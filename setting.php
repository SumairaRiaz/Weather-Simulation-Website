<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="img/icon.png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/menu.css" />
  <title>Settings</title>
</head>
<body>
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
    <h3>Settings</h3>

    <!-- Settings Content Box -->
    <div class="return" style="display: block;">
      <div class="box">
        <ul class="menu-list">
          <li><i class="fa-solid fa-temperature-high"></i> Temperature Unit: <select><option>Celsius</option><option>Fahrenheit</option></select></li>
          <li><i class="fa-solid fa-wind"></i> Wind Speed Unit: <select><option>km/h</option><option>mph</option></select></li>
          <li><i class="fa-solid fa-palette"></i> Theme: <select><option>Light</option><option>Dark</option></select></li>
          <li><i class="fa-solid fa-language"></i> Language: <select><option>English</option></select></li>
          <li><i class="fa-solid fa-bell"></i> Alerts: <input type="checkbox" checked /> Enable Notifications</li>
          <li><i class="fa-solid fa-location-crosshairs"></i> Use GPS: <input type="checkbox" checked /></li>
          <li><i class="fa-solid fa-rotate-left"></i> <button>Reset to Default</button></li>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>