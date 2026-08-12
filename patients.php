<?php include 'auth_check.php'; ?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Comprehensive Clinic Management System for managing patients, appointments, and medical records.">

    <title>Clinic Management System - Dashboard</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header>
                <h2>Welcome Administrator</h2>
            </header>
            <div class="page-content">
                <div class="form-container">
                    <h3>Patient Details</h3>
                    <form id="patientForm">
                        <input type="hidden" id="patientId" name="id">
                        <div class="form-group">
                            <label for="name">Patient Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="guardian">Father/Mother/Guardian</label>
                            <input type="text" id="guardian" name="guardian">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age">
                        </div>
                         <div class="form-group">
                            <label for="phone">Phone #</label>
<input type="text" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" title="Please enter a 10-digit mobile number.">                        </div>
                        <div class="form-group">
                            <label for="appointment_date">Appointment Date</label>
                            <input type="datetime-local" id="appointment_date" name="appointment_date" required>
                        </div>
                    </form>
                </div>
                <div class="data-container">
                    <div class="controls">
                        <button id="addBtn"><i class="fas fa-plus"></i> ADD</button>
                        <button id="saveBtn"><i class="fas fa-save"></i> SAVE</button>
                        <button id="deleteBtn"><i class="fas fa-trash"></i> DELETE</button>
                        <input type="text" id="searchInput" placeholder="Search Patients...">
                    </div>
                    <div class="table-wrapper">
                        <table id="patientTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient Name</th>
                                    <th>Guardian</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Phone</th>
                                    <th>Appointment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Patient data will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/patients.js"></script>
</body>
</html>

