<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multan Weather Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* WEATHER DETAILS STYLES */
        .weather-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .weather-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        .weather-detail i {
            color: #4361ee;
            width: 25px;
            text-align: center;
        }
        
        /* FORECAST OPTIONS */
        .forecast-options {
            display: flex;
            justify-content: center;
            margin: 15px 0;
        }
        .forecast-select {
            padding: 8px 15px;
            border-radius: 20px;
            border: 2px solid #ddd;
            background: white;
            font-size: 1rem;
            color: #333;
            cursor: pointer;
            transition: all 0.3s;
        }
        .forecast-select:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 10px rgba(67, 97, 238, 0.2);
        }
        
        /* CHARTS CONTAINER */
        .chart-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .chart-wrapper {
            flex: 1;
            min-width: 300px;
            max-width: 500px;
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .chart-container {
            width: 100%;
            height: 250px;
        }
        .chart-title {
            margin: 0 0 10px 0;
            color: #4361ee;
            font-size: 1rem;
            text-align: center;
        }
        
        /* FORECAST TABLE */
        .forecast-table {
            width: 100%;
            overflow-x: auto;
        }
        .forecast-table table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }
        .forecast-table th, .forecast-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .forecast-table th {
            background: #f5f5f5;
        }
        .weather-icon {
            margin-right: 5px;
        }
        
        /* Serial number column */
        .serial-number {
            width: 40px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .chart-wrapper {
                min-width: 100%;
            }
            .weather-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="pc">
        <nav>
            <ul>
                <li><a class="active" href="index.php"><i class="fa-solid fa-location-arrow"></i></a></li>
                <li><a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a></li>
                <li><a href="world.php"><i class="fa-solid fa-earth-americas"></i></a></li>
                <?php if ($isLoggedIn): ?>
                <li><a href="menu.php" title="Menu">
                    <i class="fa-solid fa-bars icon"></i>
                </a></li>
                <?php else: ?>
                <li><a href="login.php" title="Login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div id="screen">
            <div class="city-name">
                <i class="fas fa-map-pin"></i>
                <h1>Multan Weather</h1>
            </div>
            
            <!-- CURRENT WEATHER CARD -->
            <div class="card current-weather">
                <div class="location">
                    <i class="fas fa-location-dot"></i> <span id="location">Multan, Pakistan</span>
                    <span class="update-time">Last updated: <span id="update-time">--</span></span>
                </div>
                <div id="current">
                    <div class="main">
                        <span id="current-temp">--</span>°C
                        <span id="current-icon">☀️</span>
                    </div>
                    <div class="weather-details">
                        <div class="weather-detail">
                            <i class="fas fa-wind"></i> <span>Wind:</span> <span id="wind">--</span> km/h
                        </div>
                        <div class="weather-detail">
                            <i class="fas fa-tint"></i> <span>Humidity:</span> <span id="humidity">--</span>%
                        </div>
                        <div class="weather-detail">
                            <i class="fas fa-gauge-high"></i> <span>Pressure:</span> <span id="pressure">--</span> hPa
                        </div>
                        <div class="weather-detail">
                            <i class="fas fa-cloud-rain"></i> <span>Precip:</span> <span id="precipitation">--</span> mm
                        </div>
                        <div class="weather-detail">
                            <i class="fas fa-sun"></i> <span>Sunrise:</span> <span id="sunrise">--:--</span>
                        </div>
                        <div class="weather-detail">
                            <i class="fas fa-moon"></i> <span>Sunset:</span> <span id="sunset">--:--</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORECAST OPTIONS -->
            <div class="forecast-options">
                <select class="forecast-select" id="forecast-select">
                    <option value="1" selected>1-Day Forecast</option>
                    <option value="2">2-Day Forecast</option>
                    <option value="3">3-Day Forecast</option>
                    <option value="4">4-Day Forecast</option>
                    <option value="5">5-Day Forecast</option>
                    <option value="6">6-Day Forecast</option>
                    <option value="7">7-Day Forecast</option>
                    <option value="8">8-Day Forecast</option>
                    <option value="9">9-Day Forecast</option>
                    <option value="10">10-Day Forecast</option>
                    <option value="11">11-Day Forecast</option>
                    <option value="12">12-Day Forecast</option>
                    <option value="13">13-Day Forecast</option>
                    <option value="14">14-Day Forecast</option>
                    <option value="15">15-Day Forecast</option>
                    <option value="16">16-Day Forecast</option>
                </select>
            </div>

            <!-- TAB NAVIGATION -->
            <div class="tabs">
                <button class="tab-btn active" data-tab="forecast-tab"><i class="fas fa-table"></i> Forecast Table</button>
                <button class="tab-btn" data-tab="graph-tab"><i class="fas fa-chart-line"></i> Weather Graphs</button>
            </div>

            <!-- FORECAST TABLE TAB -->
            <div class="tab-content active" id="forecast-tab">
                <div class="card forecast-table">
                    <table>
                        <thead>
                            <tr>
                                <th class="serial-number">#</th>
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

            <!-- WEATHER GRAPHS TAB -->
            <div class="tab-content" id="graph-tab">
                <div class="card">
                    <div class="chart-row">
                        <div class="chart-wrapper">
                            <h3 class="chart-title">Temperature Forecast (°C)</h3>
                            <div class="chart-container">
                                <canvas id="temp-chart"></canvas>
                            </div>
                        </div>
                        <div class="chart-wrapper">
                            <h3 class="chart-title">Wind Speed Forecast (km/h)</h3>
                            <div class="chart-container">
                                <canvas id="wind-chart"></canvas>
                            </div>
                        </div>
                        <div class="chart-wrapper">
                            <h3 class="chart-title">Humidity/Pressure/Precipitation</h3>
                            <div class="chart-container">
                                <canvas id="humidity-chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <button id="refresh-btn"><i class="fas fa-sync-alt"></i> Refresh</button>
                <p>Data provided by Open-Meteo</p>
            </div>
        </div>
    </div>

    <script>
        // WEATHER DATA CONFIGURATION
        const API_URL = "https://api.open-meteo.com/v1/forecast?latitude=30.1575&longitude=71.5249&current=temperature_2m,wind_speed_10m,relative_humidity_2m,pressure_msl,weather_code,precipitation&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max,relative_humidity_2m_mean,pressure_msl_mean,sunrise,sunset&timezone=auto";
        
        let weatherData = null;
        let tempChart = null;
        let windChart = null;
        let humidityChart = null;
        const forecastSelect = document.getElementById('forecast-select');

        const WEATHER_ICONS = {
            0: "☀️", 1: "🌤", 2: "⛅", 3: "☁️",
            45: "🌫", 48: "🌫", 51: "🌧", 53: "🌧",
            55: "🌧", 56: "🌧", 57: "🌧", 61: "🌧",
            63: "🌧", 65: "🌧", 66: "🌧", 67: "🌧",
            71: "❄️", 73: "❄️", 75: "❄️", 77: "❄️",
            80: "🌦", 81: "🌦", 82: "🌦", 85: "🌨",
            86: "🌨", 95: "⛈", 96: "⛈", 99: "⛈"
        };

        const WEATHER_DESCRIPTIONS = {
            0: "Clear sky", 1: "Mainly clear", 2: "Partly cloudy", 3: "Overcast",
            45: "Fog", 48: "Rime fog", 51: "Light drizzle", 53: "Moderate drizzle",
            55: "Dense drizzle", 56: "Light freezing drizzle", 57: "Dense freezing drizzle",
            61: "Slight rain", 63: "Moderate rain", 65: "Heavy rain",
            66: "Light freezing rain", 67: "Heavy freezing rain",
            71: "Slight snow", 73: "Moderate snow", 75: "Heavy snow", 77: "Snow grains",
            80: "Slight rain showers", 81: "Moderate rain showers", 82: "Violent rain showers",
            85: "Slight snow showers", 86: "Heavy snow showers",
            95: "Thunderstorm", 96: "Thunderstorm with hail", 99: "Heavy thunderstorm with hail"
        };

        // MAIN WEATHER FUNCTIONS
        async function fetchWeather(days = 16) {
            try {
                const response = await fetch(`${API_URL}&forecast_days=${days}`);
                if (!response.ok) throw new Error("Network response was not ok");
                return await response.json();
            } catch (error) {
                console.error("Error fetching weather:", error);
                throw error;
            }
        }

        function formatTime(isoString) {
            const time = new Date(isoString);
            return time.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function formatDate(isoString) {
            const date = new Date(isoString);
            return date.toLocaleDateString('en-US', { 
                weekday: 'short', 
                month: 'short', 
                day: 'numeric' 
            });
        }

        function createCharts(labels, highTemps, lowTemps, windSpeeds, humidities, pressures, precipitations) {
            const tempCtx = document.getElementById('temp-chart').getContext('2d');
            const windCtx = document.getElementById('wind-chart').getContext('2d');
            const humidityCtx = document.getElementById('humidity-chart').getContext('2d');
            
            // Destroy existing charts if they exist
            if (tempChart) tempChart.destroy();
            if (windChart) windChart.destroy();
            if (humidityChart) humidityChart.destroy();
            
            // Temperature Chart
            tempChart = new Chart(tempCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'High Temp',
                            data: highTemps,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            tension: 0.3,
                            fill: false
                        },
                        {
                            label: 'Low Temp',
                            data: lowTemps,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.3,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            title: {
                                display: true,
                                text: 'Temperature (°C)'
                            }
                        }
                    }
                }
            });
            
            // Wind Speed Chart
            windChart = new Chart(windCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Max Wind Speed',
                            data: windSpeeds,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            title: {
                                display: true,
                                text: 'Wind Speed (km/h)'
                            },
                            beginAtZero: true
                        }
                    }
                }
            });
            
            // Humidity/Pressure/Precipitation Chart
            humidityChart = new Chart(humidityCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Humidity (%)',
                            data: humidities,
                            borderColor: 'rgba(153, 102, 255, 1)',
                            backgroundColor: 'rgba(153, 102, 255, 0.2)',
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Pressure (hPa)',
                            data: pressures,
                            borderColor: 'rgba(255, 159, 64, 1)',
                            backgroundColor: 'rgba(255, 159, 64, 0.2)',
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'y1'
                        },
                        {
                            label: 'Precipitation (mm)',
                            data: precipitations,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'y2'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Humidity (%)'
                            },
                            min: 0,
                            max: 100
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Pressure (hPa)'
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                        y2: {
                            type: 'linear',
                            display: false,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Precipitation (mm)'
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        }
                    }
                }
            });
        }

        function updateForecastTable(dailyData, daysToShow) {
            const tableBody = document.getElementById('forecast-data');
            tableBody.innerHTML = '';
            
            const days = Math.min(daysToShow, dailyData.time.length);
            
            for (let i = 0; i < days; i++) {
                const row = document.createElement('tr');
                const dateStr = i === 0 ? 'Today' : formatDate(dailyData.time[i]);
                
                row.innerHTML = `
                    <td class="serial-number">${i+1}</td>
                    <td>${dateStr}</td>
                    <td>
                        <span class="weather-icon">${WEATHER_ICONS[dailyData.weather_code[i]] || "☁️"}</span>
                        ${WEATHER_DESCRIPTIONS[dailyData.weather_code[i]] || "N/A"}
                    </td>
                    <td>${dailyData.temperature_2m_max[i]}°C</td>
                    <td>${dailyData.temperature_2m_min[i]}°C</td>
                    <td>${dailyData.precipitation_sum[i]} mm</td>
                    <td>${dailyData.wind_speed_10m_max[i]} km/h</td>
                `;
                tableBody.appendChild(row);
            }
        }

        function updateUI(data) {
            const daysToShow = parseInt(forecastSelect.value);
            
            // Current weather
            document.getElementById("current-temp").textContent = data.current.temperature_2m;
            document.getElementById("current-icon").textContent = WEATHER_ICONS[data.current.weather_code] || "☁️";
            document.getElementById("wind").textContent = data.current.wind_speed_10m;
            document.getElementById("humidity").textContent = data.current.relative_humidity_2m;
            document.getElementById("pressure").textContent = data.current.pressure_msl;
            document.getElementById("precipitation").textContent = data.current.precipitation || 0;
            document.getElementById("sunrise").textContent = formatTime(data.daily.sunrise[0]);
            document.getElementById("sunset").textContent = formatTime(data.daily.sunset[0]);
            document.getElementById("update-time").textContent = new Date().toLocaleTimeString();
            
            // Forecast table
            updateForecastTable(data.daily, daysToShow);
            
            // Update charts
            const dayLabels = data.daily.time.slice(0, daysToShow).map(date => 
                formatDate(date).split(',')[0] // Just get weekday
            );
            createCharts(
                dayLabels, 
                data.daily.temperature_2m_max.slice(0, daysToShow), 
                data.daily.temperature_2m_min.slice(0, daysToShow),
                data.daily.wind_speed_10m_max.slice(0, daysToShow),
                data.daily.relative_humidity_2m_mean.slice(0, daysToShow),
                data.daily.pressure_msl_mean.slice(0, daysToShow),
                data.daily.precipitation_sum.slice(0, daysToShow)
            );
        }

        // FORECAST SELECT FUNCTIONALITY
        function setupForecastSelect() {
            forecastSelect.addEventListener('change', async () => {
                try {
                    const days = parseInt(forecastSelect.value);
                    weatherData = await fetchWeather(days);
                    updateUI(weatherData);
                } catch (error) {
                    console.error("Failed to load weather:", error);
                    showError(error);
                }
            });
        }

        // TAB FUNCTIONALITY
        function setupTabs() {
            const tabBtns = document.querySelectorAll('.tab-btn');
            
            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active class from all buttons and contents
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked button and corresponding content
                    btn.classList.add('active');
                    const tabId = btn.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
        }

        function showError(error) {
            document.getElementById("current").innerHTML = `
                <div class="error" style="color:red;padding:20px;text-align:center">
                    Failed to load weather data. Please try again later.
                    <br><small>${error.message}</small>
                </div>
            `;
        }

        // INITIALIZE APP
        async function initWeather() {
            try {
                setupTabs();
                setupForecastSelect();
                const initialDays = parseInt(forecastSelect.value);
                weatherData = await fetchWeather(initialDays);
                updateUI(weatherData);
            } catch (error) {
                console.error("Failed to load weather:", error);
                showError(error);
            }
        }

        // Refresh button
        document.getElementById("refresh-btn").addEventListener("click", initWeather);

        // Start when page loads
        document.addEventListener("DOMContentLoaded", initWeather);
    </script>
</body>
</html>