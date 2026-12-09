<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Явления — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  <div class="center_column">
    <h1 class="page-title">Явления сна</h1>
    <div class="cards">
      <div class="card"><div class="card-body">
        <h3>Сонный паралич</h3>
        <p>Невозможность двигаться при пробуждении.</p>
        <a class="btn-small" href="article.php?slug=sonny-paralich">Подробнее</a>
      </div></div>
      <div class="card"><div class="card-body">
        <h3>Осознанные сновидения</h3>
        <p>Сны, в которых вы понимаете, что спите.</p>
      </div></div>
      <div class="card"><div class="card-body">
        <h3>Лунатизм</h3>
        <p>Сложное поведение во сне.</p>
      </div></div>
      <div class="card"><div class="card-body">
        <h3>Гипнагогические образы</h3>
        <p>Галлюцинации на границе сна и бодрствования.</p>
      </div></div>
    </div>
  </div>
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>
</body>
</html>