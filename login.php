<?php
session_start();
require 'DBConnection.php';

$errors = [];
$success = '';
if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $success = "Registration successful! Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'Username is required.';
    if ($password === '') $errors[] = 'Password is required.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['sr_code'];
                $_SESSION['username'] = $user['username'];
                header("Location: resume.php");
                exit;
            } else {
                $errors[] = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
  <main class="login-main">
    <div class="form-box">
      
      <img src="assets/logo.png" alt="Logo" class="logo">

      <h2>USER LOGIN</h2>

      <?php if (!empty($success)): ?>
        <div class="success">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="errors">
          <ul>
            <?php foreach ($errors as $e): ?>
              <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="form-grid">
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" class="btn full">Login</button>
        </div>
      </form>

      <div class="register-link">
        Don’t have an account yet? <a href="registration.php">Register</a>
      </div>
    </div>
  </main>
  <div class="login-footer">
    <img src="assets/black.png" alt="Black Icon" class="landing-icon" />
    Anda Vael
  </div>

</body>
</html>
