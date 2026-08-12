<?php
// --- FIX: Add cache-control headers ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
header('Content-Type: application/json');
include '../config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$patient_id = isset($_SESSION['user_id']) && $_SESSION['role'] === 'Patient' ? $_SESSION['user_id'] : null;

// --- FUNCTION TO CHECK AND UPDATE HASH ---
function verifyAndUpdatePassword($conn, $password, $hash, $table, $id) {
    // Check if the hash is valid.
    if (password_verify($password, $hash)) {
        return true;
    }
    // If it's not a valid hash, check if it's a plain-text match
    if ($password === $hash) {
        // Plain text matches, so let's hash it and update the database
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $newHash, $id);
        $stmt->execute();
        return true; // Password is correct
    }
    return false;
}

switch ($action) {
    case 'login':
        if (empty($_POST['login_identifier']) || empty($_POST['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Email/Username and Password are required.']);
            exit;
        }
        $identifier = $_POST['login_identifier'];
        $password = $_POST['password'];

        // Staff Login
        $stmt = $conn->prepare("SELECT s.id, s.name, s.password, r.role_name FROM staff s JOIN roles r ON s.role_id = r.id WHERE s.username = ?");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $staff = $result->fetch_assoc();
            if (verifyAndUpdatePassword($conn, $password, $staff['password'], 'staff', $staff['id'])) {
                $_SESSION['user_id'] = $staff['id'];
                $_SESSION['name'] = $staff['name'];
                $_SESSION['role'] = $staff['role_name'];
                echo json_encode(['status' => 'success', 'message' => 'Login successful!', 'redirect' => 'index.php']);
                exit;
            }
        }

        // Patient Login
        $stmt = $conn->prepare("SELECT id, name, password FROM patients WHERE email = ?");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $patient = $result->fetch_assoc();
            if (verifyAndUpdatePassword($conn, $password, $patient['password'], 'patients', $patient['id'])) {
                $_SESSION['user_id'] = $patient['id'];
                $_SESSION['name'] = $patient['name'];
                $_SESSION['role'] = 'Patient';
                echo json_encode(['status' => 'success', 'message' => 'Login successful!', 'redirect' => 'patient_dashboard.php']);
                exit;
            }
        }

        echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
        break;

    case 'register':
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $age = $_POST['age'] ?? null;

        if (empty($name) || empty($email) || empty($password) || $password !== $confirm_password) {
            echo json_encode(['status' => 'error', 'message' => 'Please fill all fields correctly.']);
            exit;
        }
        $stmt = $conn->prepare("SELECT id FROM patients WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'This email is already registered.']);
            exit;
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO patients (name, email, password, phone, gender, age) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $name, $email, $hashed_password, $phone, $gender, $age);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Registration successful! Redirecting to login...']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Registration failed.']);
        }
        break;

    case 'logout':
        session_unset();
        session_destroy();
        echo json_encode(['status' => 'success', 'message' => 'Logged out.', 'redirect' => 'login.php']);
        break;

    case 'getDoctors':
        $result = $conn->query("SELECT id, name FROM staff WHERE role_id = (SELECT id FROM roles WHERE role_name = 'Doctor')");
        echo json_encode(['status' => 'success', 'doctors' => $result->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'getAppointmentHistory':
        if (!$patient_id) { echo json_encode(['status' => 'error', 'message' => 'Not logged in.']); break; }
        $stmt = $conn->prepare("SELECT a.appointment_date, a.status, s.name AS doctor_name FROM appointments a JOIN staff s ON a.doctor_id = s.id WHERE a.patient_id = ? ORDER BY a.appointment_date DESC");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'history' => $history]);
        break;

    case 'bookAppointment':
        if (!$patient_id) { echo json_encode(['status' => 'error', 'message' => 'Not logged in.']); break; }
        if (empty($_POST['doctor_id']) || empty($_POST['appointment_date'])) {
            echo json_encode(['status' => 'error', 'message' => 'Please select a doctor and date.']);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("iis", $patient_id, $_POST['doctor_id'], $_POST['appointment_date']);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Appointment booked successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Could not book appointment.']);
        }
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}
?>