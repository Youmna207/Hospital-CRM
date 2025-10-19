<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Partners</title>
        <link rel="stylesheet" href="css/all.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/partners.css">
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
                    <div class="auth-buttons" style="display: none;">
                      <a href="login.php"><button class="me-2 login-btn text-capitalize" style="height: 40px; width:100px" ><i class="fa-regular fa-user me-2"></i>login</button></a>
                      <a href="signup.php"><button class="signup-btn text-capitalize ms-2" style="height: 40px; "><i class="fa-regular fa-user me-2"></i>sign up</button></a>
                    </div>
                </ul>
            </div>
        </nav>

        <main>
            <div class="partners-bckground">
                <div class="partners-bckground-overlay">
                    <div class="partners-title-container">
                       <h3 class="partners-title text-capitalize text-center fw-bold" style="padding-top:180px; color: #e0e0e0; font-size: 55px;">our trusted partners</h3>
                    </div>
                </div>
            </div>
        </main>

        <section class="container">
            <div class="partners-parent container">
                <div class="partners-child d-flex">
                    <div class="partner pt-4">
                        <img src="images/Elezaby.png" alt="logo" class="partner-logo partner-logo-1">
                        <div class="partner-content-container px-4 mt-5">
                            <p class="partner-content">We partner with Elezaby to ensure our patients receive trusted, high-quality medications quickly and safely.</p>
                            <p class="partner-no"><i class="fa-solid fa-phone"></i> 19600</p>
                            <a href="https://www.elezabypharmacy.com/en/store-locator/" class="partner-branches">Learn more ></a>
                        </div><!-- /partner-content-container -->
                    </div><!-- /partner -->

                    <div class="partner partner-2 pt-4">
                        <img src="images/logo.png" alt="logo" class="partner-logo partner-logo-2">
                        <div class="partner-content-container px-4 mt-5">
                            <p class="partner-content pt-2">Through Almokhtabar, we offer reliable lab tests with accurate results and efficient service.</p>
                            <p class="partner-no"><i class="fa-solid fa-phone"></i> 19014</p>
                            <a href="https://almokhtabar.com/en/branches/" class="partner-branches">Learn more ></a>
                        </div><!-- /partner-content-container -->
                    </div><!-- /partner -->

                    <div class="partner partner-3 pt-3">
                        <img src="images/Alfa Scan.png" alt="logo" class="partner-logo partner-logo-3">
                        <div class="partner-content-container px-4 mt-4">
                            <p class="partner-content">Alfa Scan supports our hospital with advanced imaging services for fast and accurate diagnoses.</p>
                            <p class="partner-no"><i class="fa-solid fa-phone"></i> 16171</p>
                            <a href="https://alfascan.com/en/branches/" class="partner-branches">Learn more ></a>
                        </div><!-- /partner-content-container -->
                    </div><!-- /partner -->
                </div><!-- /partners-child -->
            </div><!-- /partners-parent -->

            <div class="partners-sec1 mt-5 pt-5">
                <p class="partner-paragraph">At our hospital, we recognize that delivering high-quality, patient-centered care requires more than 
                internal excellence—it demands strong, strategic collaboration. That’s why we maintain partnerships with leading organizations 
                across insurance, diagnostics, academia, and medical technology. These trusted alliances enable us to streamline workflows, 
                optimize patient access to care, and integrate the latest innovations in medical research and diagnostics.</p>

                <p class="partner-paragraph mt-4">By working closely 
                with insurance providers, we ensure comprehensive coverage and simplified administrative processes for our patients. 
                Our diagnostic partners support us with accurate, real-time lab results that enhance clinical decision-making, while academic 
                affiliations contribute to ongoing staff development, research initiatives, and knowledge exchange. Through these partnerships,
                we not only expand our capabilities but also maintain compliance with international healthcare standards, ensuring operational 
                efficiency and exceptional clinical outcomes across all departments.</p>
            </div><!-- /partners-sec1 -->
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
    </body>
</html>