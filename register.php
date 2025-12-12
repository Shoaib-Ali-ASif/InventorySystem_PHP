<?php
require_once('db.php'); // Make sure you have your DB connection here
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if ($name == '' || $username == '' || $password == '') {
        $msg = 'Please fill in all fields.';
    } elseif ($password !== $confirm) {
        $msg = 'Passwords do not match.';
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = 'Username already taken.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Default values
            $user_level = 3; // Regular user
            $image = 'no_image.png';
            $status = 1;

            $stmt = $conn->prepare("INSERT INTO users (name, username, password, user_level, image, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssisi", $name, $username, $hashed_password, $user_level, $image, $status);

            if ($stmt->execute()) {
                header('Location: login.php?success=1');
                exit;
            } else {
                $msg = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<?php include_once('layouts/header.php'); ?>
<style>
  .register-page {
    width: 400px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 12px rgba(0,0,0,0.2);
  }
  .register-page h2 {
    text-align: center;
    margin-bottom: 25px;
  }
  .register-page .form-group {
    margin-bottom: 15px;
  }
</style>

<div class="register-page">
  <h2>Create Account</h2>
  <?php if ($msg): ?>
    <div class="alert alert-danger"><?= $msg ?></div>
  <?php endif; ?>
  <form action="register.php" method="POST">
    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success btn-block">Register</button>
  </form>
  <div class="text-center mt-3">
    Already have an account? <a href="login.php">Login</a>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
