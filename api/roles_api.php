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
// ... (rest of the file is the same)
$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'read':
        $result = $conn->query("SELECT * FROM roles ORDER BY role_name");
        $roles = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($roles);
        break;
    
    case 'create':
        if (empty($_POST['role_name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Role name cannot be empty.']);
            exit();
        }
        $stmt = $conn->prepare("INSERT INTO roles (role_name) VALUES (?)");
        $stmt->bind_param("s", $_POST['role_name']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Role added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add role. Error: ' . $stmt->error]);
        }
        break;

    case 'update':
        if (empty($_POST['id']) || empty($_POST['role_name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Role ID and name are required for update.']);
            exit();
        }
        $stmt = $conn->prepare("UPDATE roles SET role_name = ? WHERE id = ?");
        $stmt->bind_param("si", $_POST['role_name'], $_POST['id']);
         if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Role updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update role. Error: ' . $stmt->error]);
        }
        break;

    case 'delete':
        if (empty($_POST['id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No ID provided for deletion.']);
            exit();
        }
        $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM staff WHERE role_id = ?");
        $checkStmt->bind_param("i", $_POST['id']);
        $checkStmt->execute();
        $in_use = $checkStmt->get_result()->fetch_assoc()['count'] > 0;

        if ($in_use) {
            echo json_encode(['status' => 'error', 'message' => 'Cannot delete role. It is assigned to staff members.']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM roles WHERE id = ?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Role deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete role. Error: ' . $stmt->error]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action provided.']);
        break;
}

$conn->close();
?>