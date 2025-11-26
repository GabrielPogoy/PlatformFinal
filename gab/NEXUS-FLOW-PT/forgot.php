<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];

  $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  if (mysqli_num_rows($query) > 0) {
    // generate reset token
    $token = bin2hex(random_bytes(50));
    mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");

    // automatically redirect to reset password page
    echo "<script>
      window.location.href = 'forgotpass2.php?token=$token';
    </script>";
  } else {
    echo "<script>alert('Email not found.');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Forgot Password</title>
    <link rel="stylesheet" href="./styles/forgot.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="navbar">
        <div class="navbar-left">
            <div class="logo">
                <span class="logo-icon">⚙️</span>
                NEXUSFLOW
            </div>
        </div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Service</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <main class="forgot-container">
        <div class="car-background-half"></div>
        
        <div class="forgot-card">
            <p class="card-title">Forgot Password</p>
            <p class="card-subtitle">No worries, we'll send you reset instructions.</p> 

            <!-- Corrected form -->
            <form class="forgot-form" method="POST" action="">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" placeholder="example@gmail.com" required>

                <button type="submit" class="next-btn">Next</button>
            </form>
        </div>
    </main>

</body>
</html>
