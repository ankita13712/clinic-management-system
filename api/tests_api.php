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
        $result = $conn->query("SELECT * FROM tests ORDER BY test_name");
        echo json_encode(['status' => 'success', 'tests' => $result->fetch_all(MYSQLI_ASSOC)]);
        break;
    
    case 'create':
        $name = $_POST['test_name'];
        $stmt = $conn->prepare("INSERT INTO tests (test_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Test added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add test.']);
        }
        break;

    case 'update':
        $id = $_POST['id'];
        $name = $_POST['test_name'];
        $stmt = $conn->prepare("UPDATE tests SET test_name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
         if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Test updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update test.']);
        }
        break;

    case 'delete':
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM tests WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Test deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete test.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}
$conn->close();
?>