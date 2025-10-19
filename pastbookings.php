<!DOCTYPE html>
<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['email'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT id FROM users WHERE email = '$email'";
$result = $conn->query($query);
$user = $result->fetch_assoc();
$userId = $user['id'];

// Query to fetch past bookings (status = 'used')
$bookingsQuery = "SELECT * FROM bookings WHERE account_id = $userId AND status = 'used' ORDER BY booking_date DESC";
$bookingsResult = $conn->query($bookingsQuery);
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Bookings</title>
        <link rel="stylesheet" href="css/all.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/bookings.css">
        <link rel="stylesheet" href="http://cdn.jsdeliver.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    </head>
    <body>
        <nav class="navbar px-3 fixed-top" style="height: 100px;">
            <div class="container">
              <a href="home.php" class="logo">
                <img src="images/ChatGPT_Image_Apr_8__2025__06_38_15_PM-removebg-preview.png" alt="" class="logo-img" height="140px">
              </a>   
              <ul class="nav-ul text-capitalize">
                <div class="list-btn list-btn-1">
                  <li><a href="home.php">home</a></li>
                </div>
                <div class="list-btn list-btn-2 ms-4">
                  <li><a href="services.php">our services</a></li>
                </div>
                <div class="list-btn list-btn-3 ms-4">
                  <li><a href="clinics.php">clinics
                    <i class="fa-solid fa-chevron-down dropdown-arrow fs-6"></i></a>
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
                  </li>
                </div>
                <div class="list-btn list-btn-4 ms-4">
                  <li><a href="partners.php">partners</a></li>
                </div>
                <div class="list-btn list-btn-5 ms-4">
                  <li><a href="about.php">about us</a></li>
                </div>
                <div class="list-btn list-btn-6 ms-4">
                  <li><a href="contact.php" >contact us</a></li>
                </div>
      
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

        <main class="container" style="margin-top: 10%;">
            <ul class="account-pages d-flex">
                <li class="acc-page"><a href="profile.php" class="text-capitalize">my account</a></li>
                <li class="acc-page"><a href="mybookings.php" class="text-capitalize">my bookings</a></li>
            </ul><!-- /account-pages -->
            <hr class="profile-line mb-4">

            <div class="manage-container mt-5">
                <h3 class="manage-title fw-bold">Manage your bookings</h3>
                <p class="manage-p mt-4">Review your completed bookings</p>

                <div class="manage-options mt-5">
                    <ul class="bookings-pages d-flex">
                        <li class="bookings-page"><a href="mybookings.php" class="text-capitalize">upcoming</a></li>
                        <li class="bookings-page"><a href="pastbookings.php" class="text-capitalize fw-bold">past</a></li>
                        <li class="bookings-page"><a href="booked_services.php" class="text-capitalize">services</a></li>
                    </ul><!-- /manage-options -->
                </div><!-- /manage-options -->
                <hr class="profile-line mb-4">

                <div class="bookings-content" id="past-bookings">
                    <?php if ($bookingsResult->num_rows === 0): ?>
                        <p class="text-center fs-4 text-muted mt-5 pt-5">No past bookings available.</p>
                    <?php else: ?>
                        <?php while($booking = $bookingsResult->fetch_assoc()): ?>
                            <div class="card mb-3 p-3 shadow">
                                <h5 class="text-capitalize"><?= $booking['doctor'] ?></h5>
                                <p class="text-capitalize"><strong>Clinic:</strong> <?= $booking['clinic'] ?></p>
                                <p><strong>Date:</strong> <?= $booking['booking_date'] ?></p>
                                <p><strong>Status:</strong> Used</p>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div><!-- /manage-container -->

        </main>

        <footer class="bg-dark mt-5">
            <div class="footer-container container d-flex ">
              <div class="row">
                <div class="f-logo col-sm">
                  <img src="images/ChatGPT_Image_Apr_8__2025__06_56_10_PM-removebg-preview.png" alt="logo" class="f-logo-pic mt-3 " height="170px">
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
                </div><!-- /footer-nav-links -->
      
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
                  <a href="" class="footer-icon"><i class="fa-brands fa-square-facebook"></i></a>
                  <a href="" class="footer-icon"><i class="fa-brands fa-square-whatsapp"></i></a>
                  <a href="" class="footer-icon"><i class="fa-brands fa-linkedin"></i></a>
                  <a href="" class="footer-icon"><i class="fa-brands fa-youtube"></i></a>
                  <a href="" class="footer-icon"><i class="fa-brands fa-square-x-twitter"></i></a>
                </div><!-- /footer-icons -->
              </div>
            </div><!-- /footer-container -->
            <hr class="text-light mx-5">
            <div class="f-copyrights text-light text-center">&copy; 2025 Helwan University Hospital. All rights reserved.</div>
          </footer>
      
        <script src="javascript/bootstrap.min.js"></script>
        <script src="javascript/script.js"></script>
    </body>
</html>
