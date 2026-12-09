<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Темы — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Темы</h1>
    <div class="cards">
      <?php
      $cats = $pdo->query("SELECT * FROM categories")->fetchAll();
      foreach ($cats as $c): ?>
        <a class="card" href="articles.php?cat=<?= urlencode($c['slug']) ?>">
          <div class="card-body">
            <span class="tag"><?= htmlspecialchars($c['name']) ?></span>
            <h3><?= htmlspecialchars($c['name']) ?></h3>
            <p><?= htmlspecialchars($c['description']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>