<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit();
}

if (isset($_POST['clinic'], $_POST['doctor'], $_POST['date'])) {
    $clinic = $_POST['clinic'];
    $doctorName = $_POST['doctor']; // From dropdown
    $date = $_POST['date'];

    $email = $_SESSION['email'];

    // Get user ID
    $userQuery = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $userQuery->bind_param("s", $email);
    $userQuery->execute();
    $userResult = $userQuery->get_result();
    $user = $userResult->fetch_assoc();
    $userId = $user['id'];

    // Get doctor_id
    $getDoctorId = $conn->prepare("SELECT doctor_id FROM doctors WHERE doctor_name = ?");
    $getDoctorId->bind_param("s", $doctorName);
    $getDoctorId->execute();
    $result = $getDoctorId->get_result();
    $doctorData = $result->fetch_assoc();

    if (!$doctorData) {
        echo json_encode(['success' => false, 'message' => 'Doctor not found.']);
        exit();
    }

    $doctorId = $doctorData['doctor_id'];

    // Check booking slot count
    $check = $conn->prepare("SELECT COUNT(*) AS total FROM bookings WHERE doctor_id = ? AND booking_date = ? AND status = 'active'");
    $check->bind_param("is", $doctorId, $date);
    $check->execute();
    $result = $check->get_result();
    $count = $result->fetch_assoc()['total'];

    if ($count >= 10) {
        echo json_encode(['success' => false, 'message' => 'No slots available for this doctor on that date.']);
        exit();
    }

    // Check for duplicate booking for this user/doctor/date
    $duplicateCheck = $conn->prepare("SELECT COUNT(*) AS count FROM bookings WHERE account_id = ? AND doctor_id = ? AND booking_date = ? AND status = 'active'");
    $duplicateCheck->bind_param("iis", $userId, $doctorId, $date);
    $duplicateCheck->execute();
    $duplicateResult = $duplicateCheck->get_result();
    $duplicate = $duplicateResult->fetch_assoc()['count'];

    if ($duplicate > 0) {
        echo json_encode(['success' => false, 'message' => 'You already have an active booking with this doctor on this date.']);
        exit();
    }

    // Insert booking with both doctor name and ID
    $stmt = $conn->prepare("INSERT INTO bookings (account_id, clinic, doctor_id, doctor, booking_date, status) VALUES (?, ?, ?, ?, ?, 'active')");
    $stmt->bind_param("isiss", $userId, $clinic, $doctorId, $doctorName, $date);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Booking confirmed.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error while booking.']);
    }
}
?>
