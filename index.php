<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VTDT Sky</title>
  <link rel="stylesheet" href="style.css">
</head>
<body onload="startTime()">

<?php
  $data = file_get_contents("https://emo.lv/weather-api/forecast/?city=cesis,latvia");
  $weatherData = json_decode($data, true);
?>

<header class="main-header">
  <div class="header-left">
    <span class="menu-icon">
      <svg width="28" height="28" fill="none" stroke="#1976d2" stroke-width="2"><rect x="6" y="8" width="16" height="2" rx="1"/><rect x="6" y="14" width="16" height="2" rx="1"/><rect x="6" y="20" width="16" height="2" rx="1"/></svg>
    </span>
    <span class="vtdt_sky">VTDT Sky</span>
    <span class="location"><img class="gif" src='google-maps.gif'> <?php echo $weatherData['city']['name'] . ", " . $weatherData['city']['country']; ?></span>
  </div>
  <div class="header-center">
    </form>
    <button class="theme-toggle"  id="theme-toggle">Light</button>
  </div>
  <div class="header-right">
    <span class="icon"><img src="notification.gif" alt="Notifications" style="width:22px;"></span>
    <span class="icon"><img src="settings.gif" alt="Settings" style="width:22px;"></span>
  </div>
</header>

<div class="container">
  <div>
    <div class="card current-weather-card">
      <div class="weather-header">
        <span>Current Weather</span>
        <select class="unit-select">
          <option>Celsius and Kilometers</option>
          <option>Fahrenheit and Miles</option>
        </select>
      </div>
      <div id="txt"></div>
      <div class="weather-row">
        <div class="big-temp">
          <span id="set"></span><span class="degree">°C</span>
        </div>
        <div>
          <div id="weather" class="weather-main">
            <?php echo $weatherData['list'][0]['weather'][0]['main']; ?>
          </div>
          <div id="feels_like" class="feels-like"></div>
        </div>
      </div>
      <div id="deg"></div>
    </div>

    <div class="grid-3">
      <div class="card">
        <h2><img class="gif" src='clouds.gif'>Air Quality</h2>
        <div>1</div>
      </div>
      <div class="card">
        <h2><img class="gif" src='wind.gif'>Wind</h2>
        <div><?php echo $weatherData['list'][0]['speed']; ?> km/h</div>
      </div>
      <div class="card">
        <h2><img class="gif" src='humidity.gif'>Humidity</h2>
        <div><?php echo $weatherData['list'][0]['humidity']; ?>%</div>
      </div>
      <div class="card">
        <h2><img class="gif" src='vision.gif'>Visibility</h2>
        <div>10 km</div>
      </div>
      <div class="card">
        <h2><img class="gif" src='air-pump.gif'>Pressure</h2>
        <div><?php echo $weatherData['list'][0]['pressure']; ?> hPa</div>
      </div>
      <div class="card">
        <h2><img class="gif" src='air-pump.gif'>Pressure</h2>
        <div>
          <?php 
            $pressure_hpa = $weatherData['list'][0]['pressure'];
            $pressure_in = round($pressure_hpa * 0.02953, 2);
            echo $pressure_in . " in";
          ?>
        </div>
      </div>
    </div>

    <div class="card sun-moon-summary">
      <h2>Sun & Moon Summary</h2>
      <div class="grid-4">
        <div>
          <div><img class="gif" src='field.gif'></div>
          <div>Sunrise<br>06:28 AM</div>
        </div>
        <div>
          <div><img class="gif" src='moon-rise.gif'></div>
          <div>Moonrise<br>07:46 PM</div>
        </div>
        <div>
          <div><img class="gif" src='sunset.gif'></div>
          <div>Sunset<br>08:05 PM</div>
        </div>
        <div>
          <div><img class="gif" src='moon-set.gif'></div>
          <div>Moonset<br>02:26 AM</div>
        </div>
		        <div>
          <div><img class="gif" src='sun.gif'></div>
          <div>Air Quality<br>1</div>
        </div>
		        <div>
          <div><img class="gif" src='moon.gif'></div>
          <div>Air Quality<br>1</div>
        </div>
      </div>
    </div>
  </div>

  <div class="forecast">
    <div class="forecast-tabs">
      <span class="active">Today</span>
      <span>Tomorrow</span>
      <span>10 Days</span>
    </div>
    <div class="forecast-list">
      <div class="forecast-item">
        <div class="forecast-left">
          <div class="time">3:00PM</div>
          <div class="cond">Partly Cloudy</div>
        </div>
        <div class="forecast-right">
          <div class="top-row">
            <div class="forecast-temp">25.8<span class="degree">°C</span></div>
            <div class="wind">Wind: 8.6 km/h</div>
          </div>
          <div class="humidity">Humidity: 49%</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const weatherData = <?php echo $data; ?>;


