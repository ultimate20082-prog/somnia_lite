<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SOMNIA — наука сна</title>
  <link rel="stylesheet" type="text/css" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <section class="hero">
      <h1>SOMNIA</h1>
      <p>Портал о сне, сновидениях и работе мозга ночью. Наука без мифов.</p>
      <a class="btn" href="articles.php">Читать статьи</a>
    </section>

    <section>
      <h2 class="section-title">Избранные статьи</h2>
      <div class="cards">
        <?php
        include 'block/db.php';
        $rows = $pdo->query("
          SELECT a.*, c.name AS category_name
          FROM articles a JOIN categories c ON c.id = a.category_id
          ORDER BY a.created_at DESC LIMIT 3
        ")->fetchAll();
        foreach ($rows as $r): ?>
          <a class="card" href="article.php?slug=<?= $r['slug'] ?>">
            <img src="<?= htmlspecialchars($r['cover']) ?>" alt="">
            <div class="card-body">
              <span class="tag"><?= htmlspecialchars($r['category_name']) ?></span>
              <h3><?= htmlspecialchars($r['title']) ?></h3>
              <p><?= htmlspecialchars(preg_replace('/\[Категория:.*?\]\s*/u', '', $r['excerpt'])) ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2 class="section-title">Темы</h2>
      <div class="topics">
        <a class="topic" href="articles.php?cat=nauka-sna">Наука сна</a>
        <a class="topic" href="articles.php?cat=snovideniya">Сновидения</a>
        <a class="topic" href="articles.php?cat=yavleniya">Явления</a>
        <a class="topic" href="articles.php?cat=sovety">Советы</a>
      </div>
    </section>

    <section class="myths">
      <h2 class="section-title">Наука, а не мифы</h2>
      <p>Мы опираемся на исследования сомнологов, а не на популярные заблуждения.</p>
    </section>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>