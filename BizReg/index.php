<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BizReg | Login & Register</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: gray;
      background-size: cover;
      background-position: center;
    }

    .wrapper {
      width: 420px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      color: #fff;
      border-radius: 12px;
      padding: 30px 40px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .wrapper h1 {
      font-size: 36px;
      text-align: center;
      margin-bottom: 20px;
    }

    .input-box {
      position: relative;
      width: 100%;
      height: 50px;
      margin: 20px 0;
    }

    .input-box input,
    .input-box select {
      width: 100%;
      height: 100%;
      background: transparent;
      border: 2px solid rgba(255,255,255,.2);
      border-radius: 40px;
      font-size: 16px;
      color: #fff;
      padding: 10px 45px 10px 20px;
      outline: none;
    }

    .input-box input::placeholder {
      color: #fff;
    }

    .input-box select option {
      background: #333;
      color: #fff;
    }

    .input-box i {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 20px;
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      font-size: 14.5px;
      margin: -10px 0 20px;
    }

    .remember-forgot label input {
      accent-color: #fff;
      margin-right: 3px;
    }

    .remember-forgot a {
      color: #fff;
      text-decoration: none;
    }

    .remember-forgot a:hover {
      text-decoration: underline;
    }

    .btn {
      width: 100%;
      height: 45px;
      background: #fff;
      border: none;
      outline: none;
      border-radius: 40px;
      cursor: pointer;
      font-size: 16px;
      color: #333;
      font-weight: 600;
      margin-top: 10px;
    }

    .register-link {
      font-size: 14.5px;
      text-align: center;
      margin: 20px 0 15px;
    }

    .register-link p a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      cursor: pointer;
    }

    .register-link p a:hover {
      text-decoration: underline;
    }

    /* Hide register by default */
    .form-box {
      display: none;
    }

    .form-box.active {
      display: block;
    }
  </style>
</head>
<body>

  <div class="wrapper">
    <!-- Login Form -->
    <form id="loginForm" class="form-box active" action="LoginRegister.php" method="post">
      
      <h1>Login</h1>
      <div class="input-box">
        <input type="email" name="loginEmail" placeholder="Email" required>
        <i class='bx bxs-envelope'></i>
      </div>
      <div class="input-box">
        <input type="password" name="loginPass" placeholder="Password" required>
        <i class='bx bxs-lock'></i>
      </div>
      <div class="remember-forgot">
        <label><input type="checkbox" name="remember"> Remember Me</label>
        <a href="#">Forgot password?</a>
      </div>
      <button type="submit" class="btn" name="login">Login</button>
      <div class="register-link">
        <p>Don't have an account? <a href="#" id="showRegister">Register</a></p>
      </div>
    </form> 

    <!-- Register Form --> 
    <form id="registerForm" class="form-box" action="LoginRegister.php" method="post">
      <h1>Register</h1>
      <div class="input-box">
        <input type="text" name="regUser" placeholder="Username" required>
        <i class='bx bxs-user'></i>
      </div>
      <div class="input-box">
        <input type="email" name="regEmail" placeholder="Email" required>
        <i class='bx bxs-envelope'></i>
      </div>
      <div class="input-box">
        <input type="password" name="regPass" placeholder="Password" required>
        <i class='bx bxs-lock'></i>
      </div>
      <div class="input-box">
        <select name="regRole" required>
          <option value="">-- Select Role --</option>
          <option value="User">User</option>
          <option value="Admin">Admin</option>
        </select>
        <i class='bx bxs-user-detail'></i>
      </div>
      <button type="submit" class="btn" name="register">Sign Up</button>
      <div class="register-link">
        <p>Already have an account? <a href="#" id="showLogin">Login</a></p>    
      </div>
    </form>
  </div>

  <script>
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const showRegister = document.getElementById("showRegister");
    const showLogin = document.getElementById("showLogin");

    // Switch between login/register forms
    showRegister.addEventListener("click", (e) => {
      e.preventDefault();
      loginForm.classList.remove("active");
      registerForm.classList.add("active");
    });

    showLogin.addEventListener("click", (e) => {
      e.preventDefault();
      registerForm.classList.remove("active");
      loginForm.classList.add("active");
    });
  </script>

</body>
</html>
