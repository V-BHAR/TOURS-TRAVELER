<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = sanitize($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';
	if ($email === '' || $password === '') {
		$error = 'Email and password are required.';
	} else {
		if (authenticateUser($email, $password)) {
			$next = $_SESSION['redirect_after_login'] ?? 'user_home.php';
			unset($_SESSION['redirect_after_login']);
			redirect($next);
		} else {
			$error = 'Invalid credentials.';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
  <link rel="stylesheet" href="login.css">
  <style>
    .admin-login a:hover {
      background: rgba(255,255,255,0.3) !important;
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(255,255,255,0.2);
    }
  </style>

</head>
<body>

  <div class="login-box">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 style="font-style: italic; font-weight: 900; margin: 0;">Welcome</h2>
    </div>
    
    <div id="errorMsg" style="<?php echo $error ? 'display: block;' : 'display: none;'; ?>"><?php echo $error; ?></div>

    <form id="loginForm" method="post">
      <div class="input-box">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <div class="input-box">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <div class="show-password">
          <input type="checkbox" id="showPass" />
          <label for="showPass">Show Password</label>
        </div>
      </div>

      <div class="input-box">
        <input type="submit" value="LOGIN">
      </div>

      <div class="links">
        <a href="#">Forgot Password?</a>
        <a href="register.php">Sign up</a>
      </div>

      <p class="or">OR LOGIN WITH</p>
      <div class="social-login">
        <a href="#"><img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Login"/></a>
        <a href="#"><img src="https://img.icons8.com/color/48/000000/facebook-new.png" alt="Facebook Login"/></a>
      </div>

      <div class="admin-login">
        <hr style="margin: 20px 0; border: 1px solid rgba(255,255,255,0.3);">
        <p style="text-align: center; margin: 15px 0; font-size: 0.9em; color: rgba(255,255,255,0.8);">Admin Access</p>
        <a href="dashboard_admin/admin_login.php" style="display: block; text-align: center; background: rgba(255,255,255,0.2); color: white; padding: 12px; border-radius: 25px; text-decoration: none; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.3);">
          <i class="fas fa-user-shield"></i> Admin Login
        </a>
      </div>
    </form>
  </div>

  <script src="main.js"></script>
  <script src="login.js"></script>
</body>
</html>


