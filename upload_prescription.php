<?php
session_start();
include("connect.php");

if (!isset($_SESSION['email'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit();
}

$email = $_SESSION['email'];
$query = $conn->prepare("SELECT id FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('User not found.'); window.location.href = 'services.php';</script>";
    exit();
}

$user_id = $user['id'];

if (isset($_FILES['prescription']) && $_FILES['prescription']['error'] === 0) {
    $target_dir = "uploads/prescriptions/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true); // Create the folder if not exists
    }

    $file_name = basename($_FILES['prescription']['name']);
    $target_file = $target_dir . time() . "_" . $file_name;

    if (move_uploaded_file($_FILES['prescription']['tmp_name'], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO pharmacy_orders (user_id, file_path, upload_time) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $target_file);
        if ($stmt->execute()) {
            echo "<script>alert('Prescription uploaded successfully.'); window.location.href = 'services.php';</script>";
        } else {
            echo "<script>alert('Database error.'); window.location.href = 'services.php';</script>";
        }
    } else {
        echo "<script>alert('Failed to move uploaded file.'); window.location.href = 'services.php';</script>";
    }
} else {
    echo "<script>alert('No file uploaded or file error.'); window.location.href = 'services.php';</script>";
}
?>
