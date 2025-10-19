<?php
session_start();
include 'connect.php';

function isValidPhone($phone) {
    return preg_match('/^\d{9,15}$/', $phone);
}
function isValidPassword($password) {
    return preg_match('/^(?=.*\d)(?=.*[\W_]).{8,}$/', $password);
}

if (!isset($_SESSION['email'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit();
}

$email = $_SESSION['email'];
$userQuery = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($userQuery);
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullname'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    if (!empty($fullName) && !empty($phone)) {
        if (!isValidPhone($phone)) {
            echo "<script>alert('Phone number must be digits only, 9 to 15 characters long.');</script>";
            exit();
        }

        $updatePassword = '';
        if (!empty($password)) {
            if (!isValidPassword($password)) {
                echo "<script>alert('Password must be at least 8 characters long, include at least one number and one special character.');</script>";
                exit();
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $updatePassword = ", password = '$hashedPassword'";
        }

        $updateQuery = "UPDATE users SET fullName = '$fullName', phone = '$phone' $updatePassword WHERE email = '$email'";
        if ($conn->query($updateQuery)) {
            echo "<script>alert('Profile updated successfully.'); window.location.href = 'profile.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating profile.');</script>";
        }
    } else {
        echo "<script>alert('Please fill in all fields.');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <link rel="stylesheet" href="css/all.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<nav class="navbar px-3 fixed-top" style="height: 100px;">
  <div class="container">
    <a href="home.php" class="logo">
      <img src="images/ChatGPT_Image_Apr_8__2025__06_38_15_PM-removebg-preview.png" alt="" class="logo-img" height="140px">
    </a>
    <ul class="nav-ul text-capitalize">
      <div class="list-btn list-btn-1"><li><a href="home.php">home</a></li></div>
      <div class="list-btn list-btn-2 ms-4"><li><a href="services.php">our services</a></li></div>
      <div class="list-btn list-btn-3 ms-4"><li><a href="clinics.php">clinics<i class="fa-solid fa-chevron-down dropdown-arrow fs-6"></i></a>
        <div class="dropdown-container">
          <div class="dropdown-content">
            <a href="Ophthalmology.php" class="text-dark">Ophthalmology</a>
            <a href="Orthopedics.php" class="text-dark">Orthopedics</a>
            <a href="Pulmonology.php" class="text-dark">Pulmonology</a>
            <a href="Psychiatry.php" class="text-dark">Psychiatry</a>
          </div>
          <div class="dropdown-content">
            <a href="Internist.php" class="text-dark">Internist</a>
            <a href="Otolaryngology.php" class="text-dark">Otolaryngology</a>
            <a href="Cardiology.php" class="text-dark">Cardiology</a>
            <a href="Neurology.php" class="text-dark">Neurology</a>
          </div>
        </div>
      </li></div>
      <div class="list-btn list-btn-4 ms-4"><li><a href="partners.php">partners</a></li></div>
      <div class="list-btn list-btn-5 ms-4"><li><a href="about.php">about us</a></li></div>
      <div class="list-btn list-btn-6 ms-4"><li><a href="contact.php">contact us</a></li></div>
      <div class="profile-dropdown ms-5">
        <img src="images/default-avatar-icon-of-social-media-user-vector.jpg" alt="Profile" class="profile-pic" onclick="toggleDropdown()">
        <div class="profile-dropdown-content" id="dropdownMenu">
          <a href="profile.php">My Account</a>
          <a href="mybookings.php">My Bookings</a>
          <hr>
          <a href="logout.php">Log Out</a>
        </div>
      </div>
    </ul>
  </div>
</nav>

<section class="first-sec" style="margin-top: 10%;">
  <div class="acc-personal-info container">
    <ul class="account-pages d-flex">
      <li class="acc-page"><a href="profile.php" class="text-capitalize fw-bold">my account</a></li>
      <li class="acc-page"><a href="mybookings.php" class="text-capitalize">my bookings</a></li>
    </ul>
    <hr class="profile-line mb-4">

    <div class="account-container">
      <div class="mb-4">
        <h3 class="account-title text-capitalize fw-bold mb-3">account</h3>
        <p>View and edit your personal info below.</p>
      </div>
      <hr class="mb-4">
      <div>
        <h5 class="personal-info-title text-capitalize fw-bold mb-3">Personal info</h5>
        <p>Update your personal information.</p>
      </div>
      <form method="POST" class="personal-info-form mt-4">
        <div class="name-info-container d-flex">
          <div class="mb-4 position-relative">
            <label for="fullname" class="fname-label d-block mb-2">Full Name</label>
            <input type="text" id="fullName" class="px-2" name="fullname" value="<?= htmlspecialchars($user['fullName']) ?>">
          </div>

          <div class="lname-container position-relative">
            <label for="email" class="email-label d-block mb-2">Email</label>
            <input type="text" id="email" class="px-2 bg-light" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
          </div>
        </div>

        <div class="personal-email-container d-flex">
          <div class="mb-4 position-relative" style="position: relative;">
            <label for="password" class="password-label d-block mb-2">New Password</label>
            <input type="password" id="password" class="px-2" name="password" placeholder="Enter new password">
          </div>

          <div class="phone-container position-relative">
            <label for="Phone" class="Phone-label d-block mb-2">Phone</label>
            <input type="text" id="Phone" class="px-2" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
          </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
      </form>
    </div>
  </div>
</section>

<footer class="bg-dark mt-5">
  <div class="footer-container container d-flex">
    <div class="row">
      <div class="f-logo col-sm">
        <img src="images/ChatGPT_Image_Apr_8__2025__06_56_10_PM-removebg-preview.png" alt="logo" class="f-logo-pic mt-3" height="170px">
        <p class="f-logo-p">Helwan University Hospital is a leading medical facility devoted to offering comprehensive, high-quality healthcare services and advancing medical education and research.</p>
      </div>
      <div class="footer-nav-links col-sm pt-2">
        <p class="footer-title text-capitalize ps-4 fs-4 fw-bold">quick links</p>
        <ul class="f-ul-links text-capitalize">
          <li><a href="home.php">home</a></li>
          <li><a href="services.php">our services</a></li>
          <li><a href="clinics.php">clinics</a></li>
          <li><a href="partners.php">partners</a></li>
          <li><a href="about.php">about us</a></li>
          <li><a href="contact.php">contact us</a></li>
        </ul>
      </div>
      <div class="footer-nav-links col-sm pt-2">
        <p class="footer-title text-capitalize ps-4 fs-4 fw-bold">actions</p>
        <ul class="f-ul-links text-capitalize">
          <li><a href="">book appointments</a></li>
          <li><a href="services.php">patient portal</a></li>
          <li><a href="bookradio.php">book radiology</a></li>
          <li><a href="booklab.php">book laboratory test</a></li>
          <li><a href="pharmacy.php">pharmacy prescription upload</a></li>
          <li><a href="bookemergency.php">emergency request</a></li>
        </ul>
      </div>
      <div class="footer-icons col-sm pt-4">
        <a href="https://www.facebook.com/HelwanUniversity.Egy" class="footer-icon"><i class="fa-brands fa-square-facebook"></i></a>
        <a href="#" class="footer-icon"><i class="fa-brands fa-square-whatsapp"></i></a>
        <a href="https://www.linkedin.com/school/helwan-university/" class="footer-icon"><i class="fa-brands fa-linkedin"></i></a>
        <a href="https://youtube.com/@helwan.university" class="footer-icon"><i class="fa-brands fa-youtube"></i></a>
        <a href="#" class="footer-icon"><i class="fa-brands fa-square-x-twitter"></i></a>
      </div>
    </div>
  </div>
  <hr class="text-light mx-5">
  <div class="text-light text-center">&copy; 2025 Helwan University Hospital. All rights reserved.</div>
</footer>

<script src="javascript/bootstrap.min.js"></script>
<script src="javascript/script.js"></script>
<script>
  const togglePassword = document.getElementById('togglePassword');
  const passwordField = document.getElementById('password');
  togglePassword.addEventListener('click', () => {
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);
    togglePassword.classList.toggle('fa-eye-slash');
  });
  
</script>
</body>
</html>
