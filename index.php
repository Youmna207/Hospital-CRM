<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helwan University Hospital</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="http://cdn.jsdeliver.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  </head>
  <body>
    <nav class="navbar px-3 fixed-top" style="height: 100px;">
      <div class="container">
        <a href="index.php" class="logo">
          <img src="images/ChatGPT_Image_Apr_8__2025__06_38_15_PM-removebg-preview.png" alt="" class="logo-img" height="140px">
        </a>   
        <ul class="nav-ul text-capitalize ms-3">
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
        
        <div class="nav-btns-container">
          <a href="login.php" class=""><button class="login-btn text-capitalize" style="height: 40px;" onclick="redirectTo('login.php')"><i class="fa-regular fa-user me-2"></i>login</button></a>
          <a href="signup.php" class=""><button class="signup-btn text-capitalize ms-2" style="height: 40px;" onclick="redirectTo('signup.php')"><i class="fa-regular fa-user me-2"></i>sign up</button></a>
        </div>
      </div>
    </nav>


    <main class="home-main-sec">
      <div class="home-container d-flex">
        <div class="home-quote ps-4">
          <h1 class="fw-bold ">Your Health is<br> our Priority</h1>
          <p class="fs-5 mt-4 ps-2 text-muted">We wish you a good health</p>
          <p class="fs-5 mt-4 ps-2 text-muted pe-3">At Helwan University Hospital, we are always here to listen, support, and care. Whether you have a question, need assistance, or want to book an appointment — your health and comfort are our priority. </p>
        </div>
        <div class="home-bckground"></div>
      </div>
    </main>
    <hr class="main-line">
    

    <section class="news-sec py-3">
      <h2 class="news-h2 text-capitalize fw-bold fs-1 text-center pb-4">latest news</h2>
      <div class="news-container container mt-5 d-flex">
        <div class="new">
          <div class="new-pic new-pic-1"></div>
          <div class="new-discreption p-3">
            <h5 class="new-title p-3 fw-bold">New X-Ray Machine Arrived at the Hospital</h5>
            <p class="new-content ps-3">The hospital now has a new X-ray machine to help doctors check patients more quickly and clearly.</p>
          </div><!-- /new-discreption -->
        </div><!-- /new -->

        <div class="new">
          <div class="new-pic new-pic-2"></div>
          <div class="new-discreption p-3">
            <h5 class="new-title p-3 fw-bold">Free Eye Check-up for Students This Week</h5>
            <p class="new-content ps-3">Students can get free eye exams at the hospital from Sunday to Thursday this week.</p>
          </div><!-- /new-discreption -->
        </div><!-- /new -->

        <div class="new">
          <div class="new-pic new-pic-3"></div>
          <div class="new-discreption p-3">
            <h5 class="new-title p-3 fw-bold">Hospital Staff Attend First Aid Training</h5>
            <p class="new-content ps-3">Nurses and staff joined a training session to improve their first aid skills and learn how to handle emergencies.</p>
          </div><!-- /new-discreption -->
        </div><!-- /new -->
      </div><!-- /news-container -->


    <section class="reviews-sec">
      <div class="container-fluid rev-container mt-4 px-5 py-3">
        <h2 class="text-capitalize fw-bold">reviews</h2><hr>
        <div class="container rev-sections-container d-flex mt-4">
          <div class="review text-center left-sec">
            <h2 class="fw-bold">4.0</h2>
            <div class="stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star"></i>
            </div><!-- /stars -->
            <p class="stars-p fw-bold">80k ratings</p>
          </div><!-- /review -->

          <div class="vertical-line"></div>
          <div class="col-md-10">
            <div class="d-flex align-items-center mb-2">
              <div class="flex-grow-1 rating-bar">
                <div class="rating-fill" style="width: 30%;"></div>
              </div>
              <div class="d-flex">
                <div class="ms-4 fw-bold">5.0</div>
                <div class="ms-3 text-muted">6K reviews</div>
              </div>
            </div>
            <div class="d-flex align-items-center mb-2">
              <div class="flex-grow-1 rating-bar">
                <div class="rating-fill" style="width: 60%;"></div>
              </div>
              <div class="d-flex">
                <div class="ms-4 fw-bold">4.0</div>
                  <div class="ms-3 text-muted">60K reviews</div>
              </div>
            </div>
            <div class="d-flex align-items-center mb-2">
              <div class="flex-grow-1 rating-bar">
                <div class="rating-fill" style="width: 20%;"></div>
              </div>
              <div class="d-flex">
                <div class="ms-4 fw-bold">3.0</div>
                <div class="ms-3 text-muted">4K reviews</div>
              </div>
            </div>
            <div class="d-flex align-items-center mb-2">
              <div class="flex-grow-1 rating-bar">
                <div class="rating-fill" style="width: 11%;"></div>
              </div>
              <div class="d-flex">
                <div class="ms-4 fw-bold">2.0</div>
                <div class="ms-3 text-muted">800 reviews</div>
              </div>
            </div>
            <div class="d-flex align-items-center mb-2">
              <div class="flex-grow-1 rating-bar">
                <div class="rating-fill" style="width: 40%;"></div>
              </div>
              <div class="d-flex">
                <div class="ms-4 fw-bold w-2">1.0</div>
                <div class="ms-3 text-muted">9K reviews</div>
              </div>
            </div>
          </div>
        </div><!-- /rev-sections-container -->
      </div><!-- /rev-container -->


      <div class="container user-rev">
        <div id="reviewList">
          <!-- Reviews will be dynamically added here -->
        </div><!-- /reviewList -->
      </div><!-- /user-rev -->

      <div class="reviews container mt-4 pb-4">
        <div class="reviewer">
          <img src="images/6606-male-user-512.png" alt="" class="reviewer-img">
          <span class="user-name text-capitalize ms-2 fs-5 fw-bold">mohammed badr</span>
          <span class="review-time ms-4 text-muted">4 days ago</span>
          <p class="reviewer-content mt-2">Easy booking, great service!</p>
        </div> <!-- /reviewer -->
        <hr>
        <div class="reviewer mt-4">
          <img src="images/8b97e421-39d2-4295-854f-d194e06a99fc.jpg" alt="" class="reviewer-img">
          <span class="user-name text-capitalize ms-2 fs-5 fw-bold">celia badr</span>
          <span class="review-time ms-4 text-muted">2 days ago</span>
          <p class="reviewer-content mt-2">Provides excellent medical care with professional staff and modern facilities. The doctors are attentive and explain everything clearly, and the hospital maintains a clean and organized environment. Overall, it's a reliable choice for quality healthcare.</p>
        </div> <!-- /reviewer -->
        <hr>
        <div class="reviewer mt-4">
          <img src="images/6606-male-user-512.png" alt="" class="reviewer-img">
          <span class="user-name text-capitalize ms-2 fs-5 fw-bold">mohammed mahmoud</span>
          <span class="review-time ms-4 text-muted">2 days ago</span>
          <p class="reviewer-content mt-2">I had a great experience at Helwan University Hospital. The staff were kind and professional, and the service was fast and efficient. The hospital is well-equipped and clean, which made me feel safe and comfortable throughout my visit.</p>
        </div> <!-- /reviewer -->
      </div><!-- /reviews -->
    </section><!-- /reviews-sec -->


    <section class="awareness-info-sec mt-5 py-5">
      <div class="accordion accordion-flush awareness-info ms-5" id="accordionFlushExample">
        <h2 class="awareness-title text-capitalize mb-4">awareness information</h2>
        <div class="accordion-item mb-1">
          <h2 class="accordion-header" id="flush-headingOne">
            <button class="accordion-button collapsed mb-1 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
              ▶ COVID-19
            </button>
          </h2>
          <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body d-flex">
              <div class="awareness-content-container">
                <h2 class="awareness-h2">Safety Precautions:</h2>
                <ul class="awareness-content">
                  <li>Stay updated with COVID-19 vaccinations and booster shots.</li>
                  <li>Wear masks in crowded or poorly ventilated areas.</li>
                  <li>Maintain a safe distance from others, especially in public places.</li>
                  <li>Frequently wash or sanitize your hands.</li>
                  <li>Follow travel advisories and local health guidelines.</li>
                </ul>
              </div>
              <div class="awareness-video-container">
                <iframe class="awareness-video" width="520" height="350" src="https://www.youtube.com/embed/E6It1IaiY8E" title="Coronavirus disease (COVID-19) awareness" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
            </div>
          </div><!-- /flush-collapseOne -->
        </div><!-- /accordion-item -->
        <div class="accordion-item mb-1">
          <h2 class="accordion-header" id="flush-headingTwo">
            <button class="accordion-button collapsed mb-1 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
              ▶ Influenza (Flu)
            </button>
          </h2>
          <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body d-flex">
              <div class="awareness-content-container">
                <h2 class="awareness-h2">Safety Precautions:</h2>
                <ul class="awareness-content">
                  <li>Get a flu vaccine every year.</li>
                  <li>Wash your hands regularly with soap and water.</li>
                  <li>Avoid close contact with sick individuals.</li>
                  <li>Cover your mouth and nose when coughing or sneezing.</li>
                  <li>Stay home if you are feeling unwell to prevent spreading the virus.</li>
                </ul>
              </div>
              <div class="awareness-video-container">
                <iframe class="awareness-video" width="520" height="350" src="https://www.youtube.com/embed/y-yjXAnd1C4" title="The importance of vaccinations for influenza" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
            </div>
          </div><!-- /flush-collapseOne -->
        </div><!-- /accordion-item -->
        <div class="accordion-item mb-1">
          <h2 class="accordion-header" id="flush-headingThree">
            <button class="accordion-button collapsed mb-1 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
              ▶ Diabetes
            </button>
          </h2>
          <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body d-flex">
              <div class="awareness-content-container">
                <h2 class="awareness-h2">Safety Precautions:</h2>
                <ul class="awareness-content">
                  <li>Maintain a balanced and healthy diet low in sugar and processed foods.</li>
                  <li>Exercise regularly to help control blood sugar levels.</li>
                  <li>Monitor blood glucose as recommended by your doctor.</li>
                  <li>Manage stress, as it can impact blood sugar levels.</li>
                  <li>Attend regular health checkups and follow prescribed treatments.</li>
                </ul>
              </div>
              <div class="awareness-video-container">
                <iframe class="awareness-video" width="520" height="350" src="https://www.youtube.com/embed/wZAjVQWbMlE" title="What Is Diabetes? | 2 Minute Guide | Diabetes UK" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
            </div>
          </div><!-- /flush-collapseOne -->
        </div><!-- /accordion-item -->

        <div class="accordion-item ">
          <h2 class="accordion-header" id="flush-headingFour">
            <button class="accordion-button collapsed mb-1 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseThree">
              ▶ Hypertension (High Blood Pressure)
            </button>
          </h2>
          <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body d-flex">
              <div class="awareness-content-container">
                <h2 class="awareness-h2">Safety Precautions:</h2>
                <ul class="awareness-content">
                  <li>Reduce salt intake and avoid high-fat foods.</li>
                  <li>Engage in regular physical activity, like walking or cycling.</li>
                  <li>Maintain a healthy weight.</li>
                  <li>Avoid smoking and limit alcohol consumption.</li>
                  <li>Regularly monitor your blood pressure at home or at clinics.</li>
                </ul>
              </div>
              <div class="awareness-video-container">
                <iframe class="awareness-video" width="520" height="350" src="https://www.youtube.com/embed/sOwBDmu1Y0c" title="Blood Pressure Animation | Heart disease risk factors" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
            </div>
          </div><!-- /flush-collapseOne -->
        </div><!-- /accordion-item -->
      </div><!-- /accordion -->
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
              <li>book appointments</li>
              <li>patient portal</li>
              <li>book radiology</li>
              <li>book laboratory test</li>
              <li>pharmacy prescription upload</li>
              <li>emergency request</li>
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