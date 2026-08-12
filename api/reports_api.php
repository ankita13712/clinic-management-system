<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';

$startDate = $_GET['start'] ?? '';
$endDate = $_GET['end'] ?? '';

if (empty($startDate) || empty($endDate)) {
    echo json_encode(['status' => 'error', 'message' => 'Start and end dates are required.']);
    exit;
}

$startDate .= ' 00:00:00';
$endDate .= ' 23:59:59';

$sql = "SELECT 
            p.name, p.age, p.gender, 
            a.appointment_date, a.status,
            pr.fees, pr.discount
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        LEFT JOIN prescriptions pr ON a.id = pr.appointment_id
        WHERE a.appointment_date BETWEEN ? AND ?
        ORDER BY a.appointment_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

$records = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    echo json_encode(['status' => 'success', 'records' => $records]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to retrieve report data.']);
}

$stmt->close();
$conn->close();
?>