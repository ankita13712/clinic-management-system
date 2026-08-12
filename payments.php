<?php include 'auth_check.php'; ?>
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
                <h2>Welcome Administrator - Payments Window</h2>
            </header>
            <div class="page-content" style="flex-direction: column; padding: 20px;">
                <div class="controls">
                    <label for="paymentDate" style="font-weight: bold; margin-right: 10px;">Select Date:</label>
                    <input type="date" id="paymentDate" value="<?php echo date('Y-m-d'); ?>" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                    <button id="loadPaymentsBtn" style="padding: 8px 15px; border-radius: 5px; border: none; background: #556B2F; color: white; cursor: pointer; margin-left: 10px;">LOAD</button>
                    <input type="text" id="searchInput" placeholder="Search Patients..." style="margin-left: auto;">
                </div>
                <div class="table-wrapper" style="width: 100%;">
                    <table id="paymentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Guardian</th>
                                <th>Phone</th>
                                <th>Date/Time</th>
                                <th>Status</th>
                                <th>Fees</th>
                                <th>Discount %</th>
                                <th>Total Fees</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Payment data will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/payments.js"></script>
</body>
</html>
