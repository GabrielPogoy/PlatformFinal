<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Upcoming Services</title>
    <link rel="stylesheet" href="./styles/upcomingservice.css">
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

    <main class="upcoming-section">
        <h2 class="section-title">Upcoming Services Section</h2>
        
        <div class="appointment-card">
            <div class="card-header">
                <h3>Your Upcoming Appointments</h3>
            </div>
            
            <div class="appointment-table">
                <div class="table-row header-row">
                    <div class="col col-date">Date</div>
                    <div class="col col-service">Service</div>
                    <div class="col col-status">Status</div>
                    <div class="col col-action">Action</div>
                </div>

                <div class="table-row data-row">
                    <div class="col col-date">Oct. 18</div>
                    <div class="col col-service">Oil Change</div>
                    <div class="col col-status scheduled">Scheduled</div>
                    <div class="col col-action"><a href="#">View Details</a></div>
                </div>

                <div class="table-row data-row">
                    <div class="col col-date">Nov. 03</div>
                    <div class="col col-service">Tire Rotation</div>
                    <div class="col col-status pending">Pending</div>
                    <div class="col col-action"><a href="#">Pending</a></div>
                </div>
                
                </div>
        </div>
    </main>

</body>
</html>