<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Management System - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header>
                <h2>Welcome Administrator</h2>
            </header>
            <div class="dashboard">
                <a href="roles.php" class="dashboard-card">
                    <i class="fas fa-user-shield fa-3x"></i>
                    <h4>ROLES</h4>
                </a>
                <a href="staff.php" class="dashboard-card">
                    <i class="fas fa-users-cog fa-3x"></i>
                    <h4>STAFF</h4>
                </a>
                <a href="medicines.php" class="dashboard-card">
                    <i class="fas fa-pills fa-3x"></i>
                    <h4>MEDICINE</h4>
                </a>
                <a href="patients.php" class="dashboard-card">
                    <i class="fas fa-users fa-3x"></i>
                    <h4>PATIENTS</h4>
                </a>
                <a href="symptoms.php" class="dashboard-card">
                    <i class="fas fa-head-side-cough fa-3x"></i>
                    <h4>SYMPTOMS</h4>
                </a>
                <a href="diseases.php" class="dashboard-card">
                    <i class="fas fa-viruses fa-3x"></i>
                    <h4>DISEASE</h4>
                </a>
                 <a href="checkup.php" class="dashboard-card">
                    <i class="fas fa-stethoscope fa-3x"></i>
                    <h4>CHECK UP</h4>
                </a>
                <a href="tests.php" class="dashboard-card">
                    <i class="fas fa-vial fa-3x"></i>
                    <h4>TESTS</h4>
                </a>
                <a href="payments.php" class="dashboard-card">
                    <i class="fas fa-file-invoice-dollar fa-3x"></i>
                    <h4>PAYMENTS</h4>
                </a>
                <a href="reports.php" class="dashboard-card">
                    <i class="fas fa-chart-bar fa-3x"></i>
                    <h4>REPORTS</h4>
                </a>
                <a href="login.php" class="dashboard-card" target="_blank">
                    <i class="fas fa-calendar-check fa-3x"></i>
                    <h4>PATIENT PORTAL</h4>
                </a>
            </div>
        </div>
    </div>
</body>
</html>