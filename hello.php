<!DOCTYPE html>
<html>
<head>
    <title>Weather Dashboard</title>
    <link rel="stylesheet" href="css/hello.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-cloud-sun"></i> Multan Weather Dashboard</h1>
        
        <!-- Current Weather -->
        <div class="card current-weather">
            <div class="location">
                <i class="fas fa-location-dot"></i> Multan, Pakistan
                <span class="update-time">Last updated: <span id="update-time">--</span></span>
            </div>
            <div id="current">
                <div class="main">
                    <span id="current-temp">--</span>°C
                    <span id="current-icon">☀️</span>
                </div>
                <div class="details">
                    <div><i class="fas fa-wind"></i> <span id="wind">--</span> km/h</div>
                    <div><i class="fas fa-tint"></i> <span id="humidity">--</span>%</div>
                    <div><i class="fas fa-gauge-high"></i> <span id="pressure">--</span> hPa</div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="forecast-tab"><i class="fas fa-table"></i> 14-Day Forecast</button>
            <button class="tab-btn" data-tab="graph-tab"><i class="fas fa-chart-line"></i> Temperature Graph</button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content active" id="forecast-tab">
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Condition</th>
                            <th>High</th>
                            <th>Low</th>
                            <th>Precip</th>
                            <th>Wind</th>
                        </tr>
                    </thead>
                    <tbody id="forecast-data">
                        <!-- Filled by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-content" id="graph-tab">
            <div class="card">
                <div class="chart-container">
                    <canvas id="weather-chart"></canvas>
                </div>
            </div>
        </div>

        <div class="footer">
            <button id="refresh-btn"><i class="fas fa-sync-alt"></i> Refresh Data</button>
            <p>Data provided by Open-Meteo</p>
        </div>
    </div>

    <script src="js/hello.js"></script>
</body>
</html>