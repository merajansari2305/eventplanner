<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Management – Features</title>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
    url("https://images.unsplash.com/photo-1521737604893-d14cc237f11d");
    background-size:cover;
    background-position:center;
    color:#fff;
    min-height:100vh;
}

header{
    text-align:center;
    padding:50px 20px;
}

header h1{
    font-size:3rem;
    color:#00e5ff;
}

header p{
    max-width:700px;
    margin:15px auto;
    font-size:18px;
    opacity:0.9;
}

.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    padding:40px;
}

.feature-card{
    background:rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:25px;
    text-align:center;
    transition:0.3s;
}

.feature-card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 25px rgba(0,229,255,0.6);
}

.feature-card i{
    font-size:40px;
    color:#00e5ff;
    margin-bottom:15px;
}

.feature-card h3{
    margin-bottom:10px;
}

.feature-card p{
    font-size:14px;
    opacity:0.9;
}

.cta{
    text-align:center;
    padding:40px;
}

.cta a{
    text-decoration:none;
    background:#00e676;
    color:#000;
    padding:15px 30px;
    border-radius:30px;
    font-weight:bold;
    font-size:18px;
}
</style>
</head>

<body>

<header>
    <h1>✨ Event Management Features</h1>
    <p>
        Our AI-powered event management platform helps you plan, manage,
        and execute events smoothly with smart automation and real-time insights.
    </p>
</header>

<section class="features">

    <div class="feature-card">
        <i class="fas fa-calendar-check"></i>
        <h3>Smart Event Planning</h3>
        <p>Create and manage events with AI-generated plans in seconds.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Live Location & Maps</h3>
        <p>Integrated Google Maps for venue and hotel location preview.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-hotel"></i>
        <h3>Hotel Recommendations</h3>
        <p>AI-based hotel suggestions near the event location.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-users"></i>
        <h3>Guest Management</h3>
        <p>Easily manage guest count, seating, and arrangements.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-handshake"></i>
        <h3>Vendor & Activity Management</h3>
        <p>Add vendors, activities, and services in one place.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-share-alt"></i>
        <h3>Easy Sharing</h3>
        <p>Share event plans instantly via WhatsApp or download as PDF.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-wallet"></i>
        <h3>Budget Optimization</h3>
        <p>Plan events efficiently with budget-friendly recommendations.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-robot"></i>
        <h3>AI Assistance</h3>
        <p>AI-powered suggestions for venues, hotels, and event flow.</p>
    </div>

</section>

<div class="cta">
    <a href="index.php">🚀 Back to Eventify</a>
</div>

</body>
</html>