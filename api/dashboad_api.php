<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management System - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
                <h2>Clinic MS</h2>
            </div>
            <ul>
                <li><a href="index.html" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="staff.php"><i class="fas fa-users-cog"></i> Staff</a></li>
                <li><a href="patients.php"><i class="fas fa-user-injured"></i> Patients</a></li>
                <li><a href="medicines.php"><i class="fas fa-pills"></i> Medicine</a></li>
                <li><a href="diseases.php"><i class="fas fa-viruses"></i> Disease</a></li>
                 <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Statistics</a></li>
            </ul>
        </div>
        <div class="main-content">
            <header>
                <h2>Welcome Administrator</h2>
            </header>
            <div class="dashboard-container">
                <a href="roles.php" class="dashboard-card">
                    <i class="fas fa-user-tag fa-3x"></i>
                    <h4>ROLES</h4>
                </a>
                <a href="staff.php" class="dashboard-card">
                    <i class="fas fa-users-cog fa-3x"></i>
                    <h4>STAFF</h4>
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
                <a href="turn_screen.php" target="_blank" class="dashboard-card">
                    <i class="fas fa-desktop fa-3x"></i>
                    <h4>TURN SCREEN</h4>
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
                    <h4>STATISTICS</h4>
                </a>
            </div>
        </div>
    </div>
</body>
</html>




