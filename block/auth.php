<div class="reg_box">
  <?= empty($_SESSION['user_id']) ? 'ВОЙТИ НА САЙТ' : 'ВАШ АККАУНТ' ?>
</div>
<div class="form_reg">
<?php if (empty($_SESSION['user_id'])): ?>
  <form method="post" action="login.php">
    <p>Email</p>
    <input type="email" name="email" placeholder="you@mail.ru" required>
    <p>Пароль</p>
    <input type="password" name="password" placeholder="Пароль" required>
    <input type="submit" value="ВОЙТИ">
  </form>
  <p class="auth-links">
    <a href="register.php">Регистрация</a>
  </p>
<?php else: ?>
  <p class="welcome">Привет, <b><?= htmlspecialchars($_SESSION['username']) ?></b>!</p>
  <a class="btn-small" href="profile.php">Личный кабинет</a>
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <a class="btn-small" href="admin/index.php">Админ-панель</a>
  <?php endif; ?>
  <a class="btn-small" href="logout.php">Выйти</a>
<?php endif; ?>
</div>