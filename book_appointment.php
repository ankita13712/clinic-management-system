<?php include 'patient_auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard - Clinic Management System</title>
    <link rel="stylesheet" href="assets/css/public_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="form-card" style="max-width: 800px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
            <a href="#" id="logoutBtn" style="color: #c82333; text-decoration: none; font-weight: bold;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-nav">
            <button class="tab-link active" onclick="openTab(event, 'bookAppointment')">
                <i class="fas fa-calendar-plus"></i> Book Appointment
            </button>
            <button class="tab-link" onclick="openTab(event, 'viewHistory')">
                <i class="fas fa-history"></i> View History
            </button>
        </div>

        <!-- Book Appointment Tab Content -->
        <div id="bookAppointment" class="tab-content" style="display: block;">
            <h4>Book a New Appointment</h4>
            <div id="message"></div>
            <form id="bookingForm">
                <div class="form-group">
                    <label for="doctorSelect">Select Doctor</label>
                    <select id="doctorSelect" name="doctor_id" required>
                        <option value="">Loading Doctors...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointment_date">Select Date and Time</label>
                    <input type="datetime-local" id="appointment_date" name="appointment_date" required>
                </div>
                <button type="submit" class="form-button">Book Now</button>
            </form>
        </div>

        <!-- View History Tab Content -->
        <div id="viewHistory" class="tab-content">
            <h4>Your Appointment History</h4>
            <div id="appointmentHistoryList">
                <p>Loading your appointment history...</p>
            </div>
        </div>

    </div>
    <script src="assets/js/patient_dashboard.js"></script>
</body>
</html>
