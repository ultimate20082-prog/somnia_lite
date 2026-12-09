<?php
require_once 'block/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Заполни все поля';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, username, email, password, role FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header('Location: profile.php');
            exit;
        }

        $error = 'Неверный email или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — SOMNIA</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<?php include 'block/header.php'; ?>

<div class="main_content">
    <div class="left_column">
        <?php include 'block/menu.php'; ?>
    </div>

    <div class="center_column">
        <h1 class="page-title">Вход</h1>

        <?php if ($error): ?>
            <p class="err">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="login.php">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                required
                value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="password">Пароль</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >

            <button class="btn" type="submit">Войти</button>
        </form>

        <p style="margin-top:14px">
            Нет аккаунта?
            <a href="register.php" style="color:#9b6dff">
                Зарегистрироваться
            </a>
        </p>
    </div>

    <div class="right_column">
        <?php include 'block/auth.php'; ?>
    </div>
</div>

<?php include 'block/footer.php'; ?>

</body>
</html>