function startTime() {
  var today = new Date();
  var h = today.getHours();
  var m = today.getMinutes();
  m = checkTime(m);

  const morn = weatherData.list[0].feels_like.morn;
  const day = weatherData.list[0].feels_like.day;
  const eve = weatherData.list[0].feels_like.eve;
  const night = weatherData.list[0].feels_like.night;

  const morn_t = weatherData.list[0].temp.morn;
  const day_t = weatherData.list[0].temp.day;
  const eve_t = weatherData.list[0].temp.eve;
  const night_t = weatherData.list[0].temp.night;

  const deg = weatherData.list[0].deg;

  let text;
  if (0 <= deg && deg <= 10) { text = "N"; }
  else if (10 < deg && deg <= 80) { text = "N/NE"; }
  else if (80 < deg && deg <= 100) { text = "E"; }
  else if (100 < deg && deg <= 170) { text = "SE"; }
  else if (170 < deg && deg <= 190) { text = "S"; }
  else if (190 < deg && deg <= 260) { text = "SW"; }
  else if (260 < deg && deg <= 280) { text = "W"; }
  else if (280 < deg && deg <= 350) { text = "NW"; }
  else { text = "Unknown"; }

  document.getElementById("deg").innerHTML = "Current wind direction: " + text;
  if(h<12){
    document.getElementById('txt').innerHTML = "Local time: " + h + ":" + m + " AM";
  } else {
    document.getElementById('txt').innerHTML = "Local time: " + (h-12) + ":" + m + " PM";
  };

  if(h>=6 && h<=12){
    document.getElementById('set').innerHTML = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-sunrise"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17h1m16 0h1m-15.4 -6.4l.7 .7m12.1 -.7l-.7 .7m-9.7 5.7a4 4 0 0 1 8 0" /><path d="M3 21l18 0" /><path d="M12 9v-6l3 3m-6 0l3 -3" /></svg>'+ morn_t;
    document.getElementById('feels_like').innerHTML = "Feels like " + morn + "°C";
  } else if(h>=12 && h<=18){
    document.getElementById('set').innerHTML = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-sun"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" /></svg>' + day_t;
    document.getElementById('feels_like').innerHTML = "Feels like " + day + "°C";
  } else if(h>=18 && h<=24){
    document.getElementById('set').innerHTML = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-sunset"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17h1m16 0h1m-15.4 -6.4l.7 .7m12.1 -.7l-.7 .7m-9.7 5.7a4 4 0 0 1 8 0" /><path d="M3 21l18 0" /><path d="M12 3v6l3 -3m-6 0l3 3" /></svg>' + eve_t;
    document.getElementById('feels_like').innerHTML = "Feels like " + eve + "°C";
  } else if(h>=0 && h<=6){
    document.getElementById('set').innerHTML = '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-moon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" /></svg>' + night_t;
    document.getElementById('feels_like').innerHTML = "Feels like " + night + "°C";
  };

  var t = setTimeout(startTime, 500);
}

function checkTime(i) {
  if (i < 10) {i = "0" + i};
  return i;
}
</script>
</body>
</html>

