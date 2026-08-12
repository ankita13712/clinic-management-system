<?php
header('Content-Type: application/json');
include '../config.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

switch ($action) {
    case 'create':
        $name = $_POST['name'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role = $_POST['role'];

        $sql = "INSERT INTO staff (name, username, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $username, $password, $phone, $address, $role);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'read':
        $result = $conn->query("SELECT id, name, username, phone, address, role FROM staff");
        $staff = [];
        while ($row = $result->fetch_assoc()) {
            $staff[] = $row;
        }
        echo json_encode($staff);
        break;

    case 'update':
        $id = $_POST['id'];
        $name = $_POST['name'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role = $_POST['role'];

        if (!empty($password)) {
            $sql = "UPDATE staff SET name=?, username=?, password=?, phone=?, address=?, role=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $name, $username, $password, $phone, $address, $role, $id);
        } else {
            $sql = "UPDATE staff SET name=?, username=?, phone=?, address=?, role=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $username, $phone, $address, $role, $id);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'delete':
        $id = $_POST['id'];
        $sql = "DELETE FROM staff WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Staff deleted successfully.']);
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
