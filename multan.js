const API_URL = "https://api.open-meteo.com/v1/forecast?latitude=30.1575&longitude=71.5249&current=temperature_2m,wind_speed_10m,relative_humidity_2m,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min&timezone=auto&forecast_days=7";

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
    document.getElementById("current-temp").textContent = '${Math.round(current.temperature_2m)}°';
    document.getElementById("weather-main").textContent = WEATHER_DESCRIPTIONS[current.weather_code] || "N/A";
    document.getElementById("humidity").textContent = current.relative_humidity_2m;
    document.getElementById("wind").textContent = Math.round(current.wind_speed_10m);
    
    // Today's forecast (first day in daily data)
    document.getElementById("temp-max-today").textContent = '${Math.round(data.daily.temperature_2m_max[0])}°';
    document.getElementById("temp-min-today").textContent = '${Math.round(data.daily.temperature_2m_min[0])}°';
    document.getElementById("weather-main-today").textContent = WEATHER_DESCRIPTIONS[data.daily.weather_code[0]] || "N/A";
    document.getElementById("current-icon").textContent = getWeatherIcon(data.daily.weather_code[0]);
}

function getWeatherIcon(code) {
    // You can replace these with your own icons if you prefer
    if (code === 0) return "☀️";
    if (code <= 3) return "🌤";
    if (code <= 48) return "🌫";
    if (code <= 67) return "🌧";
    if (code <= 77) return "❄️";
    if (code <= 86) return "🌨";
    return "⛈";
}

function updateForecast(data) {
    const forecastBox = document.getElementById("forecast-box");
    forecastBox.innerHTML = "";
    
    for (let i = 1; i < 7; i++) { // Skip today (index 0) as it's shown separately
        const day = new Date(data.daily.time[i]).toLocaleDateString("en", { weekday: "short" });
        const weatherCode = data.daily.weather_code[i];
        
        const forecastItem = document.createElement("div");
        forecastItem.className = "weather-forecast-box";
        forecastItem.innerHTML = `
            <div class="day-weather">${day}</div>
            <div class="weather-icon-forecast">${getWeatherIcon(weatherCode)}</div>
            <div class="temp-weather">
                <span>${Math.round(data.daily.temperature_2m_max[i])}°</span>/
                <span>${Math.round(data.daily.temperature_2m_min[i])}°</span>
            </div>
            <div class="weather-main-forecast">${WEATHER_DESCRIPTIONS[weather_code] || "N/A"}</div>
        `;
        
        forecastBox.appendChild(forecastItem);
    }
}

async function loadWeather() {
    try {
        const data = await fetchWeather();
        updateCurrentWeather(data);
        updateForecast(data);
    } catch (error) {
        console.error("Error loading weather:", error);
        alert("Failed to load weather data. Please try again later.");
    }
}

// Initialize
document.addEventListener("DOMContentLoaded", loadWeather);