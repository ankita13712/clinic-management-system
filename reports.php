<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View patient statistics and generate reports for the clinic within a selected date range.">

    <title>Clinic Management - Reports</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <link rel="stylesheet" href="assets/css/style.css?v=1.1">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>

    <style>
        .report-container { padding: 20px; background: #fff; }
        .report-controls { display: flex; gap: 15px; margin-bottom: 20px; align-items: center;}
        .report-controls label { font-weight: bold; }
        .report-controls input[type=date] { padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        .report-controls button { padding: 8px 15px; border-radius: 5px; border: none; background: #556B2F; color: white; cursor: pointer; }
        #reportContent { border: 1px solid #ccc; padding: 20px; }
        .report-header { text-align: center; margin-bottom: 20px; }
        .report-header h3 { margin: 0; color: #556B2F; }
        .report-header p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header>
                <h2>Patient Statistics</h2>
            </header>
            <div class="report-container">
                <div class="report-controls">
                    <label for="startDate">From:</label>
                    <input type="date" id="startDate">
                    <label for="endDate">To:</label>
                    <input type="date" id="endDate">
                    <button id="loadReportBtn">LOAD</button>
                </div>
                <div id="reportContent">
                    <div class="report-header">
                        <h3><i class="fas fa-heartbeat"></i> CLINIC PATIENT STATISTICS</h3>
                        <p id="reportDateRange"></p>
                    </div>
                    <div class="table-wrapper">
                        <table id="reportTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Total Fees</th>
                                    <th>Discount</th>
                                    <th>After Discount</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Report data loads here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/reports.js"></script>
</body>
</html>
