<?php
session_start();
// If user is not logged in, or is not a patient, redirect to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Patient') {
    header('Location: login.php');
    exit();
}
