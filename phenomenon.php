<?php
include 'block/db.php';
$st = $pdo->prepare("
  SELECT a.*, c.name AS category_name 
  FROM articles a 
  JOIN categories c ON c.id = a.category_id 
  WHERE a.slug = ?
");
$st->execute([$_GET['slug'] ?? '']);
$a = $st->fetch();
if (!$a) { header('Location: phenomena.php'); exit; }

// Убираем маркер категории из текста, если он есть
$body = $a['body'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($a['title']) ?> — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <article class="article">
      <span class="tag"><?= htmlspecialchars($a['category_name']) ?></span>
      <h1><?= htmlspecialchars($a['title']) ?></h1>
      <p class="meta">Феномены сна · Научно-популярный обзор</p>
      
      <div class="article-body">
        <?= $body ?>
      </div>

    </article>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>