<?php
session_start();

// Check if the "force" parameter is set in the URL
$force_login = isset($_GET['force']) && $_GET['force'] === 'true';

// If user is already logged in AND we are NOT forcing the login page
if (isset($_SESSION['user_id']) && !$force_login) {
    if ($_SESSION['role'] === 'Patient') {
        header('Location: patient_dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit();
}
// If we are forcing the login page, the script will continue and show the login form.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Clinic Management System</title>
    <link rel="stylesheet" href="assets/css/public_style.css">
</head>
<body>
    <div class="form-card">
        <h2>Clinic Management System Login</h2>
        <form id="loginForm">
            <div id="message"></div>
            <div class="form-group">
                <label for="login_identifier">Email or Username</label>
                <input type="text" id="login_identifier" name="login_identifier" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="form-button">Login</button>
        </form>
        <div class="form-link">
            <p>New Patient? <a href="patient_register.php">Register here</a></p>
        </div>
    </div>
    <script src="assets/js/login.js"></script>
</body>
</html>