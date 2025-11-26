<?php
session_start();
require "db.php"; // Database connection

$error = "";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, first_name, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $first_name, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["first_name"] = $first_name;
            header("Location: home.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Account not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW Login</title>
    <link rel="stylesheet" href="./styles/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div class="logo">NEXUSFLOW</div>
    </div>
</header>

<main class="login-container">
    <div class="login-card">
        <div class="profile-icon"><i class="fas fa-user-circle"></i></div>
        <p class="card-title">NEXUSFLOW</p>

        <?php if ($error): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>

        <form class="login-form" action="login.php" method="POST">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="example@gmail.com" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <div class="form-options">
                <div class="remember-me">
                    <input type="checkbox" id="remember">
                    <label for="remember">Remember Me</label>
                </div>
                <a href="forgot.php" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit" class="login-btn">Log in</button>
        </form>

        <p class="signup-link">Don't have an account? <a href="signup.php">Signup</a></p>
    </div>
</main>

</body>
</html>
