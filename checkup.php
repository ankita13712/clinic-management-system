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
                <h2>Patient Check Up Window</h2>
            </header>
            <main class="checkup-content">
                <div class="patient-selection-panel">
                    <div class="form-group">
                        <label for="checkupDate">Date</label>
                        <input type="date" id="checkupDate" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="patientSelect">Select Patient</label>
                        <select id="patientSelect"></select>
                    </div>
                    
                    
                </div>

                <div class="checkup-details-panel">
                    <form id="checkupForm">
                        <input type="hidden" id="selectedPatientId" name="patient_id">
                        <div class="checkup-grid">
                            <div class="checkup-section checkup-vitals">
                                <div class="form-group">
                                    <label>Pulse</label><input type="text" name="pulse" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Temperature</label><input type="text" name="temperature" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Blood</label><input type="text" name="blood" class="form-control">
                                </div>
                            </div>
                            
                            <div class="checkup-section list-section">
                                <h4>Disease/s</h4>
                                <div class="list-controls">
                                    <select id="diseaseSelect"></select>
                                    <button type="button" class="add-item-btn" data-target="diseaseList" data-source="diseaseSelect">ADD</button>
                                </div>
                                <ul class="item-list" id="diseaseList"></ul>
                            </div>

                            <div class="checkup-section list-section">
                                <h4>Symptoms</h4>
                                 <div class="list-controls">
                                    <select id="symptomSelect"></select>
                                    <button type="button" class="add-item-btn" data-target="symptomList" data-source="symptomSelect">ADD</button>
                                </div>
                                <ul class="item-list" id="symptomList"></ul>
                            </div>

                            <div class="checkup-section list-section">
                                <h4>Prescription (Internal)</h4>
                                <div class="list-controls">
                                    <select id="medicineInternalSelect"></select>
                                    <button type="button" class="add-item-btn" data-target="prescriptionInternalList" data-source="medicineInternalSelect">ADD</button>
                                </div>
                                <ul class="item-list" id="prescriptionInternalList"></ul>
                            </div>
                            
                            <div class="checkup-section list-section">
                                <h4>Prescription (External)</h4>
                                <div class="list-controls">
                                    <select id="medicineExternalSelect"></select>
                                    <button type="button" class="add-item-btn" data-target="prescriptionExternalList" data-source="medicineExternalSelect">ADD</button>
                                </div>
                                <ul class="item-list" id="prescriptionExternalList"></ul>
                            </div>
                            
                             <div class="checkup-section list-section">
                                <h4>Scan's/Lab Tests/Ultrasound's</h4>
                                <div class="list-controls">
                                    <select id="testSelect"></select>
                                    <button type="button" class="add-item-btn" data-target="testList" data-source="testSelect">ADD</button>
                                </div>
                                <ul class="item-list" id="testList"></ul>
                            </div>

                            <div class="checkup-section remarks-section">
                                <h4>Remarks</h4>
                                <textarea name="remarks" rows="3" style="width: 100%"></textarea>
                            </div>

                            <div class="checkup-section fees-section">
                                <div class="form-group">
                                    <label>Fees</label> <input type="number" name="fees" value="1000">
                                </div>
                                <div class="form-group">
                                    <label>Discount %</label> <input type="number" name="discount" value="0">
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                <button type="button" id="saveCheckupBtn">SAVE</button>
                                <button type="button" id="printBtn" disabled>PRINT</button>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script src="assets/js/checkup.js"></script>
</body>
</html>

