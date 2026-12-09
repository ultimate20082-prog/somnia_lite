<div class="main_menu">РАЗДЕЛЫ</div>
<div class="container_menu">
  <div class="sidebar">
    <ul class="menu">
      <li><a href="index.php">ГЛАВНАЯ</a></li>
      <li><a href="articles.php">СТАТЬИ</a></li>
      <li><a href="topics.php">ТЕМЫ</a></li>
      <li><a href="phenomena.php">ЯВЛЕНИЯ</a></li>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <li><a href="profile.php">КАБИНЕТ</a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>