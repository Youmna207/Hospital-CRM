<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Neurology</title>
        <link rel="stylesheet" href="css/all.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/clinic.css">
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
  
                    <div class="auth-buttons" style="display: none;">
                      <a href="login.php"><button class="me-2 login-btn text-capitalize" style="height: 40px; width:100px" ><i class="fa-regular fa-user me-2"></i>login</button></a>
                      <a href="signup.php"><button class="signup-btn text-capitalize ms-2" style="height: 40px; "><i class="fa-regular fa-user me-2"></i>sign up</button></a>
                    </div>
                </ul>
            </div>
        </nav>
    
        <main>
            <div class="clinic-bckground">
                <div class="clinic-bckground-overlay">
                    <h2 class="booking-quote text-capitalize">book your appointment <br>with confidence and care.</h2>
                </div>
            </div>
        </main>

        <section class="drs-sec">
            <div class="container">
                <div class="drs-container d-flex">
                    <div class="dr pb-4">
                        <div class="dr-img dr-img-2 mt-3"></div>
                        <div class="description container p-4">
                            <h4 class="dr-name text-capitalize">dr. laila samy</h4>
                            <hr>
                            <p class="dr-speciality">Tuesday & Saturday: from 12 PM to 2 PM</p>
                            <p class="dr-speciality">Consultant of Neurology & Retina - Research Institute of</p>
                        </div>
                        <div class="book-btn-container">
                            <a href="booknow.php"><button class="book-btn text-capitalize fw-bold">book now</button></a>
                        </div>
                    </div><!-- /dr -->

                    <div class="dr pb-4">
                        <div class="dr-img dr-img-1 mt-3"></div>
                        <div class="description container p-4">
                            <h4 class="dr-name text-capitalize">dr. hossam fathy</h4>
                            <hr>
                            <p class="dr-speciality">Wednesday & Friday: from 9 AM to 1 PM</p>
                            <p class="dr-speciality">Consultant of Brain and Nerve Disorders</p>
                        </div>
                        <div class="book-btn-container mt-1">
                            <a href="booknow.php"><button class="book-btn text-capitalize fw-bold">book now</button></a>
                        </div>
                    </div><!-- /dr -->
                </div><!-- /drs-container -->

                <div class="drs-container">
                    <div class="dr pb-4 m-auto pt-1">
                        <div class="dr-img dr-img-2 mt-3"></div>
                        <div class="description container p-4">
                            <h4 class="dr-name text-capitalize">dr. rasha farghali</h4>
                            <hr>
                            <p class="dr-speciality">Thursday: from 12 PM to 3 PM</p>
                            <p class="dr-speciality">Consultant of Brain and Nerve Disorders</p>
                        </div>
                        <div class="book-btn-container">
                            <a href="booknow.php"><button class="book-btn text-capitalize fw-bold">book now</button></a>
                        </div>
                    </div><!-- /dr -->
                </div>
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