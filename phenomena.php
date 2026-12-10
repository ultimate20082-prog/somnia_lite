<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Феномены сна — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Библиотека феноменов</h1>
    <p style="color:var(--muted); margin-bottom: 20px;">Научно-популярный справочник необычных явлений, связанных со сном и пробуждением.</p>

    <!-- ФИЛЬТРЫ И ПОИСК -->
    <div class="filter-panel">
      <input type="text" id="searchInput" placeholder="Поиск по названию..." class="search-input">
      <select id="categoryFilter" class="filter-select">
        <option value="all">Все категории</option>
        <option value="Сновидения">Сновидения</option>
        <option value="Переход между сном и бодрствованием">Переход между сном и бодрствованием</option>
        <option value="Нарушения восприятия">Нарушения восприятия</option>
        <option value="Особенности мозга">Особенности мозга</option>
      </select>
      <select id="sortFilter" class="filter-select">
        <option value="default">По умолчанию</option>
        <option value="alpha">По алфавиту (А-Я)</option>
      </select>
      <button class="btn-small" id="resetBtn" style="margin-top:0;">Сбросить</button>
    </div>

    <!-- СЕТКА КАРТОЧЕК -->
    <div class="phenomena-grid" id="phenomenaGrid">
      <?php
      // Получаем все статьи из категории Феномены
      $st = $pdo->prepare("
          SELECT a.*, c.name AS category_name 
          FROM articles a 
          JOIN categories c ON c.id = a.category_id 
          WHERE c.slug = 'phenomena' 
          ORDER BY a.title ASC
      ");
      $st->execute();
      $phenomena = $st->fetchAll();

      foreach ($phenomena as $p): 
          // Извлекаем категорию из excerpt (я добавил туда тег для фильтрации)
          $cat = 'Сновидения'; // дефолт
          if (strpos($p['excerpt'], '[Категория:') !== false) {
              preg_match('/\[Категория:\s*(.*?)\]/', $p['excerpt'], $matches);
              $cat = $matches[1] ?? 'Сновидения';
          }
      ?>
        <div class="phenomenon-card" data-category="<?= htmlspecialchars($cat) ?>" data-title="<?= htmlspecialchars($p['title']) ?>">
          <div class="phenomenon-img" style="background: linear-gradient(135deg, rgba(155,109,255,0.2), rgba(42,42,106,0.5));">
            <!-- Заглушка вместо картинки -->
            <span style="font-size: 40px; opacity: 0.5;">🌙</span>
          </div>
          <div class="phenomenon-body">
            <span class="tag"><?= htmlspecialchars($cat) ?></span>
            <h3><?= htmlspecialchars($p['title']) ?></h3>
            <p><?= htmlspecialchars(str_replace('[Категория: ' . $cat . '] ', '', $p['excerpt'])) ?></p>
            <a href="phenomenon.php?slug=<?= $p['slug'] ?>" class="btn-small">Читать далее</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div id="noResults" style="display:none; text-align:center; color:var(--muted); padding:40px;">Ничего не найдено.</div>
  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const sortFilter = document.getElementById('sortFilter');
  const resetBtn = document.getElementById('resetBtn');
  const grid = document.getElementById('phenomenaGrid');
  const noResults = document.getElementById('noResults');
  let cards = Array.from(document.querySelectorAll('.phenomenon-card'));

  function filterAndSort() {
    const searchText = searchInput.value.toLowerCase();
    const category = categoryFilter.value;
    const sort = sortFilter.value;

    let visibleCount = 0;

    cards.forEach(card => {
      const title = card.getAttribute('data-title').toLowerCase();
      const cardCat = card.getAttribute('data-category');
      
      const matchSearch = title.includes(searchText);
      const matchCat = (category === 'all' || cardCat === category);

      if (matchSearch && matchCat) {
        card.style.display = 'block';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Сортировка
    if (sort === 'alpha') {
      cards.sort((a, b) => a.getAttribute('data-title').localeCompare(b.getAttribute('data-title')));
    } else {
      // По умолчанию (по ID, как пришло из БД)
      cards.sort((a, b) => a.getAttribute('data-id') - b.getAttribute('data-id')); // Примечание: data-id не добавлен, будет работать по DOM
    }
    // Перерисовываем DOM в новом порядке
    cards.forEach(card => grid.appendChild(card));

    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
  }

  searchInput.addEventListener('input', filterAndSort);
  categoryFilter.addEventListener('change', filterAndSort);
  sortFilter.addEventListener('change', filterAndSort);

  resetBtn.addEventListener('click', () => {
    searchInput.value = '';
    categoryFilter.value = 'all';
    sortFilter.value = 'default';
    filterAndSort();
  });
});
</script>
</body>
</html>