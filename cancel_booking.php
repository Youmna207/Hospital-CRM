<?php
include 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingId = $_POST['booking_id'];
    $updateQuery = "UPDATE bookings SET status = 'cancelled' WHERE id = $bookingId";
    $conn->query($updateQuery);
    header("Location: mybookings.php");
    exit();
}
?>
