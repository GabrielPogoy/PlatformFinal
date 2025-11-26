<?php
include 'config.php';

// Initialize variables
$error = "";
$success = "";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists
    $query = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token'");
    if (mysqli_num_rows($query) == 0) {
        $error = "Invalid or expired token!";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $newPass = $_POST['new_password'];
        $confirmPass = $_POST['confirm_password'];

        if ($newPass === $confirmPass) {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$hashed', reset_token=NULL WHERE reset_token='$token'");
            
            $success = "Password reset successfully!";
        } else {
            $error = "Passwords do not match!";
        }
    }
} else {
    $error = "No token provided!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW - Reset Password</title>
    <link rel="stylesheet" href="styles/forgotpass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
/* ---------------- POPUP STYLE ---------------- */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease-in-out;
}

.popup-box {
    background: #fff8f8;
    width: 350px;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    font-family: Arial;
    color: #333;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.popup-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}

.popup-message {
    margin-bottom: 20px;
}

.popup-btn {
    background: #7a2e2e;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 30px;
    font-size: 15px;
    cursor: pointer;
}

.popup-btn:hover {
    background: #5a1f1f;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>

</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div class="logo"><span class="logo-icon">⚙️</span>NEXUSFLOW</div>
    </div>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Service</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main class="reset-container">
    <div class="car-background-half"></div>

    <div class="reset-card">
        <p class="card-title">Reset Password</p>
        <p class="card-subtitle">Enter your new password below.</p>

        <?php if (!empty($error)): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (empty($success)): ?>
            <form class="reset-form" method="POST" action="">
                <label for="new-password">New Password:</label>
                <input type="password" id="new-password" name="new_password" required>

                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm_password" required>

                <button type="submit" class="reset-btn">Reset Password</button>
            </form>
        <?php endif; ?>

        <a href="login.php" class="back-to-login">Back to login</a>
    </div>
</main>

<?php if (!empty($success)): ?>
<div class="popup-overlay" id="popup">
    <div class="popup-box">
        <div class="popup-title">Success</div>
        <div class="popup-message"><?php echo $success; ?></div>
        <button class="popup-btn" onclick="closePopup()">OK</button>
    </div>
</div>

<script>
function closePopup() {
    document.getElementById("popup").style.display = "none";
    window.location.href = "login.php";
}
</script>
<?php endif; ?>

</body>
</html>
