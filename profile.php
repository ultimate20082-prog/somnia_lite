<?php
include 'block/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$st = $pdo->prepare("
  SELECT a.*, c.name AS category_name
  FROM favorites f
  JOIN articles a ON a.id = f.article_id
  JOIN categories c ON c.id = a.category_id
  WHERE f.user_id = ?
  ORDER BY f.created_at DESC
");
$st->execute([$_SESSION['user_id']]);
$favorites = $st->fetchAll();

$u = $pdo->prepare("SELECT username, email, role FROM users WHERE id = ?");
$u->execute([$_SESSION['user_id']]);
$user = $u->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Личный кабинет — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Личный кабинет</h1>
    <div class="profile-card">
      <p><b>Имя:</b> <?= htmlspecialchars($user['username']) ?></p>
      <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
      <p><b>Роль:</b> <?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></p>
    </div>

    <h2 class="section-title">Избранные статьи (<?= count($favorites) ?>)</h2>
    <?php if (!$favorites): ?>
      <p style="color:#9a97b8">Пока пусто. Откройте статью и нажмите «В избранное».</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($favorites as $a): ?>
          <div class="card">
            <img src="<?= htmlspecialchars($a['cover']) ?>" alt="">
            <div class="card-body">
              <span class="tag"><?= htmlspecialchars($a['category_name']) ?></span>
              <h3><a href="article.php?slug=<?= $a['slug'] ?>" style="color:inherit;text-decoration:none"><?= htmlspecialchars($a['title']) ?></a></h3>
              <form method="post" action="favorite_toggle.php" style="margin-top:8px">
                <input type="hidden" name="article_id" value="<?= $a['id'] ?>">
                <input type="hidden" name="back" value="profile.php">
                <button class="btn-small" type="submit">Убрать из избранного</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>