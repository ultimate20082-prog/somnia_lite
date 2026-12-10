<div class="main_menu">РАЗДЕЛЫ</div>
<div class="container_menu">
  <div class="sidebar">
    <ul class="menu">
      <li><a href="index.php">ГЛАВНАЯ</a></li>
      <li><a href="articles.php">СТАТЬИ</a></li>
      <li><a href="topics.php">ТЕМЫ</a></li>
      <li><a href="phenomena.php">ФЕНОМЕНЫ СНА</a></li>
      <li><a href="cycles.php">ЦИКЛЫ СНА</a></li>
      <li><a href="calculator.php">КАЛЬКУЛЯТОР</a></li>
      <li><a href="circadian.php">БИОЧАСЫ</a></li>
      <li><a href="environment.php">СРЕДА ДЛЯ СНА</a></li>
      <li><a href="body.php">ТЕЛО ВО СНЕ</a></li> <!-- НОВЫЙ ПУНКТ -->
      <?php if (!empty($_SESSION['user_id'])): ?>
        <li><a href="profile.php">КАБИНЕТ</a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>