///////////////////////////////////// Logout /////////////////////////////////////////
let isUserLoggedIn = false;

document.addEventListener('DOMContentLoaded', function () {
  const logoutLink = document.getElementById('logoutLink');
  if (logoutLink) {
    logoutLink.addEventListener('click', function (e) {
      e.preventDefault();
      localStorage.clear();
      window.location.href = 'logout.php';
    });
  }

  // Conditionally show/hide profile dropdown or auth buttons based on session state
  fetch('check_session.php')
    .then(res => res.json())
    .then(data => {
      isUserLoggedIn = data.loggedIn;

      const profileDropdown = document.querySelector('.profile-dropdown');
      const authButtons = document.querySelector('.auth-buttons');

      if (data.loggedIn) {
        if (profileDropdown) profileDropdown.style.display = 'block';
        if (authButtons) authButtons.style.display = 'none';
      } else {
        if (profileDropdown) profileDropdown.style.display = 'none';
        if (authButtons) authButtons.style.display = 'flex';
      }

      loadReviews();
    });
});

///////////////////////////////////// Dropdown Menu ////////////////////////////////////////
function toggleDropdown() {
  const dropdown = document.getElementById("dropdownMenu");
  dropdown.classList.toggle("show");
}

window.onclick = function (event) {
  const dropdown = document.getElementById("dropdownMenu");
  const profilePic = document.querySelector('.profile-pic');

  if (dropdown && !dropdown.contains(event.target) && event.target !== profilePic) {
    dropdown.classList.remove("show");
  }
};

///////////////////////////////////// Form Toggle (Sign In / Sign Up) ////////////////////////////////////////
const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signup');

signUpButton.addEventListener('click', function () {
  signInForm.style.display = "none";
  signUpForm.style.display = "block";
});

signInButton.addEventListener('click', function () {
  signInForm.style.display = "block";
  signUpForm.style.display = "none";
});

function updateSlotsInfo() {
    const doctor = doctorSelect.value;
    const date = appointmentDate.value;

    if (doctor && date) {
        fetch('check_slots.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `doctor=${encodeURIComponent(doctor)}&date=${encodeURIComponent(date)}`
        })
        .then(response => response.json())
        .then(data => {
            const remaining = availableSlotsPerDay - data.booked;
            slotsInfo.textContent = `${doctor} has ${remaining} slot(s) available on ${date}.`;
        })
        .catch(error => {
            console.error('Error fetching slot data:', error);
            slotsInfo.textContent = 'Could not fetch slot data.';
        });
    } else {
        slotsInfo.textContent = '';
    }
}


  const togglePassword = document.getElementById('togglePassword');
  const passwordField = document.getElementById('password');
  togglePassword.addEventListener('click', () => {
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);
    togglePassword.classList.toggle('fa-eye-slash');
  });


  
//////////////////////////////////////////////SERVICES////////////////////////////////////////////////////

 function bookService(serviceType) {
    let type = '';
    let date = '';

    if (serviceType === 'radiology') {
        type = document.getElementById('radiologyService').value;
        date = document.getElementById('radiologyDate').value;

        // Check for default selection in dropdown
        if (!type || type === '-- Select --') {
            alert('Please select a valid radiology service.');
            return;
        }

    } else if (serviceType === 'laboratory') {
        type = document.getElementById('labTest').value;
        date = document.getElementById('labDate').value;

        if (!type || type === '-- Select --') {
            alert('Please select a valid laboratory test.');
            return;
        }
    }

    // General validation for missing fields
    if (!type || !date) {
        alert('Please fill all fields.');
        return;
    }

    const selectedDate = new Date(date);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize time for comparison

    if (selectedDate < today) {
        alert('You cannot select a past date.');
        return;
    }

    fetch('submit_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `service=${serviceType}&type=${encodeURIComponent(type)}&date=${encodeURIComponent(date)}`
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
    })
    .catch(() => {
        alert('Something went wrong.');
    });
}

function sendEmergencyLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            const lat = pos.coords.latitude;
            const lon = pos.coords.longitude;

            console.log("Latitude:", lat, "Longitude:", lon); // ✅ test

            fetch('submit_emergency.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `latitude=${lat}&longitude=${lon}`
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
            })
            .catch(error => {
                console.error('Error:', error); // ✅ debug log
                alert('Error sending location.');
            });
        }, error => {
            alert('Geolocation error: ' + error.message); // ❗ If permission denied
        });
    } else {
        alert("Geolocation is not supported by your browser.");
    }
}

// Prevent past date selection in both forms
document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];
    
    const radiologyInput = document.getElementById('radiologyDate');
    if (radiologyInput) {
        radiologyInput.min = today;
    }

    const labInput = document.getElementById('labDate');
    if (labInput) {
        labInput.min = today;
    }
});
