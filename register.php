<?php
include 'block/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (mb_strlen($username) < 2)  $errors[] = 'Имя слишком короткое';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email';
    if (strlen($password) < 6)     $errors[] = 'Пароль минимум 6 символов';

    if (!$errors) {
        $st = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'Этот email уже зарегистрирован';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?,?,?,'user')");
            $ins->execute([$username, $email, $hash]);
            $_SESSION['user_id']  = $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            $_SESSION['role']     = 'user';
            header('Location: profile.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Регистрация — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Регистрация</h1>
    <?php foreach ($errors as $e): ?>
      <p class="err"><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
    <form class="auth-form" method="post">
      <label>Имя пользователя</label>
      <input type="text" name="username" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Пароль (мин. 6 символов)</label>
      <input type="password" name="password" required>
      <button class="btn" type="submit">Создать аккаунт</button>
    </form>
    <p style="margin-top:14px">Уже есть аккаунт? <a href="login.php" style="color:#9b6dff">Войти</a></p>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>