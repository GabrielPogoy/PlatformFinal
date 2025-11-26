<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

require "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first = trim($_POST["first_name"]);
    $last = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $pass = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if (!isset($_POST["terms"])) {
        $error = "You must agree to the Terms of Service.";
    } elseif ($pass !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first, $last, $email, $hashed);

            if ($stmt->execute()) {
                $success = "Account created successfully!";
            } else {
                $error = "SQL Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUSFLOW Signup</title>
    
    <!-- Bootstrap CSS for form styling -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
    
    <link rel="stylesheet" href="./styles/signup.css">
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <a href="login.php" class="back-btn">Back</a>
        <div class="logo">NEXUSFLOW</div>
    </div>
</header>

<main class="signup-container">
    <div class="signup-card">
        <h2>Sign Up</h2>

        <?php if ($success): ?>
            <p class="success-message"><?php echo $success; ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>

        <form class="signup-form" action="signup.php" method="POST">
            <label>First Name:</label>
            <input type="text" name="first_name" class="form-control mb-3" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" class="form-control mb-3" required>

            <label>Email:</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label>Create Password:</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" class="form-control mb-3" required>

            <!-- Bootstrap styled checkbox -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">
                    I agree to the Terms of Service
                </label>
            </div>

            <!-- Bootstrap styled button -->
            <button type="submit" class="btn btn-primary w-100 mb-3">Sign Up</button>
        </form>

        <!-- Bootstrap styled sign-in text -->
        <p class="text-center">
            Already have an account? <a href="login.php" class="text-decoration-none">Sign in</a>
        </p>
    </div>
</main>

<!-- Optional Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

