<?php
ob_start();
require_once('includes/load.php');
if ($session->isUserLoggedIn(true)) {
  redirect('home.php', false);
}
?>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #002733, #001f29);
    font-family: 'Segoe UI', sans-serif;
  }

  .signup-box {
    width: 100%;
    max-width: 380px;
    text-align: center;
  }

  .signup-box h2 {
    color: #fff;
    margin-bottom: 30px;
    font-size: 24px;
    letter-spacing: 1px;
  }

  .signup-box .input-group {
    position: relative;
    margin-bottom: 20px;
  }

  .signup-box input {
    width: 100%;
    padding: 12px 45px 12px 40px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 30px;
    color: #fff;
    font-size: 16px;
    outline: none;
    transition: box-shadow 0.3s;
  }

  .signup-box input:focus {
    box-shadow: 0 0 5px 2px #00c3ff;
  }

  .signup-box input::placeholder {
    color: #ccc;
  }

  .signup-box .input-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #ccc;
    font-size: 18px;
  }

  .signup-box button {
    width: 100%;
    padding: 12px;
    background: #fff;
    color: #000;
    border: none;
    border-radius: 30px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .signup-box button:hover {
    background: #f0f0f0;
  }

  .signup-box .links {
    margin-top: 15px;
    font-size: 14px;
  }

  .signup-box .links a {
    color: #ccc;
    text-decoration: none;
    margin: 0 8px;
    transition: color 0.3s ease;
  }

  .signup-box .links a:hover {
    color: #fff;
    text-decoration: underline;
  }
  .links{
    color: white;
      }
</style>

<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="signup-box">
  <h2>Create Account</h2>
  <?php echo display_msg($msg); ?>
  <form method="post" action="register.php">
    <div class="input-group">
      <i class="fas fa-user"></i>
      <input type="text" name="username" placeholder="Username" required>
    </div>
    <div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email" placeholder="Email" required>
    </div>
    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    </div>
    <button type="submit">Sign Up</button>
    <div class="links">
      Already have an account? <a href="index.php">Login</a>
    </div>
  </form>
</div>

<?php include_once('layouts/footer.php'); ?>
