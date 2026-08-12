<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';
// ... (rest of the file is the same)

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'getAll':
        $result = $conn->query("SELECT * FROM symptoms ORDER BY symptom_name");
        echo json_encode(['status' => 'success', 'symptoms' => $result->fetch_all(MYSQLI_ASSOC)]);
        break;
    
    case 'create':
        $name = $_POST['symptom_name'];
        $stmt = $conn->prepare("INSERT INTO symptoms (symptom_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Symptom added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add symptom.']);
        }
        break;

    case 'update':
        $id = $_POST['id'];
        $name = $_POST['symptom_name'];
        $stmt = $conn->prepare("UPDATE symptoms SET symptom_name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
         if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Symptom updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update symptom.']);
        }
        break;

    case 'delete':
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM symptoms WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Symptom deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete symptom.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}
$conn->close();
?>