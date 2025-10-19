<?php
session_start();
include("connect.php");

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first.']);
    exit();
}

$email = $_SESSION['email'];
$query = $conn->prepare("SELECT id FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}

$user_id = $user['id'];

if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
    $lat = $_POST['latitude'];
    $lon = $_POST['longitude'];

    $stmt = $conn->prepare("INSERT INTO emergency_requests (user_id, latitude, longitude, request_time) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("idd", $user_id, $lat, $lon);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Location sent successfully, Help is on the way!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing location data.']);
}
?>
