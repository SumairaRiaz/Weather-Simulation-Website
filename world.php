<?php
// Start session and check login status
session_start();
$isLoggedIn = isset($_SESSION['user_id']);

// You might also want to add this for debugging:
// error_reporting(0); // Turn off error reporting if you don't want to see notices
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>World Weather</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap");
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
      list-style: none;
      font-family: "Rubik", sans-serif;
    }
    :root {
      --font-color-main: #332464;
      --white-color: #fff;
    }
    body {
      background: url('https://img.freepik.com/free-photo/white-cloud-blue-sky-sea_74190-4488.jpg?ga=GA1.1.2127478490.1731736337&semt=ais_hybrid&w=740') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .pc {
      width: 100%;
      max-width: 800px;
      height: auto;
      margin: 20px;
      border: 1px solid var(--font-color-main);
      border-radius: 40px;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(5px);
      position: relative;
      padding-bottom: 80px;
    }
    nav {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      width: 90%;
      max-width: 400px;
      height: 60px;
      border: 2px solid var(--white-color);
      border-radius: 40px;
      background-color: var(--font-color-main);
      display: flex;
      justify-content: space-around;
      align-items: center;
      z-index: 100;
      padding: 0 15px;
    }
    
    nav ul {
      display: flex;
      width: 100%;
      justify-content: space-between;
      padding: 0 10px;
    }
    
    nav ul li {
      list-style: none;
    }
    
    nav ul li a {
      color: var(--white-color);
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      transition: all 0.3s ease;
    }
    
    nav ul li a.active {
      background-color: var(--white-color);
      color: var(--font-color-main);
    }
    
    nav ul li a:hover {
      transform: translateY(-5px);
    }
    .active {
      background-color: var(--white-color);
      color: var(--font-color-main);
      border-radius: 100px;
      padding: 8px 15px;
    }
    .section {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 40px;
    }
    .date {
      font-weight: 500;
      font-size: 20px;
      color: var(--font-color-main);
    }
    .button {
      font-size: 20px;
      color: var(--font-color-main);
      cursor: pointer;
    }
    .section-box {
      width: 100%;
      padding: 0 20px;
      display: flex;
      justify-content: center;
    }
    .add-section {
      width: 90%;
      max-width: 400px;
      height: 250px;
      top: -500px;
      left: 50%;
      transform: translateX(-50%);
      border-radius: 40px;
      border: 1px solid var(--white-color);
      position: absolute;
      transition: all 0.4s ease-in;
      background-color: var(--font-color-main);
      z-index: 10;
    }
    .add-section.active {
      top: 100px;
    }
    .add-section-title {
      text-align: center;
      color: var(--white-color);
      padding-top: 30px;
    }
    .search {
      margin: 20px auto 0;
      width: 80%;
      height: 40px;
      border-radius: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: var(--white-color);
    }
    .search-icon {
      width: 40px;
      height: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .search-icon i {
      font-size: 18px;
      color: var(--font-color-main);
    }
    .searchinput {
      width: 100%;
      padding: 8px;
      font-size: 15px;
      color: var(--font-color-main);
      border: none;
      outline: none;
      background: transparent;
    }
    .messages {
      color: var(--white-color);
      font-size: 15px;
      text-align: center;
      padding: 20px 0;
      font-weight: 500;
    }
    .normal-message {
      display: block;
    }
    .error-message {
      display: none;
      color: #ff6b6b;
    }
    .added-message {
      display: none;
      color: #51cf66;
    }
    .favorites-container {
      width: 100%;
      padding: 20px;
      display: flex;
      flex-direction: column-reverse; /* This makes new items appear on top */
      gap: 15px;
    }
    .favorite-city {
      width: 100%;
      min-height: 180px;
      border-radius: 40px;
      padding: 20px;
      background-color: var(--font-color-main);
      color: var(--white-color);
      position: relative;
      transition: transform 0.3s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .favorite-city:hover {
      transform: translateY(-5px);
    }
    .city-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }
    .city-name {
      font-size: 20px;
      font-weight: 500;
    }
    .delete-btn {
      background: none;
      border: none;
      color: var(--white-color);
      font-size: 18px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .delete-btn:hover {
      transform: scale(1.2);
    }
    .weather-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 15px 0;
    }
    .weather-temp {
      font-size: 40px;
      font-weight: 500;
    }
    .weather-icon {
      font-size: 50px;
    }
    .weather-details {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      font-size: 14px;
    }
    .detail-item {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .no-favorites {
      text-align: center;
      color: var(--white-color);
      padding: 40px 0;
    }

    @media (max-width: 600px) {
      .pc {
        margin: 10px;
        border-radius: 30px;
      }
      nav {
        width: 90%;
        max-width: 300px;
      }
      nav ul {
        gap: 1pc;
      }
      .section {
        padding: 15px 20px;
      }
      .favorite-city {
        min-height: 160px;
        padding: 15px;
      }
      .weather-temp {
        font-size: 35px;
      }
      .weather-icon {
        font-size: 45px;
      }
    }
  </style>
</head>
<body>
  <div class="pc">
  <nav>
  <ul>
    <li><a href="index.php"><i class="fa-solid fa-location-arrow"></i></a></li>
    <li><a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a></li>
    <li><a class="active" href="world.php"><i class="fa-solid fa-earth-americas"></i></a></li>
    <?php if ($isLoggedIn): ?>
      <li><a href="menu.php"><i class="fa-solid fa-bars"></i></a></li>
    <?php else: ?>
      <li><a href="login.php"><i class="fa-solid fa-right-to-bracket"></i></a></li>
    <?php endif; ?>
  </ul>
</nav>
    <div class="section">
      <div class="date">Loading date...</div>
      <div class="button" id="add-city-btn">
        <i class="fa-solid fa-circle-plus btn-icon"></i>
      </div>
    </div>

    <!-- ADD CITY SECTION -->
    <div class="section-box">
      <div class="add-section" id="add-section">
        <div class="add-section-title">
          <h2>Add a new place</h2>
        </div>
        <div class="search">
          <div class="search-icon"><i class="fa-solid fa-location-dot"></i></div>
          <input class="searchinput" type="text" placeholder="Search city..." id="city-input">
        </div>
        <div class="messages">
          <div class="error-message" id="error-message">City not found</div>
          <div class="normal-message" id="normal-message">Search your city to add</div>
          <div class="added-message" id="added-message">Successfully added ✔</div>
        </div>
      </div>
    </div>

    <!-- FAVORITE CITIES CONTAINER -->
    <div class="favorites-container" id="favorites-container">
      <!-- Favorite cities will be added here -->
    </div>
  </div>

  <script>
    // DOM Elements
    const addCityBtn = document.getElementById('add-city-btn');
    const addSection = document.getElementById('add-section');
    const cityInput = document.getElementById('city-input');
    const errorMessage = document.getElementById('error-message');
    const normalMessage = document.getElementById('normal-message');
    const addedMessage = document.getElementById('added-message');
    const favoritesContainer = document.getElementById('favorites-container');
    const dateElement = document.querySelector('.date');

    // Weather icon mapping
    const WEATHER_ICONS = {
      'Rain': '🌧️',
      'Clear': '☀️',
      'Clouds': '☁️',
      'Snow': '❄️',
      'Thunderstorm': '⛈️',
      'Drizzle': '🌦️',
      'Mist': '🌫️',
      'Fog': '🌫️',
      'Haze': '🌫️'
    };

    // Initialize date
    function updateDate() {
      const now = new Date();
      const options = { year: 'numeric', month: 'long', day: 'numeric' };
      dateElement.textContent = now.toLocaleDateString(undefined, options);
    }
    updateDate();

    // Toggle add city section
    addCityBtn.addEventListener('click', () => {
      addSection.classList.toggle('active');
      const icon = addCityBtn.querySelector('.btn-icon');
      
      if (addSection.classList.contains('active')) {
        icon.className = 'fa-solid fa-circle-xmark';
        cityInput.focus();
      } else {
        icon.className = 'fa-solid fa-circle-plus';
        resetMessages();
      }
    });

    // Load saved cities on page load (in reverse order)
    document.addEventListener('DOMContentLoaded', () => {
      loadFavoriteCities();
    });

    // City search functionality
    cityInput.addEventListener('keypress', async (e) => {
      if (e.key === 'Enter') {
        const cityName = cityInput.value.trim();
        if (cityName) {
          try {
            // Show loading state
            resetMessages();
            cityInput.disabled = true;
            
            // Get weather data
            const weatherData = await getWeatherData(cityName);
            
            // Add to favorites
            addFavoriteCity(weatherData);
            
            // Show success message
            showMessage(addedMessage);
            cityInput.value = '';
          } catch (error) {
            console.error('Error:', error);
            if (error.message === 'City already in favorites') {
              normalMessage.textContent = error.message;
              showMessage(normalMessage);
            } else {
              showMessage(errorMessage);
            }
          } finally {
            cityInput.disabled = false;
          }
        }
      }
    });

    // Get weather data from API
    async function getWeatherData(cityName) {
      const response = await fetch(
        `https://api.openweathermap.org/data/2.5/weather?units=metric&q=${encodeURIComponent(cityName)}&appid=1e3e8f230b6064d27976e41163a82b77`
      );
      
      if (!response.ok) {
        throw new Error('City not found');
      }
      
      const data = await response.json();
      return data;
    }

    // Add city to favorites
    function addFavoriteCity(weatherData) {
      // Get existing favorites
      let favorites = JSON.parse(localStorage.getItem('weatherFavorites')) || [];
      
      // Check if city already exists
      const exists = favorites.some(city => city.id === weatherData.id);
      if (exists) {
        throw new Error('City already in favorites');
      }
      
      // Add new city at the beginning of the array
      favorites.unshift({
        id: weatherData.id,
        name: weatherData.name,
        country: weatherData.sys.country,
        temp: Math.round(weatherData.main.temp),
        weather: weatherData.weather[0].main,
        humidity: weatherData.main.humidity,
        wind: weatherData.wind.speed,
        pressure: weatherData.main.pressure
      });
      
      // Save to localStorage
      localStorage.setItem('weatherFavorites', JSON.stringify(favorites));
      
      // Refresh display
      loadFavoriteCities();
    }

    // Remove city from favorites
    function removeFavoriteCity(cityId) {
      let favorites = JSON.parse(localStorage.getItem('weatherFavorites')) || [];
      favorites = favorites.filter(city => city.id !== cityId);
      localStorage.setItem('weatherFavorites', JSON.stringify(favorites));
      loadFavoriteCities();
    }

    // Load favorite cities from storage (in reverse order)
    function loadFavoriteCities() {
      const favorites = JSON.parse(localStorage.getItem('weatherFavorites')) || [];
      favoritesContainer.innerHTML = '';
      
      if (favorites.length === 0) {
        favoritesContainer.innerHTML = '<p class="no-favorites">No favorite cities yet. Add some!</p>';
        return;
      }
      
      favorites.forEach(city => {
        const cityElement = document.createElement('div');
        cityElement.className = 'favorite-city';
        cityElement.innerHTML = `
          <div class="city-header">
            <div class="city-name">${city.name}, ${city.country}</div>
            <button class="delete-btn" data-city-id="${city.id}">
              <i class="fas fa-times"></i>
            </button>
          </div>
          <div class="weather-info">
            <div class="weather-temp">${city.temp}°C</div>
            <div class="weather-icon">${WEATHER_ICONS[city.weather] || '☁️'}</div>
          </div>
          <div class="weather-details">
            <div class="detail-item">
              <i class="fas fa-wind"></i> ${city.wind} m/s
            </div>
            <div class="detail-item">
              <i class="fas fa-tint"></i> ${city.humidity}%
            </div>
            <div class="detail-item">
              <i class="fas fa-gauge-high"></i> ${city.pressure} hPa
            </div>
            <div class="detail-item">
              <i class="fas fa-cloud"></i> ${city.weather}
            </div>
          </div>
        `;
        
        favoritesContainer.appendChild(cityElement);
      });
      
      // Add event listeners to delete buttons
      document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const cityId = btn.getAttribute('data-city-id');
          removeFavoriteCity(parseInt(cityId));
        });
      });
    }

    // Helper functions for messages
    function resetMessages() {
      errorMessage.style.display = 'none';
      normalMessage.style.display = 'none';
      addedMessage.style.display = 'none';
    }

    function showMessage(element) {
      resetMessages();
      element.style.display = 'block';
      setTimeout(resetMessages, 3000);
    }
  </script>
</body>
</html>