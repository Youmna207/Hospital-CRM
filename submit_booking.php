<?php
session_start();
include("connect.php");

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit();
}

$email = $_SESSION['email'];
$query = $conn->prepare("SELECT id FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
$user_id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service = $_POST['service'];
    $type = $_POST['type'];
    $date = $_POST['date'];

    if ($service === 'radiology') {
        $stmt = $conn->prepare("INSERT INTO radiology_bookings (user_id, service_type, appointment_date) VALUES (?, ?, ?)");
    } elseif ($service === 'laboratory') {
        $stmt = $conn->prepare("INSERT INTO laboratory_bookings (user_id, test_type, appointment_date) VALUES (?, ?, ?)");
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid service.']);
        exit();
    }

    $stmt->bind_param("iss", $user_id, $type, $date);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => ucfirst($service) . ' booking successful.']);
}
?>
