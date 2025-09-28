<?php
require 'DBConnection.php';

function clean($v){
    return htmlspecialchars(trim($v));
}

$errors = [];
$old = ['sr_code'=>'', 'username'=>'', 'email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sr_code = $_POST['sr_code'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    $old['sr_code'] = clean($sr_code);
    $old['username'] = clean($username);
    $old['email'] = clean($email);

    
    if ($sr_code === '') $errors[] = 'SR Code is required.';
    elseif (!preg_match('/^[0-9]{2}-[0-9]{5}$/', $sr_code))
        $errors[] = 'SR Code should follow the format 23-04485.';

    if ($username === '') $errors[] = 'Username is required.';

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    } else {
        $emailDomain = strtolower(trim(strrchr($email, "@")));
        if ($emailDomain !== '@g.batstate-u.edu.ph') {
            $errors[] = 'Please use your BatStateU email address.';
        }
    }

    if ($password === '') $errors[] = 'Password is required.';
    elseif (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters long.';

    if ($password_confirm === '') $errors[] = 'Password confirmation is required.';
    elseif ($password !== $password_confirm) $errors[] = 'Password and confirmation do not match.';

    if (empty($errors)) {
        try {
            
            $stmt = $pdo->prepare("
                SELECT sr_code, username, email 
                FROM users 
                WHERE sr_code = :sr OR email = :email OR username = :uname
            ");
            $stmt->execute([
                ':sr' => $sr_code,
                ':email' => $email,
                ':uname' => $username
            ]);
            $existingUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($existingUsers as $existing) {
                if (strcasecmp($existing['email'], $email) === 0) {
                    $errors[] = 'An account with that email already exists.';
                }
                if ($existing['sr_code'] === $sr_code) {
                    $errors[] = 'An account with that SR Code already exists.';
                }
                if (strcasecmp($existing['username'], $username) === 0) {
                    $errors[] = 'An account with that username already exists.';
                }
            }

            if (empty($errors)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare("INSERT INTO users (sr_code, username, email, password_hash) 
                                         VALUES (:sr_code, :username, :email, :password)");
                $insert->execute([
                    ':sr_code' => $sr_code,
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $hashedPassword
                ]);
                header("Location: login.php?registered=1");
                exit;
            }

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="registration-page">
  <main class="registration-main">
    <div class="form-box">
      <!-- Logo -->
      <img src="assets/logo.png" alt="Logo" class="logo">

      <h2>USER REGISTRATION</h2>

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
          <input type="text" name="sr_code" placeholder="SR-Code" value="<?php echo $old['sr_code']; ?>">
          <input type="password" name="password" placeholder="Password">

          <input type="text" name="username" placeholder="Username" value="<?php echo $old['username']; ?>">
          <input type="password" name="password_confirm" placeholder="Confirm Password">

          <input type="email" name="email" placeholder="BatStateU G-Suite Account" class="full">

          <button type="submit" class="btn full">Register</button>
        </div>
      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </div>
  </main>

  
  <div class="registration-footer">
    <img src="assets/black.png" alt="Black Icon" class="landing-icon" />
    Anda Vael
  </div>

</body>
</html>
