<?php
// --- FIX: Add cache-control headers to prevent browser caching ---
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
    case 'read':
        $sql = "SELECT p.*, a.id as appointment_id, a.appointment_date, a.status FROM patients p
                LEFT JOIN (
                    SELECT patient_id, MAX(appointment_date) AS max_date
                    FROM appointments GROUP BY patient_id
                ) AS latest_a ON p.id = latest_a.patient_id
                LEFT JOIN appointments a ON p.id = a.patient_id AND latest_a.max_date = a.appointment_date
                ORDER BY a.appointment_date DESC, p.name ASC";
        
        $result = $conn->query($sql);
        if (!$result) {
            echo json_encode(['status' => 'error', 'message' => 'Error fetching patients: ' . $conn->error]);
            exit();
        }
        $patients = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($patients);
        break;

    case 'create':
        // (Code for 'create' remains the same)
        if (empty($_POST['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Patient Name is required.']);
            exit();
        }
        
        $age = !empty($_POST['age']) ? $_POST['age'] : null;
        $stmt = $conn->prepare("INSERT INTO patients (name, guardian, gender, age, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $_POST['name'], $_POST['guardian'], $_POST['gender'], $age, $_POST['phone']);
        
        if ($stmt->execute()) {
            $patient_id = $conn->insert_id;
            if (!empty($_POST['appointment_date'])) {
                $doctor_id = $_POST['doctor_id'] ?? 2;
                $status = $_POST['status'] ?? 'Pending';
                $apptStmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) VALUES (?, ?, ?, ?)");
                $apptStmt->bind_param("iiss", $patient_id, $doctor_id, $_POST['appointment_date'], $status);
                $apptStmt->execute();
            }
            echo json_encode(['status' => 'success', 'message' => 'Patient registered successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    case 'update':
        // (Code for 'update' remains the same)
        if (empty($_POST['id']) || empty($_POST['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Patient ID and Name are required for update.']);
            exit();
        }
        
        $conn->begin_transaction();
        try {
            $age = !empty($_POST['age']) ? $_POST['age'] : null;
            $stmt_patient = $conn->prepare("UPDATE patients SET name=?, guardian=?, gender=?, age=?, phone=? WHERE id=?");
            $stmt_patient->bind_param("sssisi", $_POST['name'], $_POST['guardian'], $_POST['gender'], $age, $_POST['phone'], $_POST['id']);
            $stmt_patient->execute();

            if (!empty($_POST['appointment_id']) && !empty($_POST['appointment_date'])) {
                $stmt_appt = $conn->prepare("UPDATE appointments SET appointment_date=?, status=? WHERE id=?");
                $stmt_appt->bind_param("ssi", $_POST['appointment_date'], $_POST['status'], $_POST['appointment_id']);
                $stmt_appt->execute();
            }
            
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Patient and appointment details updated successfully.']);

        } catch (mysqli_sql_exception $exception) {
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => 'Error updating records: ' . $exception->getMessage()]);
        }
        break;

    case 'delete':
        // (Code for 'delete' remains the same)
        if (empty($_POST['id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No Patient ID provided.']);
            exit();
        }
        $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Patient deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error deleting patient: ' . $stmt->error]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}
$conn->close();
?>