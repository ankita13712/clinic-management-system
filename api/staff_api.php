<?php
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
        $sql = "SELECT s.id, s.name, s.username, s.phone, s.address, s.role_id, r.role_name
                FROM staff s
                LEFT JOIN roles r ON s.role_id = r.id
                ORDER BY s.name";
        $result = $conn->query($sql);
        $staff = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($staff);
        break;
        
    case 'getRoles':
        $result = $conn->query("SELECT id, role_name FROM roles ORDER BY role_name");
        $roles = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($roles);
        break;

    case 'create':
        if (empty($_POST['name']) || empty($_POST['username']) || empty($_POST['password']) || empty($_POST['role_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'All fields including password and role are required.']);
            exit();
        }
        $stmt = $conn->prepare("INSERT INTO staff (name, username, password, phone, address, role_id) VALUES (?, ?, ?, ?, ?, ?)");
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt->bind_param("sssssi", $_POST['name'], $_POST['username'], $hashed_password, $_POST['phone'], $_POST['address'], $_POST['role_id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    case 'update':
        if (empty($_POST['id']) || empty($_POST['name']) || empty($_POST['username']) || empty($_POST['role_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Required fields are missing for update.']);
            exit();
        }
        $id = $_POST['id'];
        $name = $_POST['name'];
        $username = $_POST['username'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role_id = $_POST['role_id'];
        
        if (!empty($_POST['password'])) {
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE staff SET name=?, username=?, password=?, phone=?, address=?, role_id=? WHERE id=?");
            $stmt->bind_param("sssssii", $name, $username, $hashed_password, $phone, $address, $role_id, $id);
        } else {
            $stmt = $conn->prepare("UPDATE staff SET name=?, username=?, phone=?, address=?, role_id=? WHERE id=?");
            $stmt->bind_param("ssssii", $name, $username, $phone, $address, $role_id, $id);
        }

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        break;

    case 'delete':
        if (empty($_POST['id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No ID provided for deletion.']);
            exit();
        }
        $stmt = $conn->prepare("DELETE FROM staff WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff deleted successfully.']);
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