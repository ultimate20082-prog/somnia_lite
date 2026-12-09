<div class="main_header">
  <a class="logo" href="index.php">SOMNIA</a>
  <nav class="top_nav">
    <a href="index.php">Главная</a>
    <a href="articles.php">Статьи</a>
    <a href="topics.php">Темы</a>
    <a href="phenomena.php">Явления</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="profile.php">Кабинет</a>
    <?php endif; ?>
  </nav>
</div>