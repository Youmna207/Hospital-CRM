<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinics</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/clinics.css">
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

    <main>
        <div class="clinics-home position-relative">
            <div class="clinics-quote px-5 pt-4 text-center position-absolute">
                <h2 class="quote-title fs-1 pb-3">A wide variety to choose from</h2>
                <p class="quote-content">In Helwan, we provide a wide range of specialized clinics, each staffed with highly skilled doctors. Our services ensure top-quality care across various medical fields, making it easy for patients to find the right expertise.</p>
            </div>
        </div>
    </main>

    <h2 class="clinics-head text-center fs-1 mt-5">Centers of Excellence</h2>
    <div class="title-underline"></div>
    <div class="d-flex">
        <button class="arrow-btn arrow-left" onclick="prevSlide()"><i class="fa-solid fa-chevron-left fs-2"></i></button>
        <div class="carousel-wrapper">
            <div class="carousel-container clinics-container" id="carousel">
                <!--Cards -->
                <div class="clinic-card">
                   <img class="clinic-img" src="images/Lady looking at refractometer eye testing machine in ophthalmology_ focus on the eye on the screen.jpg" draggable="false" alt="">
                   <div class="clinic-content">
                       <h3 class="clinic-name fs-2 my-4">Ophthalmology</h3>
                       <p>An Ophthalmology clinic specializes in diagnosing and treating eye diseases, vision problems, and surgical eye care.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                       <a href="Ophthalmology.php"><button class="text-capitalize">book now</button></a>
                     </div><!-- /clinic-btn -->
                </div><!-- /clinic-card -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Joint Replacement and Orthopedic Surgery.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Orthopedics</h3>
                        <p>An Orthopedic clinic specializes in diagnosing and treating bone, joint, and muscle disorders. It offers treatments for fractures, arthritis, and sports injuries.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                       <a href="Orthopedics.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                   <img class="clinic-img" src="images/How You Can Own Pulmonologist Mailing Lists With Lower Cost_.jpg" draggable="false" alt="">
                   <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Pulmonology</h3>
                        <p>The Pulmonology clinic diagnoses and treats lung diseases and breathing disorders, ensuring optimal respiratory health.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Pulmonology.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Bowel disease breakthrough as researchers make ‘holy grail’ discovery — The Guardian.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Gastroenterology</h3>
                        <p>A gastroenterology clinic diagnoses and treats digestive disorders, offering procedures and care to improve digestive health.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Gastroenterology.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Mental Health Care Tips For Coping With Anxiety And Stress _ BetterHelp.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Psychiatry</h3>
                        <p>A psychiatry clinic diagnoses and treats mental health disorders, offering therapy and medication for well-being.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Psychiatry.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
             
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Doctors can form start-ups, new ICMR policy unveiled - The Tribune.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Internist</h3>
                        <p>An internist clinic specializes in diagnosing and treating adult diseases, providing comprehensive care for chronic and acute conditions.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Internist.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Dr_ Abhay Anand, ENT (Ear Nose Throat) in Pahar Ganj _ book online appointment, view fees.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Otolaryngology </h3>
                        <p>An Otolaryngology (ENT) clinic treats ear, nose, throat, and related conditions with medical and surgical care.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Otolaryngology.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Breakthrough analysis highlights Imperial’s power in cardiovascular science _ Imperial Inform___.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                        <h3 class="clinic-name fs-2 my-4">Cardiology</h3>
                        <p>A cardiology clinic specializes in heart health, diagnosing and treating cardiovascular diseases with expert care and advanced testing.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Cardiology.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
    
                <div class="clinic-card">
                    <img class="clinic-img" src="images/Le stress chronique endommage notre cerveau.jpg" draggable="false" alt="">
                    <div class="clinic-content">
                       <h3 class="clinic-name fs-2 my-4">Neurology</h3>
                       <p>A Neurology clinic diagnoses and treats disorders of the brain, nerves, and spinal cord. It manages conditions like strokes, epilepsy, and migraines.</p>
                    </div><!-- /clinic-content -->
                    <div class="clinic-btn">
                        <a href="Neurology.php"><button class="text-capitalize">book now</button></a>
                    </div><!-- /clinic-btn -->
                </div><!-- /clinic-card"> -->
            </div><!-- /clinics-container -->
        </div>
        <button class="arrow-btn arrow-right" onclick="nextSlide()"><i class="fa-solid fa-chevron-right fs-2"></i></button>
    </div>
      
    <section class="information-sec mt-5 py-5">
        <h2 class="text-center mb-5">Information <span class="fw-bold info-title-special">about your health</span></h2>
        <div class="advice-container container">
            <img src="images/woman-s-hand-pours-medicine-pills-out-bottle.jpg" alt="Medicine" class="advice-img advice-img-1">
            <div class="advice">
                <p class="advice-title fs-2 fw-bold pt-4">Misuse of medicines</p>
                <span class="pt-5">
                    Misuse of medicines refers to the use of prescription or over-the-counter drugs in a way that is not intended or recommended by healthcare professionals. This includes taking a higher dose than prescribed, using someone else's medication, or consuming medicine for non-medical reasons, such as to feel euphoric or alter one’s mood. Such practices can lead to serious health risks, including addiction, harmful side effects, and even life-threatening complications. Proper education and awareness are essential to prevent misuse and promote the safe and responsible use of all medications.
                </span>
            </div>
        </div>
        <div class="advice-container container">
            <img src="images/alarm-clock-black-backdrop.jpg" alt="Medicine" class="advice-img advice-img-2">
            <div class="advice">
                <p class="advice-title fs-2 fw-bold pt-4">Get Enough Sleep</p>
                <span class="pt-5">
                    Sleep is a vital process that allows the body and mind to recharge and heal. Chronic sleep deprivation can impair memory, weaken the immune system, and increase the risk of serious health issues such as hypertension, obesity, and depression. Most adults need between 7 to 9 hours of quality sleep each night. To improve sleep hygiene, maintain a consistent sleep schedule, limit screen time before bed, and create a comfortable, dark, and quiet sleep environment. Avoid heavy meals, caffeine, or alcohol late in the evening, as they can interfere with restful sleep. Prioritizing sleep is one of the most effective ways to support your health and well-being.
                </span>
            </div>
        </div>
        <div class="advice-container container">
            <img src="images/jump-rope-dumbbell-rubber-ball.jpg" alt="Medicine" class="advice-img advice-img-1">
            <div class="advice">
                <p class="advice-title fs-2 fw-bold pt-4">Get Regular Exercise</p>
                <span class="pt-5">
                    Regular physical activity plays a major role in preventing chronic diseases, improving mental health, and maintaining a healthy weight. Exercise boosts cardiovascular health, strengthens muscles and bones, and enhances your immune system. It also stimulates the production of endorphins, the body's natural mood enhancers, which help reduce symptoms of stress, anxiety, and depression. Adults should aim for at least 150 minutes of moderate-intensity aerobic activity each week, along with strength training exercises twice a week. Whether it’s a brisk walk, cycling, dancing, or a gym session, staying active should be a consistent part of your lifestyle.
                </span>
            </div>
        </div>
        <div class="advice-container container">
            <img src="images/water-splashing-from-glass.jpg" alt="Medicine" class="advice-img advice-img-2">
            <div class="advice">
                <p class="advice-title fs-2 fw-bold mb-4 pt-4">Stay Hydrated</p>
                <span class="pt-5"> Water is essential for every cell and function in the human body. Staying hydrated helps regulate your body temperature, lubricate joints, and transport nutrients throughout your system. Dehydration can lead to fatigue, headaches, poor concentration, and even kidney issues over time. To maintain proper hydration, adults should aim for about 2 to 3 liters of fluids daily, depending on their activity level, environment, and health condition. While water is the best choice, you can also hydrate with herbal teas, fruits like watermelon, and vegetables such as cucumber. Avoid sugary drinks and excessive caffeine, which can contribute to dehydration.</span>
            </div>
        </div>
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



    <script>
        const carousel = document.getElementById("carousel");
        const cardWidth = carousel.querySelector(".clinic-card").offsetWidth + 20; // 20 = gap
        const cardsToScroll = 3;
        let currentIndex = 0;
      
        function nextSlide() {
          const maxIndex = carousel.children.length - cardsToScroll;
          if (currentIndex < maxIndex) {
            currentIndex += cardsToScroll;
            updateCarousel();
          }
        }
      
        function prevSlide() {
          if (currentIndex > 0) {
            currentIndex -= cardsToScroll;
            updateCarousel();
          }
        }
      
        function updateCarousel() {
          carousel.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
        }
    </script>
    <script src="javascript/bootstrap.min.js"></script>
    <script src="javascript/script.js"></script>
</body>
</html>