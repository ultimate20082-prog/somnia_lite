<?php
include 'block/db.php';
$st = $pdo->prepare("
  SELECT a.*, c.name AS category_name
  FROM articles a JOIN categories c ON c.id = a.category_id
  WHERE a.slug = ?
");
$st->execute([$_GET['slug'] ?? '']);
$a = $st->fetch();
if (!$a) { header('Location: articles.php'); exit; }

$isFav = false;
if (!empty($_SESSION['user_id'])) {
    $f = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND article_id = ?");
    $f->execute([$_SESSION['user_id'], $a['id']]);
    $isFav = (bool)$f->fetch();
}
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
      <p class="meta"><?= date('d.m.Y', strtotime($a['created_at'])) ?> · 5 мин чтения</p>
      <img class="cover" src="<?= htmlspecialchars($a['cover']) ?>" alt="">
      <div class="article-body"><?= $a['body'] ?></div>

      <?php if (!empty($_SESSION['user_id'])): ?>
        <form method="post" action="favorite_toggle.php" style="margin-top:24px">
          <input type="hidden" name="article_id" value="<?= $a['id'] ?>">
          <input type="hidden" name="back" value="article.php?slug=<?= htmlspecialchars($a['slug']) ?>">
          <button class="btn" type="submit">
            <?= $isFav ? '★ Убрать из избранного' : '☆ В избранное' ?>
          </button>
        </form>
      <?php else: ?>
        <p style="margin-top:24px;color:#9a97b8">
          <a href="login.php" style="color:#9b6dff">Войдите</a>, чтобы добавлять в избранное.
        </p>
      <?php endif; ?>
    </article>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>