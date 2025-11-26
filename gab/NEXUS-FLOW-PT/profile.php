<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - User Profile</title>
    <link rel="stylesheet" href="./styles/profile.css">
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
            <a href="profile.php" class="profile-icon"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <main class="profile-main-content">
        <div class="profile-hero">
            <div class="hero-content">
                <div class="main-logo-circle">
                    <span class="main-logo-icon">⚙️</span>
                    NEXUSFLOW
                </div>
                <div class="hero-text">
                    <h1>NEXUSFLOW</h1>
                    <p class="tagline">THE ALL-IN-ONE CAR CARE & COMMERCE PLATFORM</p>
                </div>
            </div>
            <div class="notification-badges">
                <span class="badge badge-active-services">3 Active Services</span>
                <span class="badge badge-registered-cars">2 Registered Cars</span>
                <span class="badge badge-new-message">1 New Message</span>
            </div>
        </div>

        <div class="dashboard-layout">
            <aside class="sidebar-nav">
                <a href="#" class="sidebar-item">
                    <div class="icon-circle"><i class="fas fa-car"></i></div>
                    My Vehicles
                </a>
                <a href="#" class="sidebar-item">
                    <div class="icon-circle"><i class="fas fa-credit-card"></i></div>
                    Payments
                </a>
                <a href="#" class="sidebar-item">
                    <div class="icon-circle"><i class="fas fa-tools"></i></div>
                    My Services
                </a>
                <a href="#" class="sidebar-item">
                    <div class="icon-circle"><i class="fas fa-cog"></i></div>
                    Settings
                </a>
            </aside>

            <section class="profile-info-panel">
                <ul>
                    <li>• Membership Level: <span class="highlight-level">"Premium Member"</span></li>
                    <li>• Email: nexusflow@gmail.com</li>
                    <li>• Joined: March 2025</li>
                </ul>
            </section>
        </div>

        <p class="bottom-quote">"Keep your car journey flowing — anytime, anywhere with NexusFlow."</p>

    </main>

</body>
</html>