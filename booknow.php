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
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Booking Page</title>
        <link rel="stylesheet" href="css/all.css" />
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link rel="stylesheet" href="css/style.css" />
        <link rel="stylesheet" href="css/booknow.css" />
        <link rel="stylesheet" href="http://cdn.jsdeliver.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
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
                                </div><!-- /dropdown-content -->
                                <div class="dropdown-content">
                                    <a href="Internist.php" class="text-dark">Internist</a>
                                    <a href="Otolaryngology.php" class="text-dark">Otolaryngology</a>
                                    <a href="Cardiology.php" class="text-dark">Cardiology</a>
                                    <a href="Neurology.php" class="text-dark">Neurology</a>
                                </div><!-- /dropdown-content -->
                            </div><!-- /dropdown-container -->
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
                        </div>
                    </div>
                <!-- <button class="logout-btn ms-4" onclick="logout()"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</button>-->
                </ul>
            </div>
        </nav>

        <section class="booking-sec container">
        <div class="booking-container d-flex">
            <div class="booking-card pb-5">
                <h3 class="booking-title fs-2 mt-2 mb-4">Your Health, One Click Away</h3>
                <form method="POST" class="booking-form">
                    <div class="clinic-container pt-4 ps-5">
                        <label for="clinicSelect" class="booking-label fw-bold me-3">Select Clinic:</label>
                        <select id="clinicSelect" class="booking-select clinic-select text-center text-muted">
                            <option value="" hidden>-- Choose a Clinic --</option>
                            <option value="ophthalmology">Ophthalmology</option>
                            <option value="orthopedics">Orthopedics</option>
                            <option value="pulmonology">Pulmonology</option>
                            <option value="psychiatry">Psychiatry</option>
                            <option value="internist">Internist</option>
                            <option value="otolaryngology">Otolaryngology</option>
                            <option value="cardiology">Cardiology</option>
                            <option value="neurology">Neurology</option>
                        </select>
                    </div>
                    <div class="doctor-container pt-4 ps-5">
                        <label for="doctorSelect" class="booking-label fw-bold me-3">Select Doctor:</label>
                        <select id="doctorSelect" class="booking-select text-center text-muted">
                            <option value="">-- Choose a Doctor --</option>
                        </select>
                    </div>
                    <div class="date-container pt-4 ps-5">
                        <label for="appointmentDate" class="booking-label fw-bold me-3">Select Date:</label>
                        <input type="date" id="appointmentDate" class="booking-select date-select text-center text-muted"/>
                    </div>
                    <p id="slotsInfo"></p>
                    <div class="booking-btn-container ps-5">
                        <button id="bookBtn" type="button" class="booking-btn mb-4 me-4">Book Now</button>
                    </div>
                </form>
                <div class="view-bookings-btn-container ps-5">
                    <a href="mybookings.php"><button class="view-bookings-btn">View My Bookings</button></a>
                </div>
            </div>    
            <div class="booking-img-container"></div><!-- /booking-img-container -->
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

        

        <script>
        const clinicDoctors = {
            ophthalmology: ['Dr. Ahmed Nabil', 'Dr. Salma Tarek'],
            orthopedics: ['Dr. Ahmed Tarek', 'Dr. Muhammed Abuelyazid'],
            pulmonology: ['Dr. Ahmed Samir', 'Dr. Ahmed Nagieb'],
            psychiatry: ['Dr. Mohammed Sayed', 'Dr. Hany Haroun'],
            internist: ['Dr. Norhan Alazizy', 'Dr. Hossam Ghazi'],
            otolaryngology: ['Dr. Nader Al-Jarhi', 'Dr. Mohamed Alaa-eldin'],
            cardiology: ['Dr. Omar Youssef', 'Dr. Hanan Adel'],
            neurology: ['Dr. Laila Sami', 'Dr. Hossam Fathy', 'Dr. Rasha Farghali']
        };

        const doctorAvailability = {
            'Dr. Ahmed Nabil': [1, 4],
            'Dr. Salma Tarek': [2, 5],
            'Dr. Ahmed Tarek': [0, 2],
            'Dr. Muhammed Abuelyazid': [1, 3],
            'Dr. Ahmed Samir': [6, 2],
            'Dr. Ahmed Nagieb': [1, 3],
            'Dr. Mohammed Sayed': [5, 6],
            'Dr. Hany Haroun': [2],
            'Dr. Norhan Alazizy': [6, 2, 4],
            'Dr. Hossam Ghazi': [2,3],
            'Dr. Nader Al-Jarhi': [1, 4],
            'Dr. Mohamed Alaa-eldin': [0, 2],
            'Dr. Omar Youssef': [1, 3],
            'Dr. Hanan Adel': [0, 4],
            'Dr. Laila Sami': [2, 6],
            'Dr. Hossam Fathy': [3, 5],
            'Dr. Rasha Farghali': [4]
        };

        const availableSlotsPerDay = 10;
        const clinicSelect = document.getElementById('clinicSelect');
        const doctorSelect = document.getElementById('doctorSelect');
        const appointmentDate = document.getElementById('appointmentDate');
        const slotsInfo = document.getElementById('slotsInfo');
        const bookBtn = document.getElementById('bookBtn');

        appointmentDate.min = new Date().toISOString().split('T')[0];

        clinicSelect.addEventListener('change', () => {
            const selectedClinic = clinicSelect.value;
            const doctors = clinicDoctors[selectedClinic] || [];
            doctorSelect.innerHTML = '<option value="">-- Choose a Doctor --</option>';
            doctors.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor;
                option.textContent = doctor;
                doctorSelect.appendChild(option);
            });
            appointmentDate.value = '';
            slotsInfo.textContent = '';
        });

        doctorSelect.addEventListener('change', () => {
            appointmentDate.value = '';
            slotsInfo.textContent = '';
        });

        appointmentDate.addEventListener('change', () => {
            const doctor = doctorSelect.value;
            const date = appointmentDate.value;
            const selectedDay = new Date(date).getDay();
            const allowedDays = doctorAvailability[doctor] || [];

            if (!allowedDays.includes(selectedDay)) {
                alert(`${doctor} is only available on ${getDayNames(allowedDays).join(' and ')}.`);
                appointmentDate.value = '';
                slotsInfo.textContent = '';
                return;
            }

            updateSlotsInfo();
        });

        function getDayNames(days) {
            const dayMap = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days.map(d => dayMap[d]);
        }

        function updateSlotsInfo() {
            const doctor = doctorSelect.value;
            const date = appointmentDate.value;

            if (!doctor || !date) {
                slotsInfo.textContent = '';
                return;
            }

            fetch(`get_slots.php?doctor=${encodeURIComponent(doctor)}&date=${encodeURIComponent(date)}`)
                .then(response => response.json())
                .then(data => {
                    const remaining = availableSlotsPerDay - data.booked;
                    slotsInfo.textContent = `${doctor} has ${remaining} slot(s) available on ${date}.`;

                    if (remaining <= 0) {
                        alert('No slots available for this doctor on the selected date.');
                    }
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                });
        }

        bookBtn.addEventListener('click', () => {
            const clinic = clinicSelect.value;
            const doctor = doctorSelect.value;
            const date = appointmentDate.value;

            if (!clinic || !doctor || !date) {
                alert('Please select clinic, doctor, and date.');
                return;
            }

            fetch('make_booking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `clinic=${encodeURIComponent(clinic)}&doctor=${encodeURIComponent(doctor)}&date=${encodeURIComponent(date)}`
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    updateSlotsInfo();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while booking.');
            });
        });
    </script>
    <script src="javascript/bootstrap.min.js"></script>
    <script src="javascript/script.js"></script>
</body>
</html>