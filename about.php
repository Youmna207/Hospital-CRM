<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/aboutus.css">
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


    <main class="about-main-sec">
      <div class="about-container d-flex">
        <div class="about-background">
          <div class="about-bck-overlay">
            <div class="about-quote-container">
              <h2 class="about-quote text-capitalize fw-bold">about</h2>
              <h2 class="about-quote text-capitalize fw-bold">our</h2>
              <h2 class="about-quote text-capitalize fw-bold">hospital</h2>
            </div>
          </div>
        </div>
        <div class="about-info px-4">
          <p class="ps-2">Helwan University Hospital is one of the leading medical institutions affiliated with Helwan University, 
            located in the southern part of Greater Cairo, Egypt. Established with a mission to serve both the academic and public communities, 
            the hospital plays a dual role in providing high-quality medical care and supporting the practical training of future healthcare 
            professionals. As an integral part of Helwan University's medical faculty, the hospital is deeply involved in clinical education, 
            offering students hands-on experience in a real-world healthcare environment. This strengthens the academic foundation of medical 
            education while also ensuring that patients receive care based on the latest medical knowledge and practices.
          </p>

          <p class="mt-5 ps-2">The hospital is equipped with modern medical technologies and staffed by a highly qualified team of doctors, 
            nurses, and technicians. It offers a comprehensive range of medical services across various specialties, including internal medicine, 
            surgery, pediatrics, cardiology, obstetrics and gynecology, and emergency medicine. In addition to inpatient and outpatient services, 
            Helwan University Hospital places a strong emphasis on preventive care, community outreach, and public health awareness.
          </p>
        </div>
      </div>
    </main>
    <hr class="main-line">

    <section class="vision-sec container mt-5">
      <div class="vision-sec-container message-container d-flex mb-5">
        <div class="vision-sec-content message-content">
          <h3 class="message-title fw-bold mb-4">The Message:</h3>
          <p class="message-p">Providing medical treatment for Helwan University students and offering affordable healthcare services 
            to the university's staff and faculty members. Additionally, serving the local community by delivering high-quality healthcare 
            at reduced and economical prices.</p>
        </div><!-- /message-content -->
        <div class="vision-sec-img message-img"></div><!-- /message-img -->
      </div><!-- /message-container -->

      <div class="vision-sec-container vision-container d-flex mb-5">
        <div class="vision-sec-img vision-img"></div>
        <div class="vision-content">
          <h3 class="vision-title fw-bold mb-4">The Vision:</h3>
          <ul class="vision-p">
            <li>To provide high-quality healthcare services to university students.</li>
            <li>To offer excellent medical care at affordable and reduced prices for the university’s staff and faculty members.</li>
            <li>To deliver high-quality and economical healthcare services to local residents and employees of partner companies and factories.</li>
            <li>To increase economic revenue by treating local residents, company employees, and university staff in order to cover the 
              costs of student healthcare, thereby allowing the state budget allocated for student treatment to be redirected to other 
              national priorities.</li>
          </ul>
        </div><!-- /vision-content -->
      </div><!-- /vision-container -->

      <div class="vision-sec-container Objectives-container d-flex mb-5">
        <div class="vision-sec-content Objectives-content">
          <h3 class="vision-title fw-bold mb-4">The Objectives:</h3>
          <ul class="vision-p">
            <li>To provide high-quality medical services to all Helwan University students free of charge./li>
            <li>To offer affordable, high-quality healthcare services to local residents and university staff.</li>
            <li>To enhance the quality of healthcare services while generating economic returns that contribute to service improvement and 
              achieving self-sufficiency.</li>
            <li>To establish partnerships and cooperation with high-standard hospitals, enabling the treatment of students near their place 
              of residence, especially in cases of chronic illnesses and medical emergencies..</li>
          </ul>
        </div><!-- /Objectives-content -->
        <div class="vision-sec-img Objectives-img"></div>
      </div><!-- /Objectives-container -->
    </section><!-- /vision-sec -->

    <section class="team-sec">
      <h3 class="team-head text-capitalize text-center fw-bold py-5">meet our team</h3>
      <div class="team-container d-flex px-5">
        <div class="team-member text-center">
          <div class="team-img team-img-1 pt-2">
            <img src="images/whatsapp-image-2024-08-08-at-13.21.41-1.jpg" alt="" class="member-img">
          </div>
          <div class="team-description p-4">
            <h3 class="member-name pb-4">Dr.Hossam Mohammed Kamal Refaay</h3>
            <p class="team-member-title fw-bold">Vice President of the University for Education and Student Affairs</p>
            <p class="member-content">The Vice President for Education and Student Affairs is responsible for overseeing all 
              matters related to undergraduate students, including cultural, sports, social, and health-related affairs. He also 
              chairs the University Council for Education and Student Affairs.
            </p>
          </div><!-- /team-description -->
        </div><!-- /team-member -->

        <div class="team-member text-center">
          <div class="team-img team-img-3 pt-2">
            <img src="images/whatsapp-image-2024-08-08-at-13.21.19.jpg" alt="" class="member-img">
          </div>
          <div class="team-description p-4">
            <h3 class="member-name pb-4">Dr. Emad Mohamed Abo Eldahab</h3>
            <p class="team-member-title fw-bold">Vice President of the University for Postgraduate Studies and Research</p>
            <p class="member-content">The Vice President for Postgraduate Studies and Research is responsible for strengthening 
              cultural and scientific relations between the university and other universities, research centers, institutes, 
              and scientific bodies both within the country and abroad. He also chairs the University Council for Postgraduate Studies 
              and Research.
            </p>
          </div><!-- /team-description -->
        </div><!-- /team-member -->

        <div class="team-member text-center">
          <div class="team-img team-img-4 pt-2">
            <img src="images/whatsapp-image-2024-08-28-at-2.13.11-pm.jpg" alt="" class="member-img">
          </div>
          <div class="team-description p-4">
            <h3 class="member-name pb-4">Dr. Waleed Mohamed Kamal Eldeen</h3>
            <p class="team-member-title fw-bold">Vice President of the University for Community Service and Environmental Development</p>
            <p class="member-content">The Vice President for Community Service and Environmental Development is responsible for 
              matters related to community service and environmental development. He also oversees the university's special-purpose 
              centers and units, and chairs the University Council for Community Service and Environmental Development.
            </p>
          </div><!-- /team-description -->
        </div><!-- /team-member -->
      </div><!-- /team-container -->
    </section><!-- /team-sec -->

    <section class="about-content mt-5 pt-5 pb-5">
      <h3 class="about-content-head ms-5">Main work of the General Department of Medical Affairs</h3>
      <div class="about-content-sec container">
        <h4 class="about-content-sec-title mt-5">I. Curative Medicine (Therapeutic Services)</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Conducts medical examinations for new university applicants and students in physical education colleges.</li>
          <li class=" mt-2">Provides medical care through health units across all faculties, including treatment, referrals to specialists at Helwan University Student Hospital, and coordination of surgeries, lab tests, and radiology.</li>
          <li class=" mt-2">Offers first aid services to university staff.</li>
          <li class=" mt-2">Oversees medical support during practical and theoretical exams across the university, serving over 100,000 students.</li>
          <li class=" mt-2">Supervises special exam committees for students requiring medical care.</li>
          <li class=" mt-2">Provides medical supervision to university laboratories and supplies them with essential medical equipment to facilitate diagnosis and treatment.</li>
          <li class=" mt-2">Coordinates treatment for chronic and complex cases (e.g., cancer, kidney failure, transplants, accidents) at external hospitals when services are not available at the university hospital.</li>
          <li class=" mt-2">Sends staff to training courses and conferences to improve medical service quality.</li>
          <li class=" mt-2">Organizes medical outreach caravans to serve nearby communities (e.g., Ezbet El-Walda, Al-Maasra).</li>
        </ul>

        <h4 class="about-content-sec-title mt-5">II. Preventive Medicine</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Conducts health checks for students applying to stay in university dormitories.</li>
          <li class=" mt-2">Runs campaigns to control infectious diseases and educates on prevention and treatment.</li>
          <li class=" mt-2">Participates in exam health committees and monitors environmental health within the university.</li>
        </ul>
        
        <h4 class="about-content-sec-title mt-5">III. Medical Supplies</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Distributes and prepares medications and supplies for on- and off-campus units, emergency services, dorms, lecture halls, dental clinics, and university trips.</li>
          <li class=" mt-2">Monitors inventory in campus pharmacies, checks expiry dates, and resolves supply issues.</li>
        </ul>
                
        <h4 class="about-content-sec-title mt-5">IV. Dental Services</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Assigns dentists to different health units based on demand.</li>
          <li class=" mt-2">Participates in medical exams for new students and supervises dental services during exam periods.</li>
          <li class=" mt-2">Ensures regular maintenance and preventive care in dental clinics.</li>
        </ul>

        <h4 class="about-content-sec-title mt-5">V. Medical Follow-up & Medical Commission Unit</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Approves medical excuses for exams and study-related absences across all university units.</li>
          <li class=" mt-2">Reviews medical cases through the university's medical commission for students living in dormitories.</li>
        </ul>

        <h4 class="about-content-sec-title mt-5">VI.  Special Needs Committee</h4>
        <ul class="about-content-topic mt-4 text-muted">
          <li>Holds annual meetings to assess and approve students with disabilities for admission.</li>
          <li class=" mt-2">Receives applications through the university medical administration in Building 7.</li>
        </ul>
      </div><!-- /about-content-sec -->
    </section><!-- /about-content -->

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