<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? 'dashboard.php' : 'appointments.php'));
    exit;
}

$error = '';
$success = '';

// REGISTER
if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $email_check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='".mysqli_real_escape_string($conn,$email)."'");
        if (mysqli_num_rows($email_check) > 0) {
            $error = 'Email already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $n = mysqli_real_escape_string($conn, $name);
            $e = mysqli_real_escape_string($conn, $email);
            mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$n','$e','$hashed','customer')");
            $success = 'Account created! You can now log in.';
        }
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $e        = mysqli_real_escape_string($conn, $email);
    $result   = mysqli_query($conn, "SELECT * FROM users WHERE email='$e'");
    $user     = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];
        header("Location: " . ($user['role'] === 'admin' ? 'dashboard.php' : 'appointments.php'));
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login — TrimTrack</title>
<link rel="stylesheet" href="style.css">
<style>
  body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:var(--bg); }
  .auth-box { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:2.5rem; width:100%; max-width:420px; }
  .auth-box h1 { font-size:1.6rem; margin-bottom:.25rem; }
  .auth-box p { color:var(--muted); margin-bottom:1.5rem; }
  .tab-row { display:flex; gap:.5rem; margin-bottom:1.5rem; }
  .tab-btn { flex:1; padding:.6rem; border:1px solid var(--border); background:transparent; color:var(--muted); border-radius:8px; cursor:pointer; font-size:.9rem; }
  .tab-btn.active { background:var(--gold); color:#000; font-weight:600; border-color:var(--gold); }
  .auth-form { display:none; flex-direction:column; gap:1rem; }
  .auth-form.active { display:flex; }
  .alert-error { background:#3f1f1f; color:#f87171; border:1px solid #7f1d1d; padding:.75rem 1rem; border-radius:8px; font-size:.875rem; }
  .alert-success { background:#1f3f2f; color:#4ade80; border:1px solid #14532d; padding:.75rem 1rem; border-radius:8px; font-size:.875rem; }
</style>
</head>
<body>
<div class="auth-box">
  <h1>✂ TrimTrack</h1>
  <p>Barbershop Management System</p>

  <?php if($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

  <div class="tab-row">
    <button class="tab-btn active" onclick="showTab('login', this)">Login</button>
    <button class="tab-btn" onclick="showTab('register', this)">Register</button>
  </div>

  <!-- LOGIN FORM -->
  <form method="POST" class="auth-form active" id="tab-login">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="you@email.com" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button class="btn btn-gold" name="login">Login</button>
  </form>

  <!-- REGISTER FORM -->
  <form method="POST" class="auth-form" id="tab-register">
    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="name" placeholder="Juan dela Cruz" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="you@email.com" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" placeholder="••••••••" required>
    </div>
    <button class="btn btn-gold" name="register">Create Account</button>
  </form>
</div>

<script>
function showTab(tab, el) {
  document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  el.classList.add('active');
}
// If there was a register error/success, show register tab
<?php if(isset($_POST['register'])): ?>
showTab('register', document.querySelectorAll('.tab-btn')[1]);
<?php endif; ?>
</script>
</body>
</html>
