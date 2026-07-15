<?php
require __DIR__ . '/auth.php';
$config = require __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === $config['username'] && password_verify($p, $config['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Hibás felhasználónév vagy jelszó.';
}
$csrf = current_csrf_token();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bejelentkezés — Kukta Szaki admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-wrap">
  <div class="card">
    <h2>Kukta Szaki admin</h2>
    <?php if ($error): ?><div class="flash err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <label for="username">Felhasználónév</label>
      <input type="text" id="username" name="username" required autofocus>
      <label for="password">Jelszó</label>
      <input type="password" id="password" name="password" required>
      <button class="primary" type="submit" style="width:100%;">Belépés</button>
    </form>
  </div>
</div>
</body>
</html>
