<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Search</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
    <style>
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
        .forecast-select option {
            padding: 8px;
        }
        .search-container {
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .search-box {
            display: flex;
            margin: 20px 0 30px;
            position: relative;
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.1rem;
        }
        .search-input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid #ddd;
            border-radius: 30px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .search-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 10px rgba(67, 97, 238, 0.2);
        }
        .message {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .error-message {
            color: #e74c3c;
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            background: rgba(231, 76, 60, 0.1);
            border-radius: 5px;
            display: none;
        }
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .tab-btn {
            padding: 12px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tab-btn:hover {
            color: var(--primary);
        }
        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            font-weight: bold;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .forecast-table {
            width: 100%;
            overflow-x: auto;
        }
        .forecast-table table {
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
        .chart-container {
            width: 100%;
            height: 300px;
            margin-top: 20px;
        }
        .spinner {
            display: none;
            border: 3px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 3px solid #4361ee;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="pc">
        <nav>
            <ul>
                <li><a href="index.php"><i class="fa-solid fa-location-arrow"></i></a></li>
                <li><a class="active" href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a></li>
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
            <div class="search-container">
                <h1><i class="fas fa-search-location"></i> Weather Search</h1>
                
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" id="search-input" placeholder="Search city, state or country...">
                </div>
                
                <div class="message">
                    Search for any location to view current weather and forecast
                </div>
                
                <div class="spinner" id="loading-spinner"></div>
                
                <div class="error-message" id="error-message">
                    <i class="fas fa-exclamation-circle"></i> <span id="error-text">Location not found. Please try a different name.</span>
                </div>
                
                <div class="weather-display" id="weather-display" style="display:none">
                    <div class="card current-weather">
                        <div class="location">
                            <i class="fas fa-location-dot"></i> <span id="searched-location">--</span>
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
                    
                    <div class="forecast-options">
                        <select class="forecast-select" id="forecast-select">
                            <option value="1" selected>1-Day Forecast</option>
                            <option value="2">2-Day Forecast</option>
                            <option value="3">3-Day Forecast</option>
                            <option value="4">4-Day Forecast</option>
                            <option value="5">5-Day Forecast</option>
                            <option value="6">6-Day Forecast</option>
                            <option value="7">7-Day Forecast</option>
                        </select>
                    </div>
                    
                    <div class="tabs">
                        <button class="tab-btn active" data-tab="forecast-tab"><i class="fas fa-table"></i> Forecast Table</button>
                        <button class="tab-btn" data-tab="graph-tab"><i class="fas fa-chart-line"></i> Temperature Graph</button>
                    </div>
                    
                    <div class="tab-content active" id="forecast-tab">
                        <div class="card forecast-table">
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
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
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

        const searchInput = document.getElementById('search-input');
        const errorMessage = document.getElementById('error-message');
        const errorText = document.getElementById('error-text');
        const weatherDisplay = document.getElementById('weather-display');
        const loadingSpinner = document.getElementById('loading-spinner');
        const forecastSelect = document.getElementById('forecast-select');
        let weatherChart = null;
        let currentWeatherData = null;
        let currentLocation = null;
        let currentCoords = null;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', () => {
            setupForecastSelect();
            setupTabs();
        });

        // Search functionality
        searchInput.addEventListener('keypress', async (e) => {
            if (e.key === 'Enter') {
                const location = searchInput.value.trim();
                
                if (location.length < 2) {
                    showError({message: "Please enter at least 2 characters"});
                    return;
                }
                
                try {
                    weatherDisplay.style.display = 'none';
                    errorMessage.style.display = 'none';
                    loadingSpinner.style.display = 'block';
                    searchInput.disabled = true;
                    
                    currentCoords = await getCoordinates(location);
                    const days = parseInt(forecastSelect.value);
                    currentWeatherData = await getWeatherData(currentCoords.latitude, currentCoords.longitude, days);
                    currentLocation = currentCoords.name;
                    
                    displayWeather(currentWeatherData, currentLocation);
                    weatherDisplay.style.display = 'block';
                } catch (error) {
                    console.error("Search error:", error);
                    showError(error);
                } finally {
                    loadingSpinner.style.display = 'none';
                    searchInput.disabled = false;
                }
            }
        });

        // Setup forecast select dropdown
        function setupForecastSelect() {
            forecastSelect.addEventListener('change', async () => {
                if (currentCoords) {
                    try {
                        loadingSpinner.style.display = 'block';
                        const days = parseInt(forecastSelect.value);
                        currentWeatherData = await getWeatherData(currentCoords.latitude, currentCoords.longitude, days);
                        displayWeather(currentWeatherData, currentLocation);
                    } catch (error) {
                        console.error("Failed to reload weather:", error);
                        showError(error);
                    } finally {
                        loadingSpinner.style.display = 'none';
                    }
                }
            });
        }

        // API functions
        async function getCoordinates(location) {
            try {
                const response = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(location)}&count=1&language=en&format=json`);
                
                if (!response.ok) throw new Error("Network error while fetching location");
                
                const data = await response.json();
                
                if (!data.results || data.results.length === 0) {
                    throw new Error("Location not found. Try a nearby city or check spelling.");
                }
                
                const result = data.results[0];
                let locationName = result.name;
                if (result.admin1 && result.admin1 !== result.name) locationName += `, ${result.admin1}`;
                if (result.country && result.country !== result.admin1) locationName += `, ${result.country}`;
                
                return {
                    latitude: result.latitude,
                    longitude: result.longitude,
                    name: locationName
                };
            } catch (error) {
                console.error("Geocoding error:", error);
                throw error;
            }
        }

        async function getWeatherData(latitude, longitude, days) {
            try {
                const response = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,wind_speed_10m,relative_humidity_2m,pressure_msl,weather_code,precipitation&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max,sunrise,sunset&timezone=auto&forecast_days=${days}`);
                
                if (!response.ok) {
                    if (response.status === 429) {
                        throw new Error("Too many requests. Please wait a moment and try again.");
                    }
                    throw new Error("Failed to fetch weather data");
                }
                
                return await response.json();
            } catch (error) {
                console.error("Weather data error:", error);
                throw error;
            }
        }

        // Display functions
        function displayWeather(data, location) {
            document.getElementById('searched-location').textContent = location;
            
            const current = data.current;
            document.getElementById('current-temp').textContent = current.temperature_2m;
            document.getElementById('current-icon').textContent = WEATHER_ICONS[current.weather_code] || "☁️";
            document.getElementById('wind').textContent = current.wind_speed_10m;
            document.getElementById('humidity').textContent = current.relative_humidity_2m;
            document.getElementById('pressure').textContent = current.pressure_msl;
            document.getElementById('precipitation').textContent = current.precipitation || 0;
            
            document.getElementById('sunrise').textContent = formatTime(data.daily.sunrise[0]);
            document.getElementById('sunset').textContent = formatTime(data.daily.sunset[0]);
            
            document.getElementById('update-time').textContent = new Date().toLocaleTimeString();
            
            updateForecastTable(data.daily);
            createTemperatureChart(data.daily);
            
            document.getElementById('refresh-btn').onclick = () => {
                searchInput.dispatchEvent(new KeyboardEvent('keypress', {'key': 'Enter'}));
            };
        }

        function updateForecastTable(dailyData) {
            const tableBody = document.getElementById('forecast-data');
            tableBody.innerHTML = '';
            
            const days = parseInt(forecastSelect.value);
            const daysToShow = Math.min(days, dailyData.time.length);
            
            for (let i = 0; i < daysToShow; i++) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${i === 0 ? 'Today' : formatDate(dailyData.time[i])}</td>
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

        function createTemperatureChart(dailyData) {
            const ctx = document.getElementById('weather-chart').getContext('2d');
            const days = parseInt(forecastSelect.value);
            const daysToShow = Math.min(days, dailyData.time.length);
            const labels = dailyData.time.slice(0, daysToShow).map(date => formatDate(date, true));
            
            if (weatherChart) weatherChart.destroy();
            
            weatherChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'High Temp (°C)',
                            data: dailyData.temperature_2m_max.slice(0, daysToShow),
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            tension: 0.3,
                            fill: false
                        },
                        {
                            label: 'Low Temp (°C)',
                            data: dailyData.temperature_2m_min.slice(0, daysToShow),
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.3,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.raw}°C`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { title: { display: true, text: 'Temperature (°C)' } }
                    }
                }
            });
        }

        function setupTabs() {
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    document.getElementById(btn.getAttribute('data-tab')).classList.add('active');
                });
            });
        }

        function formatDate(isoString, short = false) {
            const date = new Date(isoString);
            return short ? date.toLocaleDateString([], { weekday: 'short' }) 
                         : date.toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric' });
        }

        function formatTime(isoString) {
            return new Date(isoString).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function showError(error) {
            errorMessage.style.display = 'block';
            errorText.textContent = error.message || "Location not found. Please try a different name.";
            weatherDisplay.style.display = 'none';
        }
    </script>
</body>
</html>