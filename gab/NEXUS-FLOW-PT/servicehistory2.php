<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Service History</title>
    <link rel="stylesheet" href="./styles/servicehistory2.css">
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

    <main class="history-section">
        <h2 class="section-title">Service History</h2>
        
        <div class="history-card">
            <div class="card-header">
                <h3>Past Services</h3>
            </div>
            
            <div class="history-table">
                <div class="table-row header-row">
                    <div class="col col-date">Date</div>
                    <div class="col col-service">Service Done</div>
                    <div class="col col-cost">Cost</div>
                </div>

                <div class="table-row data-row">
                    <div class="col col-date">Sept. 04, 2025</div>
                    <div class="col col-service">Engine Check-up</div>
                    <div class="col col-cost">₱3,500</div>
                </div>

                <div class="table-row data-row empty-row">
                    <div class="col col-date"></div>
                    <div class="col col-service"></div>
                    <div class="col col-cost"></div>
                </div>
                
                </div>
        </div>
    </main>

</body>
</html>