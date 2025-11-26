<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Recommended Services</title>
    <link rel="stylesheet" href="./styles/recommendedservice.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <span class="logo-icon">⚙️</span>
            NEXUSFLOW
        </div>
        <nav class="nav-links">
           <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Service</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="auth-buttons">
            <a href="index.php" class="btn btn-logout">Log out</a>
            <a href="profile.php" class="profile-icon"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <main class="recommended-section">
        <h2 class="section-title">Recommended Services</h2>
        
        <div class="recommendations-grid">
            <div class="service-recommendation">
                <div class="service-image">
                    </div>
                <h3>Oil Change</h3>
                <ul>
                    <li>Recommended on Oct 25, 2025</li>
                    <li>Your last oil change was months ago. It's time for a check-up.</li>
                </ul>
            </div>

            <div class="service-recommendation">
                <div class="service-image">
                    </div>
                <h3>Tire Check</h3>
                <ul>
                    <li>Recommended on Oct 25, 2025</li>
                    <li>Ensure proper tire pressure and tread depth for safety.</li>
                </ul>
            </div>

            <div class="service-recommendation">
                <div class="service-image">
                    </div>
                <h3>Battery Replacement</h3>
                <ul>
                    <li>Recommended on Oct 25, 2025</li>
                    <li>Your car battery is nearing its end-of-life.</li>
                </ul>
            </div>
        </div>

        <div class="action-buttons">
            <button class="btn btn-book-now"><a href="submitted.php">Book now</a></button>
            <button class="btn btn-schedule"><a href="contact.php">Schedule Booking</a></button>
        </div>
    </main>

</body>
</html>