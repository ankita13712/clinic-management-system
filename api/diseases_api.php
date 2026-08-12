<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';

// ... (rest of the file is the same)
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'read':
        $result = $conn->query("SELECT * FROM diseases ORDER BY disease_name");
        if (!$result) {
            echo json_encode(['status' => 'error', 'message' => 'Error fetching diseases: ' . $conn->error]);
            exit();
        }
        $diseases = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($diseases);
        break;

    case 'create':
        if (empty($_POST['disease_name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Disease Name is required.']);
            exit();
        }
        $stmt = $conn->prepare("INSERT INTO diseases (disease_name) VALUES (?)");
        $stmt->bind_param("s", $_POST['disease_name']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Disease added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    case 'update':
        if (empty($_POST['id']) || empty($_POST['disease_name'])) {
            echo json_encode(['status' => 'error', 'message' => 'ID and Disease Name are required for update.']);
            exit();
        }
        $stmt = $conn->prepare("UPDATE diseases SET disease_name=? WHERE id=?");
        $stmt->bind_param("si", $_POST['disease_name'], $_POST['id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Disease updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    case 'delete':
        if (empty($_POST['id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No ID provided for deletion.']);
            exit();
        }
        $stmt = $conn->prepare("DELETE FROM diseases WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Disease deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action provided.']);
        break;
}

$conn->close();
?>