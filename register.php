<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = sanitize($_POST['name'] ?? '');
	$email = sanitize($_POST['email'] ?? '');
	$phone = sanitize($_POST['phone'] ?? '');
	$password = $_POST['password'] ?? '';
	$photoFile = $_FILES['photo'] ?? null;

	if ($name === '' || $email === '' || $phone === '' || $password === '') {
		$error = 'All fields except photo are required.';
	} elseif (findUserByEmail($email)) {
		$error = 'Email already registered.';
	} else {
		$photoName = null;
		if ($photoFile && $photoFile['tmp_name']) {
			$upload = uploadImage($photoFile, __DIR__ . '/uploads');
			if (!$upload['success']) {
				$error = $upload['error'];
			} else {
				$photoName = $upload['path'];
			}
		}

		if ($error === '') {
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$userId = createUser($name, $email, $phone, $hash, $photoName);
			if ($userId > 0) {
				authenticateUser($email, $password);
				$next = $_SESSION['redirect_after_login'] ?? 'user_home.php';
				unset($_SESSION['redirect_after_login']);
				redirect($next);
			} else {
				$error = 'Registration failed. Try again.';
			}
		}
	}
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <style>
    /* ===== Reset ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      color: black;
    }

    /* ===== Background ===== */
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: radial-gradient(#1e9e8c, rgb(0 0 0 / 30%));
      overflow: hidden;
    }

    /* ===== Glass Box ===== */
    .login-box {
      background: rgb(94, 209, 169);
      backdrop-filter: blur(8px);
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      max-width: 500px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      animation: float 6s ease-in-out infinite;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }

    .login-box:hover {
      transform: scale(1.05);
      box-shadow: 0 0 80px rgba(255, 140, 0, 0.6), 0 0 40px rgba(255, 255, 255, 0.2);
    }

    .login-box h2 {
      margin-bottom: 25px;
      font-size: 1.8em;
      font-weight: 600;
      letter-spacing: 1px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    }

    .input-box {
      margin-bottom: 18px;
      text-align: left;
    }

    .input-box label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 0.9em;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    .input-box input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: rgba(255, 255, 255, 0.2);
      font-size: 1em;
      outline: none;
      transition: all 0.3s ease;
    }

    .input-box input:focus {
      border: 1px solid #ff9f43;
      box-shadow: 0 0 15px rgba(255,165,0,0.7);
      background-color: rgba(255,255,255,0.3);
      transform: scale(1.02);
    }

    .show-password {
      display: flex;
      align-items: center;
      gap: 6px;
      margin: 8px 0 15px;
      font-size: 0.85em;
    }

    .input-box input[type="submit"] {
      background: linear-gradient(45deg, #ff9f43, #ff6b6b);
      font-weight: bold;
      letter-spacing: 1px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(255, 105, 0, 0.4);
      margin-top: 10px;
    }

    .input-box input[type="submit"]:hover {
      background: linear-gradient(45deg, #ff6b6b, #ff9f43);
      transform: scale(1.05);
      box-shadow: 0 6px 25px rgba(255, 105, 0, 0.6);
    }

    .links {
      margin: 12px 0 18px;
      font-size: 0.9em;
    }

    .links a {
      text-decoration: none;
      transition: color 0.3s;
    }

    .links a:hover {
      color: #ff6b6b;
      text-decoration: underline;
    }

    #errorMsg {
      color: #ff0000;
      background: rgba(255, 255, 255, 0.2);
      padding: 10px;
      border-radius: 10px;
      margin-bottom: 15px;
      font-size: 0.9em;
      display: <?php echo $error ? 'block' : 'none'; ?>;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Register</h2>

    <div id="errorMsg"><?php echo $error; ?></div>

    <form method="post" enctype="multipart/form-data">
      <div class="input-box">
        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>
      </div>

      <div class="input-box">
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>
      </div>

      <div class="input-box">
        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter your phone" required>
      </div>

      <div class="input-box">
        <label>Password</label>
        <input type="password" id="regPass" name="password" placeholder="Enter your password" required>
      </div>

      <div class="input-box">
        <label>Profile Photo (optional)</label>
        <input type="file" name="photo" accept="image/*">
      </div>

      <div class="show-password">
        <input type="checkbox" onclick="togglePassword('regPass')"> Show Password
      </div>

      <div class="input-box">
        <input type="submit" value="Register">
      </div>
    </form>

    <div class="links">
      <a href="login.php">Already have an account? Login</a>
    </div>
  </div>

  <script>
    function togglePassword(id) {
      const field = document.getElementById(id);
      field.type = field.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>


