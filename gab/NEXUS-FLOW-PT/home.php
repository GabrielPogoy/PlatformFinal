<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW Dashboard</title>
    <link rel="stylesheet" href="./styles/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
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
            <a href="profile.php" class="profile-icon"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <!-- Main -->
    <main class="hero-section">
        <div class="content">
            <p class="welcome-text">Welcome to</p>
            <h1>NEXUSFLOW<span class="exclamation">!</span></h1>
            <p class="tagline">The All-In-One Car Care & Commerce Platform</p>
            <p class="description">
                "Manage your car's maintenance, explore rentals, track services, and shop — all in
                one smart and seamless system."
            </p>
            <div class="cta-buttons">
                <a href="about.php" class="btn cta-btn-gold">Get Started</a>
                <a href="services.php" class="btn cta-btn-gold">Explore More</a>
            </div>
        </div>
    </main>
    

    <section class="features-section">
        <div class="feature-grid">
            <div class="feature-item">
                <i class="fas fa-car"></i> Car Rentals
                <span>Rent your ideal car anytime, anywhere.</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-wrench"></i> Maintenance & Repairs
                <span>Book and track maintenance with ease.</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-chart-line"></i> Car Sales & Trade
                <span>Buy or sell vehicles in a secure platform.</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-map-marker-alt"></i> Car Tracking
                <span>Monitor your vehicle's status and performance.</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-credit-card"></i> Payments & Invoices
                <span>Manage all transactions smoothly in one place.</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-tachometer-alt"></i> User Dashboard
                <span>Control everything with a simple, intuitive interface.</span>
            </div>
        </div>
        <p class="quote">"Experience the future of car management — seamless, organized, and built for you."</p>
    </section>

</body>
</html>