<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Administrator dashboard for the Clinic Management System. Manage roles, staff, patients, and view reports.">

    <title>Clinic Management System - Dashboard</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>

    <link rel="stylesheet" href="assets/css/style.css?v=1.0">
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
                    <h3>ROLES</h3>
                </a>
                <a href="staff.php" class="dashboard-card">
                    <i class="fas fa-users-cog fa-3x"></i>
                    <h3>STAFF</h3>
                </a>
                <a href="medicines.php" class="dashboard-card">
                    <i class="fas fa-pills fa-3x"></i>
                    <h3>MEDICINE</h3>
                </a>
                <a href="patients.php" class="dashboard-card">
                    <i class="fas fa-users fa-3x"></i>
                    <h3>PATIENTS</h3>
                </a>
                <a href="symptoms.php" class="dashboard-card">
                    <i class="fas fa-head-side-cough fa-3x"></i>
                    <h3>SYMPTOMS</h3>
                </a>
                <a href="diseases.php" class="dashboard-card">
                    <i class="fas fa-viruses fa-3x"></i>
                    <h3>DISEASE</h3>
                </a>
                 <a href="checkup.php" class="dashboard-card">
                    <i class="fas fa-stethoscope fa-3x"></i>
                    <h3>CHECK UP</h3>
                </a>
                <a href="tests.php" class="dashboard-card">
                    <i class="fas fa-vial fa-3x"></i>
                    <h3>TESTS</h3>
                </a>
                <a href="payments.php" class="dashboard-card">
                    <i class="fas fa-file-invoice-dollar fa-3x"></i>
                    <h3>PAYMENTS</h3>
                </a>
                <a href="reports.php" class="dashboard-card">
                    <i class="fas fa-chart-bar fa-3x"></i>
                    <h3>REPORTS</h3>
                </a>
                <a href="login.php?force=true" class="dashboard-card" target="_blank">
                    <i class="fas fa-calendar-check fa-3x"></i>
                    <h3>PATIENT PORTAL</h3>
                </a>
            </div>
        </div>
    </div>
</body>
</html>