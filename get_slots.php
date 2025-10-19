<?php
include 'connect.php';

if (isset($_GET['doctor']) && isset($_GET['date'])) {
    $doctor = $_GET['doctor'];
    $date = $_GET['date'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS booked FROM bookings WHERE doctor = ? AND booking_date = ? AND status = 'active'");
    $stmt->bind_param("ss", $doctor, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode(['booked' => (int)$row['booked']]);
}
?>
