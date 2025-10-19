<?php
session_start();
require 'connect.php'; // your database connection

$patient_id = $_POST['patient_id'];
$doctor = $_POST['doctor'];
$clinic = $_POST['clinic'];
$date = $_POST['date'];

$stmt = $conn->prepare("INSERT INTO bookings (patient_id, doctor, clinic, date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $patient_id, $doctor, $clinic, $date);
$stmt->execute();
$stmt->close();

header("Location: bookings.php");
exit;
?>
