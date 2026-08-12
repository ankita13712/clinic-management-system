<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'getConsultedPatients':
        $date = $_GET['date'] ?? date('Y-m-d');
        
        $sql = "SELECT 
                    p.id AS patient_id, a.id AS appointment_id,
                    p.name AS patient_name, p.guardian, p.phone, 
                    a.appointment_date, a.status,
                    pr.fees, pr.discount
                FROM appointments a
                JOIN patients p ON a.patient_id = p.id
                LEFT JOIN prescriptions pr ON a.id = pr.appointment_id
                WHERE DATE(a.appointment_date) = ? AND a.status IN ('Consulted', 'Completed')
                ORDER BY a.appointment_date DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $patients = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'patients' => $patients]);
        break;

    case 'completePayment':
        $appointment_id = $_POST['appointment_id'] ?? 0;
        
        if ($appointment_id > 0) {
            $stmt = $conn->prepare("UPDATE appointments SET status = 'Completed' WHERE id = ?");
            $stmt->bind_param("i", $appointment_id);
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Payment marked as completed.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update payment status.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Appointment ID.']);
        }
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
        break;
}

$conn->close();
?>