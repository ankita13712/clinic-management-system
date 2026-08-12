<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Prescription</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body onload="window.print()">
    <div class="print-container">
        <?php
        include 'config.php';
        $prescription_id = $_GET['id'] ?? 0;
        $data = null;

        if ($prescription_id) {
            $sql = "SELECT pr.*, p.name AS patient_name, p.age, p.guardian FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id WHERE pr.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $prescription_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                $data['checkup_details'] = json_decode($data['checkup_details'], true);
                $data['medicines'] = json_decode($data['medicines'], true);
            }
        }

        if ($data):
        ?>
        <div class="print-header">
            <div class="logo"><i class="fas fa-heartbeat"></i></div>
            <h3>K.B. AZIZ CLINIC</h3>
            <p>Shop # 123 Near Hotli Market...</p>
            <p>Phone: +1-234-567-890</p>
        </div>

        <div class="print-section patient-details">
            <h4>Patient Details</h4>
            <div class="detail-grid">
                <div class="detail-item"><span>Patient:</span> <span><?php echo htmlspecialchars($data['patient_name']); ?></span></div>
                <div class="detail-item"><span>Age:</span> <span><?php echo htmlspecialchars($data['age']); ?></span></div>
                <div class="detail-item full-width"><span>Guardian:</span> <span><?php echo htmlspecialchars($data['guardian']); ?></span></div>
                 <div class="detail-item"><span>Date:</span> <span><?php echo date("d-M-Y h:i A", strtotime($data['created_at'])); ?></span></div>
            </div>
        </div>
        
         <div class="print-section checkup-info">
            <h4>Patient Pulse, Temperature & Glucose</h4>
             <div class="detail-grid">
                <div class="detail-item"><span>Pulse:</span> <span><?php echo htmlspecialchars($data['checkup_details']['pulse']); ?></span></div>
                <div class="detail-item"><span>Temperature:</span> <span><?php echo htmlspecialchars($data['checkup_details']['temperature']); ?></span></div>
            </div>
        </div>
        
        <div class="print-section">
            <h4>Clinic Medicine</h4>
            <ul class="prescription-list">
                <?php foreach (explode(', ', $data['medicines']['internal']) as $med): ?>
                    <?php if(!empty($med)) echo '<li>' . htmlspecialchars($med) . '</li>'; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="print-section">
            <h4>Store Medicine</h4>
             <ul class="prescription-list">
                <?php foreach (explode(', ', $data['medicines']['external']) as $med): ?>
                     <?php if(!empty($med)) echo '<li>' . htmlspecialchars($med) . '</li>'; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="print-section">
            <h4>Disease(s) & Symptoms</h4>
            <p><strong>Disease: </strong> <?php echo htmlspecialchars($data['checkup_details']['diseases']); ?></p>
            <p><strong>Symptoms: </strong> <?php echo htmlspecialchars($data['checkup_details']['symptoms']); ?></p>
        </div>

        <div class="print-section">
             <h4>Tests</h4>
             <p><?php echo htmlspecialchars($data['checkup_details']['tests']); ?></p>
        </div>

        <?php else: ?>
            <p>Invalid Prescription ID.</p>
        <?php endif; ?>
    </div>
</body>
</html>
