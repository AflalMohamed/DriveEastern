<?php
session_start();
require 'db.php'; // your PDO connection

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && isset($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'admin') {
                header('Location: admin/dashboard.php'); exit;
            } elseif ($user['role'] === 'passenger') {
                header('Location: passenger/passenger_dashboard.php'); exit;
            } elseif ($user['role'] === 'driver') {
                header('Location: driver/driver_dashboard.php'); exit;
            } else {
                $error = 'Unknown role. Contact administrator.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Drive Eastern</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

    :root {
      --yellow: #ffcc00;
      --yellow-dark: #e6b800;
      --black: #1a1a1a;
      --gray: #555;
      --light-gray: #f5f5f5;
      --white: #ffffff;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #fffbe6, #fff3c2);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-wrapper {
      background: var(--white);
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2.5rem 2rem;
      border-radius: 16px;
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
      text-align: center;
      overflow: hidden;
      position: relative;
    }

    /* Animated taxi */
    .taxi {
      position: relative;
      width: 80px;
      height: 40px;
      margin: 0 auto 1rem;
      animation: drive 4s infinite ease-in-out;
    }

    .taxi::before {
      content: "🚕";
      font-size: 2.5rem;
      display: block;
    }

    @keyframes drive {
      0% { transform: translateX(-120px); opacity: 0; }
      20% { opacity: 1; }
      50% { transform: translateX(0); }
      80% { transform: translateX(10px); }
      100% { transform: translateX(-120px); opacity: 0; }
    }

    .brand h1 {
      font-weight: 800;
      font-size: 1.8rem;
      color: var(--black);
      margin: 0.2rem 0 1.5rem;
      letter-spacing: -0.5px;
    }

    .brand span {
      color: var(--yellow-dark);
    }

    input {
      width: 100%;
      padding: 0.9rem 1rem;
      border: 2px solid #e2e2e2;
      border-radius: 10px;
      font-size: 1rem;
      margin-top: 0.5rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus {
      outline: none;
      border-color: var(--yellow-dark);
      box-shadow: 0 0 6px rgba(255, 204, 0, 0.5);
    }

    label {
      display: block;
      text-align: left;
      margin-top: 1rem;
      font-weight: 600;
      color: var(--gray);
      font-size: 0.95rem;
    }

    button {
      background: var(--yellow);
      color: var(--black);
      border: none;
      border-radius: 10px;
      padding: 1rem;
      font-size: 1.1rem;
      font-weight: 700;
      margin-top: 1.8rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background: var(--yellow-dark);
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(230, 184, 0, 0.4);
    }

    .error {
      background: #ffe9e9;
      color: #b30000;
      border: 1px solid #ffb3b3;
      padding: 0.8rem 1rem;
      border-radius: 8px;
      text-align: center;
      font-weight: 600;
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }

    .footer {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.9rem;
      color: var(--gray);
    }

    .footer a {
      color: var(--yellow-dark);
      text-decoration: none;
      font-weight: 600;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .login-wrapper {
        margin: 1rem;
        padding: 2rem 1.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="login-wrapper">
    <div class="taxi"></div>

    <div class="brand">
      <h1><span>Drive</span> Eastern</h1>
    </div>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required placeholder="example@email.com"
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="Enter your password">

      <button type="submit">Login</button>
    </form>

    <div class="footer">
      New here? <a href="register.php">Create an account</a>
    </div>
  </div>

</body>
</html>
