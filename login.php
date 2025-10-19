<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container d-flex">
      <form class="login-form pt-5" id="signIn" method="post" action="register.php">
        <h3 class="login-word text-capitalize text-center mb-4 fw-bold">login</h3>
        <div class="login-inputs">
            <div class="col-sm-10 form-group mb-4">
              <div class="input-container pt-4">
                <i class="fa-solid fa-envelope input-icon mt-2 me-2"></i>
                <input type="email" class="form-control signup-input" id="email" name="email" placeholder="Email">
              </div><!-- /input-container -->
            </div><!-- /form-group -->
          <div class="col-sm-10 form-group mb-5">
            <div class="input-container" id="togglePassword">
              <i class="fa-solid fa-lock input-icon mt-2 me-2"></i>
              <input type="password" class="form-control login-input" id="password" name="password" placeholder="Password">
            </div><!-- /input-container -->
          </div><!-- /form-group -->
        </div><!-- /login-inputs -->


        <div class="form-group row mt-5">
          <div class="col-sm-10">
            <input type="submit" class="btn login-btn" id="signInButton" name="signIn" value="Login">
            <div class="question-container mt-4 ms-5 ps-2">
              <span class="">Don't Have An Account Yet?</span>
              <a href="signup.php" class="text-capitalize">sign up</a>
            </div><!-- /question-container -->
          </div>
        </div><!-- /form-group -->
      </form>
      <div class="login-right-sec pt-5">
        <h2 class="login-h2 text-capitalize pt-5 ms-5 mt-4">welcome to helwan university hospital</h2>
        <p class="login-quote mt-5">The place where compassion, innovation, and excellence come together. We are committed to delivering high-quality healthcare services while supporting education, research, and the well-being of our community. Your journey to better health starts here.</p>
      </div><!-- /login-right-sec -->
    </div><!-- /login-container -->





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