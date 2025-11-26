<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Service Booking</title>
    <link rel="stylesheet" href="./styles/servicehistory.css">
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

    <main class="booking-section">
        <h2 class="section-title">Service Booking Panel</h2>
        
        <div class="booking-card">
            <div class="card-header">
                <h3>Book a Service</h3>
            </div>
            
            <form class="booking-form-table">
                <div class="form-row">
                    <div class="col-label">Input Field</div>
                    <div class="col-placeholder">Placeholder</div>
                </div>

                <div class="form-row">
                    <div class="col-label">Car Model</div>
                    <div class="col-input">
                        <input type="text" value="Honda" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-label">Service Type</div>
                    <div class="col-input">
                        <input type="text" value="Oil Change, Tire Replacement, Check-Up" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-label">Date & Time</div>
                    <div class="col-input">
                        <input type="text" value="10/7/2025" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-label">Location</div>
                    <div class="col-input">
                        <input type="text" value="NEXUSFLOW Auto Hub, Cebu City" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-label">Notes</div>
                    <div class="col-input">
                        <input type="text" value="Done on time" readonly>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-book">Book Now</button>
                    <button type="button" class="btn btn-cancel">Cancel</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>