<?php 
include 'connect.php';
session_start();

function isValidPhone($phone) {
    return preg_match('/^\d{9,15}$/', $phone);
}
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
function isValidPassword($password) {
    return preg_match('/^(?=.*\d)(?=.*[\W_]).{8,}$/', $password);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle Sign Up
    if (isset($_POST['signUp'])) {
        $fullName = $_POST['fullname'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $password = $_POST['password'] ?? '';
        if ($fullName && $email && $phone && $password) {
            // Validate inputs
            if (!isValidEmail($email)) {
                echo "Invalid email format.";
                exit();
            }
            if (!isValidPhone($phone)) {
                echo "Phone number must be digits only, 9 to 15 characters long.";
                exit();
            }
            if (!isValidPassword($password)) {
                echo "Password must be at least 8 characters long, include at least one number and one special character.";
                exit();
            }
            $checkEmail = "SELECT * FROM users WHERE email = '$email'";
            $result = $conn->query($checkEmail);
            if ($result->num_rows > 0) {
                echo "Email Address Already Exists!";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertQuery = "INSERT INTO users (fullName, email, phone, password)
                                VALUES ('$fullName', '$email', '$phone', '$hashedPassword')";
                if ($conn->query($insertQuery) === TRUE) {
                    header("Location: login.php");
                    exit();
                } else {
                    echo "Error: " . $conn->error;
                }
            }
        } else {
            echo "Please fill in all required fields.";
        }
    }

    // Handle Sign In
    elseif (isset($_POST['signIn'])) {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($email && $password) {
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row['password'])) {
                    $_SESSION['email'] = $row['email'];
                    header("Location: home.php");
                    exit();
                } else {
                    echo "Incorrect password.";
                }
            } else {
                echo "Email not found.";
            }
        } else {
            echo "Please enter both email and password.";
        }
    }
}
?>
