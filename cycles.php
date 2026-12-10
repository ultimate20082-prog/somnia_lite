<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Циклы сна — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Циклы сна</h1>
    <p style="color:var(--muted); margin-bottom: 24px;">
      Интерактивная модель того, как меняются стадии сна на протяжении ночи. 
      Обратите внимание: это научно-популярная схема. Реальный сон каждого человека уникален.
    </p>

    <!-- ИНТЕРАКТИВНАЯ ДИАГРАММА -->
    <div class="sleep-chart-wrapper">
      <div class="sleep-chart" id="sleepChart">
        <!-- Циклы будут отрисованы через JS -->
      </div>
      <div class="chart-legend">
        <span><i class="dot awake"></i> Бодрствование</span>
        <span><i class="dot n1"></i> N1</span>
        <span><i class="dot n2"></i> N2</span>
        <span><i class="dot n3"></i> N3</span>
        <span><i class="dot rem"></i> REM</span>
      </div>
    </div>

    <!-- БЛОК ИНФОРМАЦИИ (появляется при клике) -->
    <div class="stage-info-box" id="stageInfoBox" style="display:none;">
      <div class="info-header">
        <h3 id="infoTitle">Выберите стадию</h3>
        <button class="btn-small" onclick="document.getElementById('stageInfoBox').style.display='none'" style="width:auto; margin-top:0;">✕ Закрыть</button>
      </div>
      <div class="info-body">
        <p id="infoDesc"></p>
        <p><strong>Мозговая активность:</strong> <span id="infoBrain"></span></p>
        <p><strong>Процессы в организме:</strong> <span id="infoBodyProc"></span></p>
      </div>
    </div>

    <!-- ТЕКСТОВЫЙ БЛОК -->
    <div class="info-grid">
      <div class="info-card">
        <h3>Что такое цикл сна?</h3>
        <p>Цикл сна — это последовательность стадий от засыпания до быстрого сна (REM). Обычно за ночь проходит 4–6 циклов.</p>
      </div>
      <div class="info-card">
        <h3>Сколько длится цикл?</h3>
        <p>Средняя продолжительность одного цикла — около 90 минут. Но это не строгая норма: у разных людей и в разные ночи циклы могут длиться от 80 до 100 и более минут.</p>
      </div>
      <div class="info-card">
        <h3>Почему глубокий сон в начале?</h3>
        <p>В первой половине ночи организм испытывает максимальную потребность в восстановлении. Поэтому стадия N3 (глубокий сон) занимает больше всего времени в первых циклах.</p>
      </div>
      <div class="info-card">
        <h3>Почему REM длиннее под утро?</h3>
        <p>Ближе к утру потребность в глубоком восстановлении падает. На первый план выходит обработка эмоций и памяти, поэтому REM-фазы становятся дольше.</p>
      </div>
    </div>

  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<!-- СКРИПТ ДЛЯ ДИАГРАММЫ -->
<script>
const sleepData = {
  n1: { title: 'N1 — Засыпание', desc: 'Переходное состояние между бодрствованием и сном. Легко разбудить.', brain: 'Тета-волны, замедление активности.', body: 'Мышцы расслабляются, пульс замедляется.' },
  n2: { title: 'N2 — Поверхностный сон', desc: 'Самая продолжительная стадия. Стабилизирует сон.', brain: 'Сонные веретёна и K-комплексы.', body: 'Снижение температуры тела, остановка движения глаз.' },
  n3: { title: 'N3 — Глубокий сон', desc: 'Медленноволновой сон. Восстановление физических сил.', brain: 'Медленные дельта-волны высокой амплитуды.', body: 'Выработка гормона роста, восстановление тканей.' },
  rem: { title: 'REM — Быстрый сон', desc: 'Фаза сновидений и обработки эмоций.', brain: 'Активность, похожая на бодрствование.', body: 'Мышечный паралич (атония), быстрые движения глаз.' },
  awake: { title: 'Бодрствование', desc: 'Кратковременное пробуждение.', brain: 'Альфа- и бета-волны.', body: 'Восстановление мышечного тонуса.' }
};

const cycles = [
  [{stage: 'awake', w: 2}, {stage: 'n1', w: 5}, {stage: 'n2', w: 25}, {stage: 'n3', w: 45}, {stage: 'n2', w: 15}, {stage: 'rem', w: 8}],
  [{stage: 'awake', w: 2}, {stage: 'n1', w: 3}, {stage: 'n2', w: 30}, {stage: 'n3', w: 35}, {stage: 'n2', w: 15}, {stage: 'rem', w: 15}],
  [{stage: 'awake', w: 2}, {stage: 'n1', w: 3}, {stage: 'n2', w: 35}, {stage: 'n3', w: 20}, {stage: 'n2', w: 20}, {stage: 'rem', w: 20}],
  [{stage: 'awake', w: 2}, {stage: 'n1', w: 3}, {stage: 'n2', w: 40}, {stage: 'n3', w: 10}, {stage: 'n2', w: 20}, {stage: 'rem', w: 25}]
];

const chart = document.getElementById('sleepChart');
const infoBox = document.getElementById('stageInfoBox');

cycles.forEach((cycle, index) => {
  const cycleRow = document.createElement('div');
  cycleRow.className = 'cycle-row';
  
  const label = document.createElement('div');
  label.className = 'cycle-label';
  label.innerText = `Цикл ${index + 1}`;
  cycleRow.appendChild(label);

  const barsContainer = document.createElement('div');
  barsContainer.className = 'bars-container';

  cycle.forEach(segment => {
    const bar = document.createElement('div');
    bar.className = `bar ${segment.stage}`;
    bar.style.width = segment.w + '%';
    bar.title = sleepData[segment.stage].title;
    
    bar.addEventListener('click', () => {
      const data = sleepData[segment.stage];
      document.getElementById('infoTitle').innerText = data.title;
      document.getElementById('infoDesc').innerText = data.desc;
      document.getElementById('infoBrain').innerText = data.brain;
      document.getElementById('infoBodyProc').innerText = data.body;
      
      infoBox.style.display = 'block';
      infoBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    barsContainer.appendChild(bar);
  });

  cycleRow.appendChild(barsContainer);
  chart.appendChild(cycleRow);
});
</script>
</body>
</html>