<?php
include 'connect.php';

if (isset($_POST['doctor']) && isset($_POST['date'])) {
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];

    // Prepare the SQL query with parameter binding
    $stmt = $conn->prepare("SELECT COUNT(*) AS booked_slots FROM bookings WHERE doctor = ? AND booking_date = ? AND status IN ('active', 'used')");
    $stmt->bind_param("ss", $doctor, $date);
    $stmt->execute();
    
    // Get the result and fetch the row
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Output the result as JSON
    echo json_encode(['booked' => (int)$row['booked_slots']]);
}
?>
