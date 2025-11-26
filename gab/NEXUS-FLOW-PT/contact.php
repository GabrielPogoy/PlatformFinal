<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Contact Us</title>
    <link rel="stylesheet" href="./styles/contact.css">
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

    <main>
        <div class="contact-hero">
            <div class="hero-text">
                <h1>CONTACT US</h1>
                <h2>Get in Touch</h2>
                <p>"We're here to help you with all your car care and commerce needs."</p>
            </div>
        </div>

        <section class="contact-details-section">
            <div class="info-panel">
                <div class="info-group">
                    <h3>Location:</h3>
                    <ul>
                        <li>Lapu-lapu, Cebu City</li>
                        <li>Cordova, Cebu City</li>
                    </ul>
                </div>
                <div class="info-group">
                    <h3>Phone:</h3>
                    <ul>
                        <li>09091112234</li>
                        <li>123456</li>
                    </ul>
                </div>
                <div class="info-group">
                    <h3>Email:</h3>
                    <ul>
                        <li>nexusflow@gmail.com</li>
                    </ul>
                </div>
                <div class="info-group">
                    <h3>Open Hours: <span class="open-everyday">(Open Everyday)</span></h3>
                    <p>Morning</p>
                    <ul>
                        <li>8:00 - 11:00 a.m</li>
                    </ul>
                    <p>Afternoon</p>
                    <ul>
                        <li>1:00 - 10:00 p.m</li>
                    </ul>
                </div>
            </div>

            <div class="form-panel">
                <h3>Send A Message</h3>
                <form class="contact-form">
                    <label for="name">Name</label>
                    <input type="text" id="name">

                    <label for="email">Email Address</label>
                    <input type="email" id="email">

                    <label for="message">Message</label>
                    <textarea id="message"></textarea>

                    <button type="submit" class="send-btn"><a href="submitted.php">Send</a></button>
                </form>
            </div>
        </section>
    </main>

</body>
</html>