<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/services.css">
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
      </ul>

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
    </div>
  </nav>

  <section class="services-sec p-5">
    <div class="ourservices-container d-flex">
      <div class="services-quote-container container me-5">
        <h2 class="services-title text-capitalize fw-bold mb-5">our services</h2>
        <p class="services-quote-p">At Helwan University Hospital, we are committed to delivering comprehensive healthcare services with excellence and compassion. From routine check-ups to specialized treatments, our dedicated team ensures every patient receives the care they deserve.</p>
      </div><!-- /services-quote-container -->
      <div class="services-bckground">
    </div><!-- /ourservices-container -->
  </section>

  <section class="clinical-sec container">
    <div class="clinical-container">
      <div class="clinical-bckground"></div>
      <div class="clinical-services-container d-flex">
        <div class="clinical-service text-center">
          <img src="images/Radiology.jpeg" alt="" class="clinical-service-img mb-4">
          <h5 class="clinical-servie-name text-capitalize fw-bold">radiology</h5>
          <p class="clinical-service-content p-3">MRI, CT Scan, X-Ray, and Ultrasound services.</p>
          <a href="bookradio.php" class=""><button class="services-book-btn text-capitalize mb-3 mt-4">book now</button></a>
        </div><!-- /clinical-service -->
        <div class="clinical-service text-center">
          <img src="images/laboratory.jpg" alt="" class="clinical-service-img mb-4">
          <h5 class="clinical-servie-name text-capitalize fw-bold">laboratory</h5>
          <p class="clinical-service-content p-3">Full diagnostic lab services including blood tests, cultures, and hormone analysis.</p>
          <a href="booklab.php" class=""><button class="services-book-btn text-capitalize mb-3">book now</button></a>
        </div><!-- /clinical-service -->
        <div class="clinical-service text-center">
          <img src="images/pharmacy.jpg" alt="" class="clinical-service-img mb-4">
          <h5 class="clinical-servie-name text-capitalize fw-bold">pharmacy</h5>
          <p class="clinical-service-content p-3">Hospital pharmacy providing prescribed medications to inpatients and outpatients.</p>
          <a href="pharmacy.php" class=""><button class="services-book-btn text-capitalize mb-3">book now</button></a>
        </div><!-- /clinical-service -->
        <div class="clinical-service text-center">
          <img src="images/emergency.jpg" alt="" class="clinical-service-img mb-4">
          <h5 class="clinical-servie-name text-capitalize fw-bold">emergency</h5>
          <p class="clinical-service-content p-3">24/7 emergency care with specialized medical teams.</p>
          <a href="bookemergency.php" class=""><button class="services-book-btn text-capitalize mb-3 mt-4">book now</button></a>
        </div><!-- /clinical-service -->
      </div><!-- /clinical-services-container -->
    </div><!-- /clinical-container -->
  </section>

  <section class="academic-sec my-5">
    <div class="academic-container container">
      <div class="academic-service-1 academic-service d-flex px-5 py-5">
        <img src="images/practical training.jfif" alt="" class="academic-service-img me-5">
        <div class="academic-content-container mt-4">
          <h3 class="academic-content-title text-capitalize">medical student training</h3>
          <p class="academic-service-content">We provide clinical rotations for Helwan University medical students in departments such as Internal Medicine, Surgery, Pediatrics, Gynecology, and Emergency Medicine. Students gain hands-on experience through ward rounds, outpatient clinics, and supervised case discussions, with regular evaluations.</p>
        </div><!-- /academic-content-container -->
      </div><!-- /academic-service -->

      <div class="academic-service-2 academic-service d-flex mt-5 py-5 ps-5">
        <div class="academic-content-container mt-4 me-5">
          <h3 class="academic-content-title text-capitalize">nursing education</h3>
          <p class="academic-service-content">Our hospital offers practical training for nursing students and new graduates. Trainees learn essential clinical skills in various departments including ICU and ER, under the guidance of experienced nurses. Training includes hygiene, injections, patient care, and emergency protocols.</p>
        </div><!-- /academic-content-container -->
        <img src="images/nurses.jfif" alt="" class="academic-service-img me-5">
      </div><!-- /academic-service -->

      <div class="academic-service-1 academic-service d-flex mt-5 px-5 py-5">
        <img src="images/workshops.jfif" alt="" class="academic-service-img me-5">
        <div class="academic-content-container mt-4">
          <h3 class="academic-content-title text-capitalize">continuing medical education (CME)</h3>
          <p class="academic-service-content">We conduct regular workshops, lectures, and seminars for doctors and nurses. Topics include medical updates, patient safety, diagnostics, and treatment protocols. Certificates and CME hours are awarded upon completion.</p>
        </div><!-- /academic-content-container -->
      </div><!-- /academic-service -->
    </div><!-- /academic-container -->
  </section>

  <footer class="bg-dark mt-4">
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