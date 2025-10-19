<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="signup-container d-flex">
    <form class="signup-form pt-5" id="signup" method="post" action="register.php">
      <h3 class="signup-word text-capitalize text-center mb-4 fw-bold pt-4">sign up</h3>
      <div class="signup-inputs">
        <div class="col-sm-10 form-group mb-4">
          <div class="input-container pt-4">
            <i class="fa-solid fa-user input-icon mt-2 me-2"></i>
            <input type="text" class="form-control signup-input" id="fullname" name="fullname" placeholder="Full Name">
          </div><!-- /input-container -->
        </div><!-- /form-group -->

        <div class="col-sm-10 form-group mb-4">
          <div class="input-container">
            <i class="fa-solid fa-envelope input-icon mt-2 me-2"></i>
            <input type="email" class="form-control signup-input" id="email" name="email" placeholder="Email">
          </div><!-- /input-container -->
        </div><!-- /form-group -->

        <div class="col-sm-10 form-group mb-4">
          <div class="input-container">
            <i class="fa-solid fa-phone input-icon mt-2 me-2"></i>
            <input type="text" class="form-control signup-input" id="phone" name="phone" placeholder="Phone Number">
          </div><!-- /input-container -->
        </div><!-- /form-group -->

        <div class="col-sm-10 form-group mb-5">
          <div class="input-container position-relative">
            <i class="fa-solid fa-lock input-icon mt-2 me-2"></i>
            <input type="password" class="form-control signup-input" id="password" name="password" placeholder="Password">
          </div><!-- /input-container -->
        </div><!-- /form-group -->
      </div><!-- /signup-inputs -->
  
      <div class="form-group row mt-5">
        <div class="col-sm-10">
          <input type="submit" class="btn signup-btn" id="signUpButton" name="signUp" value="Sign Up">
          <div class="question-container mt-4 ms-5 ps-2">
            <span class="">Have An Account Already?</span>
            <a href="login.php" class="text-capitalize">log in</a>
          </div><!-- /question-container -->
        </div>
      </div><!-- /form-group -->
    </form>
    <div class="signup-right-sec pt-5">
      <h2 class="signup-h2 text-capitalize pt-5 mt-5 ms-5">welcome to helwan university hospital</h2>
      <p class="signup-quote mt-5">The place where compassion, innovation, and excellence come together. We are committed to delivering high-quality healthcare services while supporting education, research, and the well-being of our community. Your journey to better health starts here.</p>
    </div><!-- /signup-right-sec -->
  </div><!-- /signup-container -->






  <script src="javascript/bootstrap.min.js"></script>
  <script src="javascript/script.js"></script>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
      // Toggle the input type
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);

      // Toggle the icon (optional, to change eye style)

      this.classList.toggle('fa-eye-slash');
    });
  </script>


</body>
</html>