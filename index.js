// Weather App with 14-Day Forecast and Graph
const API_URL = "https://api.open-meteo.com/v1/forecast?latitude=30.1575&longitude=71.5249&current=temperature_2m,wind_speed_10m,relative_humidity_2m,pressure_msl,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max&timezone=auto&forecast_days=14";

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

let weatherChart;

async function fetchWeather() {
    try {
        const response = await fetch(API_URL);
        if (!response.ok) throw new Error("Network response was not ok");
        return await response.json();
    } catch (error) {
        console.error("Error fetching weather:", error);
        throw error;
    }
}

function updateCurrentWeather(data) {
    const current = data.current;
    document.getElementById("current-temp").textContent = current.temperature_2m;
    document.getElementById("current-icon").textContent = WEATHER_ICONS[current.weather_code] || "☁️";
    document.getElementById("wind").textContent = current.wind_speed_10m;
    document.getElementById("humidity").textContent = current.relative_humidity_2m;
    document.getElementById("pressure").textContent = current.pressure_msl;
}

function createChart(data) {
    const ctx = document.getElementById('weather-chart').getContext('2d');
    const dates = data.daily.time.map(date => new Date(date).toLocaleDateString('en', { weekday: 'short' }));
    const maxTemps = data.daily.temperature_2m_max;
    const minTemps = data.daily.temperature_2m_min;

    if (weatherChart) {
        weatherChart.destroy();
    }

    weatherChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'High Temp (°C)',
                    data: maxTemps,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'Low Temp (°C)',
                    data: minTemps,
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
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '${context.dataset.label}: ${context.raw}°C';
                        }
                    }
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
}

function updateForecastTable(data) {
    const tableBody = document.getElementById('forecast-data');
    tableBody.innerHTML = '';

    data.daily.time.forEach((date, index) => {
        const row = document.createElement('tr');
        const day = new Date(date).toLocaleDateString('en', { weekday: 'short', month: 'short', day: 'numeric' });
        const weatherCode = data.daily.weather_code[index];
        
        row.innerHTML = `
            <td>${day}</td>
            <td class="weather-cell">
                <span>${WEATHER_ICONS[weatherCode] || "☁️"}</span>
                <span>${WEATHER_DESCRIPTIONS[weatherCode] || "N/A"}</span>
            </td>
            <td>${data.daily.temperature_2m_max[index]}°C</td>
            <td>${data.daily.temperature_2m_min[index]}°C</td>
            <td>${data.daily.precipitation_sum[index]} mm</td>
            <td>${data.daily.wind_speed_10m_max[index]} km/h</td>
        `;
        tableBody.appendChild(row);
    });
}

function updateTimestamp() {
    const now = new Date();
    document.getElementById('update-time').textContent = now.toLocaleString();
}

async function loadWeather() {
    try {
        const data = await fetchWeather();
        updateCurrentWeather(data);
        createChart(data);
        updateForecastTable(data);
        updateTimestamp();
    } catch (error) {
        alert("Failed to load weather data. Please try again later.");
        console.error(error);
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', loadWeather);
document.getElementById('refresh-btn').addEventListener('click', loadWeather);

// Auto-refresh every 30 minutes
setInterval(loadWeather, 1800000);




// (Keep all previous weather data fetching and processing code)

// Add these new tab functions
function setupTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons and contents
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active class to clicked button and corresponding content
            btn.classList.add('active');
            const tabId = btn.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
}

// Initialize the app
document.addEventListener('DOMContentLoaded', () => {
    setupTabs();
    loadWeather();
});

// (Keep the rest of your existing JavaScript code)