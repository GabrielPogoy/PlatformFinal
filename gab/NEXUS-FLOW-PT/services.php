<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Car Care & Maintenance</title>
    <link rel="stylesheet" href="./styles/services.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <span class="logo-icon">⚙️</span>
            NEXUSFLOW
        </div>
        <nav class="nav-links">
           <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Service</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="auth-buttons">
            <a href="index.php" class="btn btn-logout">Log out</a>
            <a href="upcomingservice.php" class="profile-icon"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <main class="service-hero">
        <div class="hero-content">
            <h1>Car Care & Maintenance</h1>
            <p class="hero-tagline">
                Keep your car in top condition — track, schedule, and book trusted services in just a few clicks.
            </p>
        </div>
    </main>

    <section class="service-details-section">
        <div class="service-grid">
            
            <div class="service-card">
                <p class="card-title">Service Booking Panel</p>
                <div class="card-image booking-image">
                    </div>
                <a href="upcomingservice.php" class="btn card-btn">Click Here!</a>
            </div>

            <div class="service-card">
                <p class="card-title">Upcoming Services Section</p>
                <div class="card-image upcoming-image">
                    </div>
                <a href="upcomingservice.php" class="btn card-btn">Click Here!</a>
            </div>

            <div class="service-card">
                <p class="card-title">Service History</p>
                <div class="card-image history-image">
                    </div>
                <a href="upcomingservice.php" class="btn card-btn">Click Here!</a>
            </div>

            <div class="service-card">
                <p class="card-title">Recommended Services</p>
                <div class="card-image recommended-image">
                    </div>
                <a href="upcomingservice.php" class="btn card-btn">Click Here!</a>
            </div>

        </div>
    </section>

</body>
</html>