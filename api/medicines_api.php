<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header('Content-Type: application/json');
include '../config.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

switch ($action) {
    case 'create':
        $medicine_name = $_POST['medicine_name'];
        $company = $_POST['company'];
        $type = $_POST['type'];

        $sql = "INSERT INTO medicines (medicine_name, company, type) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $medicine_name, $company, $type);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Medicine added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'read':
        $result = $conn->query("SELECT * FROM medicines");
        $medicines = [];
        while ($row = $result->fetch_assoc()) {
            $medicines[] = $row;
        }
        echo json_encode($medicines);
        break;

    case 'update':
        $id = $_POST['id'];
        $medicine_name = $_POST['medicine_name'];
        $company = $_POST['company'];
        $type = $_POST['type'];

        $sql = "UPDATE medicines SET medicine_name=?, company=?, type=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $medicine_name, $company, $type, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Medicine updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'delete':
        $id = $_POST['id'];
        $sql = "DELETE FROM medicines WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Medicine deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}
$conn->close();
?>