<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'getPatients':
        $date = $_GET['date'] ?? date('Y-m-d');
        $stmt = $conn->prepare("SELECT p.id, p.name FROM patients p JOIN appointments a ON p.id = a.patient_id WHERE DATE(a.appointment_date) = ? AND a.status = 'Pending'");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'getPatientDetails':
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT p.guardian, p.age, a.appointment_date FROM patients p LEFT JOIN appointments a ON p.id = a.patient_id WHERE p.id = ? ORDER BY a.appointment_date DESC LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_assoc());
        break;

    case 'getDropdownData':
        $diseases = $conn->query("SELECT id, disease_name FROM diseases ORDER BY disease_name")->fetch_all(MYSQLI_ASSOC);
        $medicines = $conn->query("SELECT id, medicine_name, type FROM medicines ORDER BY medicine_name")->fetch_all(MYSQLI_ASSOC);
        $symptoms = $conn->query("SELECT id, symptom_name FROM symptoms ORDER BY symptom_name")->fetch_all(MYSQLI_ASSOC);
        $tests = $conn->query("SELECT id, test_name FROM tests ORDER BY test_name")->fetch_all(MYSQLI_ASSOC);
        echo json_encode([
            'diseases' => $diseases,
            'medicines' => $medicines,
            'symptoms' => $symptoms,
            'tests' => $tests
        ]);
        break;
        
    case 'getPrescriptionDetails': // For print_prescription.php
        $id = $_GET['id'] ?? 0;
        $stmt = $conn->prepare("SELECT pr.*, p.name AS patient_name, p.age, p.guardian FROM prescriptions pr JOIN patients p ON pr.patient_id = p.id WHERE pr.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $data['checkup_details'] = json_decode($data['checkup_details'], true);
            $data['medicines'] = json_decode($data['medicines'], true);
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Prescription not found.']);
        }
        break;

    case 'saveCheckup':
        $patient_id = $_POST['patient_id'];
        if (empty($patient_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Please select a patient before saving.']);
            exit;
        }

        $checkup_details = json_encode([
            'pulse' => $_POST['pulse'] ?? '',
            'temperature' => $_POST['temperature'] ?? '',
            'blood' => $_POST['blood'] ?? '',
            'diseases' => implode(', ', explode('; ', $_POST['diseases'] ?? '')),
            'symptoms' => implode(', ', explode('; ', $_POST['symptoms'] ?? '')),
            'tests' => implode(', ', explode('; ', $_POST['tests'] ?? ''))
        ]);

        $medicines = json_encode([
            'internal' => implode(', ', explode('; ', $_POST['prescriptions_internal'] ?? '')),
            'external' => implode(', ', explode('; ', $_POST['prescriptions_external'] ?? ''))
        ]);

        $remarks = $_POST['remarks'] ?? '';
        $fees = $_POST['fees'] ?? 0;
        $discount = $_POST['discount'] ?? 0;

        $appt_id_result = $conn->query("SELECT id FROM appointments WHERE patient_id = $patient_id AND status = 'Pending' ORDER BY appointment_date DESC LIMIT 1");
        $appointment_id = $appt_id_result->fetch_assoc()['id'];

        if ($appointment_id) {
            $stmt = $conn->prepare("INSERT INTO prescriptions (appointment_id, patient_id, checkup_details, medicines, remarks, fees, discount) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssdd", $appointment_id, $patient_id, $checkup_details, $medicines, $remarks, $fees, $discount);
            
            if ($stmt->execute()) {
                $updateStmt = $conn->prepare("UPDATE appointments SET status = 'Consulted' WHERE id = ?");
                $updateStmt->bind_param("i", $appointment_id);
                $updateStmt->execute();
                
                echo json_encode(['status' => 'success', 'message' => 'Check-up details saved successfully.', 'prescription_id' => $conn->insert_id]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to save check-up details: ' . $stmt->error]);
            }
        } else {
             echo json_encode(['status' => 'error', 'message' => 'No pending appointment found for this patient.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
        break;
}

$conn->close();
?>