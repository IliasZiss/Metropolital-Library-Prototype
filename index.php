<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset = "UTF-8">
    <meta name="viewport" content = "width=device-width, initial-scale=1.0">
    <title> Metropolitan Library - Home </title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: #f20000;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            margin: 15px 0;
            text-align: center;
        }
        nav a {
            text-decoration: none;
            background: #000000;
            color: white;
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 4px;
        }
        nav a:hover {
            background: #f20000;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        
        #map {
            height: 300px;
            width: 100%;
            margin-top: 20px;
            border-radius: 5px;
        }
        img.library-img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>
<body>

  <header>
    <h1>Welcome to the Metropolitan Library</h1>
</header>

<nav>
    <a href = "login.php"> Login </a>
    <a href = "register.php"> Register</a>
</nav>

<div class = "container">
    <h2>About Our Library</h2>
    <p>Welcome to the official portal of our Metropolitan Library. Explore our vast collection of books, make reservations, and manage your borrowings easily. </p>
    <img src="https://www.panteion.gr/wp-content/uploads/2026/06/same4.jpg" alt="Library" class="library-img">
    <h3>Find Us Here</h3>
    <p>Our library is located at Ermou 78, Patras. You can visit us during working hours.</p>
    
    <div id = "map"></div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var lat = 38.24586;
var lng = 21.73697;

var map = L.map('map').setView([lat, lng], 16);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

var market = L.marker([lat, lng]).addTo(map);
market.bindPopup("<b>Metropolitan Library</b><br> Ermou 78, Patras").openPopup()
</script>

</body>
</html>



