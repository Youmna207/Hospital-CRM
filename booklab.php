<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); // Or wherever your login page is
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory</title>
    <link rel="stylesheet" href="css/all.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/bookradio.css" />
    <link rel="stylesheet" href="http://cdn.jsdeliver.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <style>
        .bookingradio-btn a{
            text-decoration: none;
            color: aliceblue;
            transition: 0.5s;
        }
        .bookingradio-btn:hover a{
            color: #123968;
        }
    </style>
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
                </div><!-- /list-btn -->
                <div class="list-btn list-btn-2 ms-4">
                    <li><a href="services.php">our services</a></li>
                </div><!-- /list-btn -->
                <div class="list-btn list-btn-3 ms-4">
                    <li><a href="clinics.php">clinics<i class="fa-solid fa-chevron-down dropdown-arrow fs-6"></i></a>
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
                </div><!-- /list-btn -->
                <div class="list-btn list-btn-4 ms-4">
                    <li><a href="partners.php">partners</a></li>
                </div><!-- /list-btn -->
                <div class="list-btn list-btn-5 ms-4">
                    <li><a href="about.php">about us</a></li>
                </div><!-- /list-btn -->
                <div class="list-btn list-btn-6 ms-4">
                    <li><a href="contact.php" >contact us</a></li>
                </div><!-- /list-btn -->


                <div class="profile-dropdown ms-5">
                    <img src="images/default-avatar-icon-of-social-media-user-vector.jpg" alt="Profile" class="profile-pic" onclick="toggleDropdown()">
                    <div class="profile-dropdown-content" id="dropdownMenu">
                        <a href="profile.php">My Account</a>
                        <a href="mybookings.php">My Bookings</a>
                        <hr>
                        <a href="logout.php">Log Out</a>
                    </div><!-- /profile-dropdown-content -->
                </div><!-- /profile-dropdown -->
                <!-- <button class="logout-btn ms-4" onclick="logout()"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</button>-->
            </ul>
        </div>
    </nav>

    <section class="bookingradio-sec container">
        <div class="bookingradio-container d-flex">
            <div class="bookingradio-card bookingradio-card pb-5">
                <h3 class="bookradio-title fw-bold mt-2 mb-4">Laboratory Test</h3>
                <form method="POST" enctype="multipart/form-data" class="bookingradio-form">

                    <!-- Laboratory Booking -->
                    <div class="bookradio-container mb-4 border p-4 rounded">
                        <div class="radio-service-container pt-4 ps-5">
                            <label class="form-label radio-service-title me-3 fw-bold">Select Test:</label>
                            <select id="labTest" class="mb-2 bookingradio-select radio-date-input text-center text-muted ms-4">
                                <option hidden>-- Select --</option>
                                <option value="Blood test">Blood test</option>
                                <option value="Urinalysis">Urinalysis</option>
                                <option value="Basic metabolic panel">Basic metabolic panel</option>
                                <option value="Complete blood count">Complete blood count</option>
                                <option value="Genetic testing">Genetic testing</option>
                                <option value="Thyroid function tests">Thyroid function tests</option>
                                <option value="Cardiac biomarkers">Cardiac biomarkers</option>
                                <!-- Add more as needed -->
                            </select>
                        </div><!-- /radio-service-container -->
                        <div class="radio-date-container pt-4 ps-5">
                            <label class="form-label radio-date-title me-3 fw-bold">Select date:</label>
                            <input type="date" id="labDate" min="" class="bookingradio-select radio-date-select mb-2 text-center text-muted">
                        </div><!-- /radio-date-container -->
                        <div class="radio-btn-container ps-5 ">
                            <button type="button" class="btn bookingradio-btn" onclick="bookService('laboratory')">Book Lab Test</button>
                        </div><!-- /radio-btn-container -->
                        <div class="view-bookings-btn-container ps-5 mt-4">
                            <button class="view-bookings-btn bookingradio-btn"><a href="booked_services.php">View My Bookings</a></button>
                        </div>
                    </div>
                </form>

            </div>    
            <div class="bookradio-img-container"></div>
        </div>
    </section>
    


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
                    <a href="https://www.facebook.com/HelwanUniversity.Egy?mibextid=LQQJ4d" class="footer-icon"><i class="fa-brands fa-square-facebook"></i></a>
                    <a href="" class="footer-icon"><i class="fa-brands fa-square-whatsapp"></i></a>
                    <a href="https://www.linkedin.com/school/helwan-university/" class="footer-icon"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://youtube.com/@helwan.university?si=weg9cONufdlDoM8r" class="footer-icon"><i class="fa-brands fa-youtube"></i></a>
                    <a href="" class="footer-icon"><i class="fa-brands fa-square-x-twitter"></i></a>
                </div><!-- /footer-icons -->
            </div>
        </div><!-- /footer-container -->
        <hr class="text-light mx-5">
        <div class="f-copyrights text-light text-center">&copy; 2025 Helwan University Hospital. All rights reserved.</div>
    </footer>

    <script src="javascript/bootstrap.min.js"></script>
    <script src="javascript/script.js"></script>
    <script>
    // Prevent past date selection
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('labDate');
            const today = new Date().toISOString().split('T')[0];
            input.min = today;
        });
    </script>
</body>
</html>