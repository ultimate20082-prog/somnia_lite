<?php
include 'block/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
        $st = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch();
    
    // --- НАЧАЛО ОТЛАДКИ ---
    if (!$u) {
        die("ОШИБКА: Пользователь с email " . htmlspecialchars($email) . " не найден в базе.");
    }
    if (!password_verify($password, $u['password'])) {
        die("ОШИБКА: Пароль не подходит! Введенный пароль: " . htmlspecialchars($password) . ". Хеш из базы: " . $u['password']);
    }
    // --- КОНЕЦ ОТЛАДКИ ---

    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['user_id']  = $u['id'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['role']     = $u['role'];
        header('Location: profile.php');
        exit;
    }
    $error = 'Неверный email или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Вход — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Вход</h1>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form class="auth-form" method="post">
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Пароль</label>
      <input type="password" name="password" required>
      <button class="btn" type="submit">Войти</button>
    </form>
    <p style="margin-top:14px">Нет аккаунта? <a href="register.php" style="color:#9b6dff">Зарегистрироваться</a></p>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>