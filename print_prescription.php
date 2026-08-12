<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Prescription</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="print-body">
    <div class="print-container">
        <header class="print-header">
            <div class="clinic-info">
                <h1><i class="fas fa-heartbeat"></i> K.B. AZIZ CLINIC</h1>
                <p>Shop # 123 Near Hoti Market Gazdarabad Ranchorelines Karachi</p>
                <p>Phone: +1-3452-87299 | Phone 2: 0300-XXXXXXX</p>
            </div>
        </header>
        
        <!-- Prescription details will be loaded here by JavaScript -->
        <main id="prescription-content">
            <p class="loading-text">Loading prescription...</p>
        </main>

        <footer class="print-footer">
            <p>Get well soon!</p>
        </footer>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the prescription ID from the URL (e.g., ...?id=12)
        const urlParams = new URLSearchParams(window.location.search);
        const prescriptionId = urlParams.get('id');
        const contentDiv = document.getElementById('prescription-content');

        if (prescriptionId) {
            // Fetch the details from the API
            fetch(`api/checkup_api.php?action=getPrescriptionDetails&id=${prescriptionId}`)
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'success') {
                        const data = response.data;
                        const checkup = data.checkup_details;
                        const medicines = data.medicines;

                        const creationDate = new Date(data.created_at).toLocaleDateString();
                        const creationTime = new Date(data.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                        // Build the HTML for the prescription
                        contentDiv.innerHTML = `
                            <div class="patient-details-print">
                                <div class="detail-row">
                                    <div class="detail-item"><strong>Patient:</strong> ${data.patient_name}</div>
                                    <div class="detail-item"><strong>Appointment ID:</strong> ${data.id.toString().padStart(5, '0')}</div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-item"><strong>Age:</strong> ${data.age}</div>
                                    <div class="detail-item"><strong>Date:</strong> ${creationDate} ${creationTime}</div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-item"><strong>Guardian:</strong> ${data.guardian}</div>
                                    <div class="detail-item"><strong>Consulted By:</strong> Dr. Zain</div>
                                </div>
                            </div>

                            <div class="section-print">
                                <h3>Patient Vitals</h3>
                                <div class="vitals-print">
                                    <span><strong>Pulse:</strong> ${checkup.pulse || 'N/A'}</span>
                                    <span><strong>Temperature:</strong> ${checkup.temperature || 'N/A'}</span>
                                    <span><strong>Blood:</strong> ${checkup.blood || 'N/A'}</span>
                                </div>
                            </div>
                            
                            <div class="section-print">
                                <h3>Diagnosis</h3>
                                <p><strong>Symptoms:</strong> ${checkup.symptoms || 'N/A'}</p>
                                <p><strong>Disease:</strong> ${checkup.diseases || 'N/A'}</p>
                            </div>

                            <div class="section-print medicine-print">
                                <h3><i class="fas fa-pills"></i> Prescription (Rx)</h3>
                                <div class="medicine-lists">
                                    <div class="med-list">
                                        <h4>Clinic Medicine</h4>
                                        <p>${medicines.internal ? medicines.internal.replace(/, /g, '<br>') : 'None'}</p>
                                    </div>
                                    <div class="med-list">
                                        <h4>Store Medicine</h4>
                                        <p>${medicines.external ? medicines.external.replace(/, /g, '<br>') : 'None'}</p>
                                    </div>
                                </div>
                            </div>

                             <div class="section-print">
                                <h3>Tests Prescribed</h3>
                                <p>${checkup.tests || 'N/A'}</p>
                            </div>
                             <div class="section-print">
                                <h3>Remarks</h3>
                                <p>${data.remarks || 'None'}</p>
                            </div>
                        `;
                        
                        // Automatically trigger the browser's print dialog
                        setTimeout(() => {
                            window.print();
                        }, 500); // Small delay to ensure content renders

                    } else {
                        contentDiv.innerHTML = `<p class="error-text">Error: ${response.message}</p>`;
                    }
                })
                .catch(error => {
                    contentDiv.innerHTML = `<p class="error-text">Failed to load prescription data. Please check the console for errors.</p>`;
                    console.error('Fetch Error:', error);
                });
        } else {
            contentDiv.innerHTML = "<p class='error-text'>Error: No prescription ID was provided in the URL.</p>";
        }
    });
    </script>
</body>
</html>

