<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Статьи — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Статьи</h1>
    <div class="cards">
      <?php
            $cat = $_GET['cat'] ?? null;
      if ($cat) {
          $st = $pdo->prepare("
            SELECT a.*, c.name AS category_name
            FROM articles a JOIN categories c ON c.id = a.category_id
            WHERE c.slug = ? ORDER BY a.created_at DESC
          ");
          $st->execute([$cat]);
      } else {
          $st = $pdo->query("
            SELECT a.*, c.name AS category_name
            FROM articles a JOIN categories c ON c.id = a.category_id
            WHERE c.slug != 'phenomena' 
            ORDER BY a.created_at DESC
          ");
      }
      
      // Функция для очистки текста от маркера категории
      function cleanExcerpt($text) {
          return preg_replace('/\[Категория:\s*.*?\]\s*/', '', $text);
      }
      foreach ($st as $r): ?>
        <a class="card" href="article.php?slug=<?= $r['slug'] ?>">
          <img src="<?= htmlspecialchars($r['cover']) ?>" alt="">
          <div class="card-body">
            <span class="tag"><?= htmlspecialchars($r['category_name']) ?></span>
            <h3><?= htmlspecialchars($r['title']) ?></h3>
            <p><?= htmlspecialchars(preg_replace('/\[Категория:.*?\]\s*/u', '', $r['excerpt'])) ?></p>
            <small><?= date('d.m.Y', strtotime($r['created_at'])) ?> · 5 мин</small>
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