<?php
include __DIR__ . '/../block/db.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([(int)$_POST['delete_id']]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $pdo->prepare("INSERT INTO articles (title, slug, category_id, excerpt, body, cover) VALUES (?,?,?,?,?,?)")
        ->execute([
            $_POST['title'], $_POST['slug'], (int)$_POST['category_id'],
            $_POST['excerpt'], $_POST['body'], $_POST['cover'],
        ]);
}

$rows = $pdo->query("
  SELECT a.*, c.name AS category_name
  FROM articles a JOIN categories c ON c.id = a.category_id
  ORDER BY a.id DESC
")->fetchAll();
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Админка — SOMNIA</title>
  <link rel="stylesheet" href="../style/style.css">
</head>
<body>
<div class="admin">
  <h1>Админ-панель SOMNIA</h1>
  <a href="../index.php" style="color:#9b6dff">← На сайт</a>
  
  <h2>Добавить статью</h2>
  <form method="post">
    <input name="title" placeholder="Заголовок" required>
    <input name="slug" placeholder="slug (латиница)" required>
    <select name="category_id">
      <?php foreach ($cats as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <input name="cover" placeholder="img/cover.jpg" required>
    <textarea name="excerpt" placeholder="Краткое описание" required></textarea>
    <textarea name="body" placeholder="HTML-текст" required></textarea>
    <button>Добавить</button>
  </form>

  <h2>Все статьи</h2>
  <table>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['category_name']) ?></td>
        <td>
          <form method="post" style="display:inline">
            <input type="hidden" name="delete_id" value="<?= $r['id'] ?>">
            <button onclick="return confirm('Удалить?')">Удалить</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>