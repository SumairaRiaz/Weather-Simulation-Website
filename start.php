<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - WeatherSimulationWebsite</title>
    <link rel="stylesheet" href="css/start.css">
</head>
<body class="start-body">

    <!-- Floating World Map -->
    <img src="img/world.svg" class="world-map" alt="world map">

    <!-- Website Title in corner -->
    <div class="site-title">Weather Simulation Website</div>

    <!-- Animated Welcome Text -->
    <div class="start-container">
        <h1 class="floating-text">Are you ready to explore the weather?</h1>
        <p class="developer">Developed by Sumaira Riaz</p>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "login.php";
        }, 4000); // Redirect after 4 seconds
    </script>
</body>
</html>