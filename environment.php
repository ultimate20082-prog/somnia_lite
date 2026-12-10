<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Идеальная среда для сна — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Идеальная среда для сна</h1>
    <p style="color:var(--muted); margin-bottom: 24px;">
      Настройте параметры виртуальной спальни и узнайте, как условия влияют на сон. 
      <em>Это обучающая модель, а не медицинское заключение.</em>
    </p>

    <div class="env-container">
      <!-- ВИЗУАЛИЗАЦИЯ СПАЛЬНИ -->
      <div class="room-visual" id="roomVisual">
        <div class="room-overlay" id="roomOverlay"></div>
        <div class="room-elements">
          <div class="window" id="windowLight"></div>
          <div class="bed">
            <div class="pillow"></div>
            <div class="blanket"></div>
          </div>
          <div class="temp-gauge" id="tempGauge">
            <span id="tempDisplay">20°C</span>
          </div>
          <div class="noise-indicator" id="noiseIndicator">
            <div class="noise-wave"></div>
            <span id="noiseDisplay">Тихо</span>
          </div>
        </div>
      </div>

      <!-- ПАНЕЛЬ УПРАВЛЕНИЯ -->
      <div class="control-panel">
        <div class="control-group">
          <label>🌡️ Температура: <span id="tempVal">20°C</span></label>
          <input type="range" id="tempSlider" min="14" max="28" value="20" step="1">
          <p class="hint">Оптимально: 18–20°C. При снижении температуры тело быстрее переходит в фазу глубокого сна.</p>
        </div>

        <div class="control-group">
          <label>💡 Освещение: <span id="lightVal">50%</span></label>
          <input type="range" id="lightSlider" min="0" max="100" value="50">
          <p class="hint">Полная темнота способствует выработке мелатонина. Даже слабый свет тормозит его производство.</p>
        </div>

        <div class="control-group">
          <label>🔊 Шум: <span id="noiseVal">30 дБ</span></label>
          <input type="range" id="noiseSlider" min="0" max="100" value="30">
          <p class="hint">Идеально — тишина или белый шум (до 40 дБ). Резкие звуки разрушают структуру сна.</p>
        </div>

        <div class="control-group">
          <label>🌬️ Проветривание: <span id="ventVal">Выключено</span></label>
          <input type="range" id="ventSlider" min="0" max="2" value="0" step="1" class="vent-slider">
          <p class="hint">Свежий воздух снижает уровень CO2. Проветривайте спальню перед сном 10–15 минут.</p>
        </div>

        <div class="control-group">
          <label>📱 Электронные устройства: <span id="screenVal">Выключены</span></label>
          <input type="range" id="screenSlider" min="0" max="2" value="0" step="1" class="screen-slider">
          <p class="hint">Синий свет экранов подавляет мелатонин. Уберите гаджеты за час до сна.</p>
        </div>

        <button class="btn" style="width: 100%; margin-top: 16px;" onclick="evaluateSleep()">Оценить условия</button>
      </div>
    </div>

    <!-- БЛОК РЕЗУЛЬТАТОВ -->
    <div id="resultBlock" class="result-block" style="display: none;">
      <div class="score-circle">
        <div class="score-val" id="scoreVal">0</div>
        <div class="score-label">из 100</div>
      </div>
      <div class="result-details">
        <h3 id="resultTitle">Оценка вашей спальни</h3>
        <ul id="prosList" class="result-list pros"></ul>
        <ul id="consList" class="result-list cons"></ul>
        <p id="resultAdvice" class="result-advice"></p>
      </div>
    </div>
  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<script>
// Элементы DOM
const tempSlider = document.getElementById('tempSlider');
const lightSlider = document.getElementById('lightSlider');
const noiseSlider = document.getElementById('noiseSlider');
const ventSlider = document.getElementById('ventSlider');
const screenSlider = document.getElementById('screenSlider');

const roomOverlay = document.getElementById('roomOverlay');
const roomVisual = document.getElementById('roomVisual');
const tempDisplay = document.getElementById('tempDisplay');
const noiseDisplay = document.getElementById('noiseDisplay');
const windowLight = document.getElementById('windowLight');

// Массивы для подписей
const ventLabels = ['Выключено', 'Слегка приоткрыто', 'Хорошо проветрено'];
const screenLabels = ['Выключены', 'В другой комнате', 'В спальне'];

// Обновление визуализации
function updateVisuals() {
  // Температура
  const temp = parseInt(tempSlider.value);
  document.getElementById('tempVal').innerText = temp + '°C';
  tempDisplay.innerText = temp + '°C';
  
  // Меняем цвет индикатора температуры (синий - холодно, красный - жарко)
  if (temp < 18) tempDisplay.style.color = '#00A8E6';
  else if (temp > 22) tempDisplay.style.color = '#ff6b8b';
  else tempDisplay.style.color = '#9b6dff';

  // Освещение
  const light = parseInt(lightSlider.value);
  document.getElementById('lightVal').innerText = light + '%';
  
  // Затемняем комнату (0 = максимальная тьма, 100 = свет)
  // Мы используем opacity для черного слоя: при 0% opacity = 1 (полная тьма)
  const darkness = 1 - (light / 100);
  roomOverlay.style.backgroundColor = `rgba(5, 5, 15, ${darkness * 0.9})`;
  
  // Окно светится, если освещение высокое
  if (light > 70) {
    windowLight.style.boxShadow = '0 0 40px rgba(255,255,255,0.6)';
    windowLight.style.background = 'linear-gradient(180deg, #e8e6ff, #b39dff)';
  } else if (light > 30) {
    windowLight.style.boxShadow = '0 0 20px rgba(255,255,255,0.3)';
    windowLight.style.background = 'linear-gradient(180deg, #6a3db5, #2a2a6a)';
  } else {
    windowLight.style.boxShadow = 'none';
    windowLight.style.background = '#0a0a1a';
  }

  // Шум
  const noise = parseInt(noiseSlider.value);
  document.getElementById('noiseVal').innerText = noise + ' дБ';
  
  const wave = document.querySelector('.noise-wave');
  if (noise < 30) {
    noiseDisplay.innerText = 'Тихо';
    noiseDisplay.style.color = '#9b6dff';
    wave.style.animationDuration = '2s';
    wave.style.opacity = '0.2';
  } else if (noise < 70) {
    noiseDisplay.innerText = 'Средний шум';
    noiseDisplay.style.color = '#ff6b8b';
    wave.style.animationDuration = '1s';
    wave.style.opacity = '0.5';
  } else {
    noiseDisplay.innerText = 'Громко';
    noiseDisplay.style.color = '#ff0000';
    wave.style.animationDuration = '0.3s';
    wave.style.opacity = '0.8';
  }

  // Проветривание
  const vent = parseInt(ventSlider.value);
  document.getElementById('ventVal').innerText = ventLabels[vent];

  // Экраны
  const screen = parseInt(screenSlider.value);
  document.getElementById('screenVal').innerText = screenLabels[screen];
}

// Привязка событий
[tempSlider, lightSlider, noiseSlider, ventSlider, screenSlider].forEach(slider => {
  slider.addEventListener('input', updateVisuals);
});

// Логика оценки
function evaluateSleep() {
  const temp = parseInt(tempSlider.value);
  const light = parseInt(lightSlider.value);
  const noise = parseInt(noiseSlider.value);
  const vent = parseInt(ventSlider.value);
  const screen = parseInt(screenSlider.value);

  let score = 100;
  const pros = [];
  const cons = [];
  let advice = '';

  // Температура
  if (temp >= 18 && temp <= 20) {
    pros.push('Идеальная температура для сна');
  } else if (temp < 18) {
    score -= 15;
    cons.push('Слишком холодно (может помешать заснуть)');
  } else if (temp > 22) {
    score -= 15;
    cons.push('Слишком жарко (нарушает глубокий сон)');
  }

  // Освещение
  if (light <= 10) {
    pros.push('Отличная темнота для выработки мелатонина');
  } else if (light <= 40) {
    score -= 10;
    cons.push('Приглушенный свет может мешать выработке мелатонина');
  } else {
    score -= 25;
    cons.push('Слишком ярко (мозг думает, что еще день)');
  }

  // Шум
  if (noise <= 30) {
    pros.push('Тишина способствует непрерывному сну');
  } else if (noise <= 60) {
    score -= 10;
    cons.push('Средний шум может вызывать микропробуждения');
  } else {
    score -= 20;
    cons.push('Громкий шум разрушает структуру сна');
  }

  // Проветривание
  if (vent === 2) {
    pros.push('Свежий воздух (низкий уровень CO2)');
  } else if (vent === 1) {
    score -= 5;
    cons.push('Недостаточное проветривание');
  } else {
    score -= 15;
    cons.push('Душно (высокий уровень CO2 вызывает усталость утром)');
  }

  // Экраны
  if (screen === 0) {
    pros.push('Отсутствие синего света перед сном');
  } else if (screen === 1) {
    score -= 5;
    cons.push('Устройства рядом могут отвлекать');
  } else {
    score -= 20;
    cons.push('Экраны в спальне подавляют мелатонин');
  }

  // Формируем рекомендации
  if (score < 60) {
    advice = 'Ваша спальня требует серьезной настройки. Начните с устранения света и шума, затем отрегулируйте температуру.';
  } else if (score < 85) {
    advice = 'Хорошая база! Обратите внимание на мелкие детали: проветривание и отсутствие гаджетов значительно улучшат сон.';
  } else {
    advice = 'Идеальные условия! Вы создали отличную среду для глубокого и восстанавливающего сна.';
  }

  // Отрисовка
  document.getElementById('scoreVal').innerText = Math.max(0, score);
  document.getElementById('prosList').innerHTML = pros.map(p => `<li>✅ ${p}</li>`).join('');
  document.getElementById('consList').innerHTML = cons.map(c => `<li>⚠️ ${c}</li>`).join('');
  document.getElementById('resultAdvice').innerText = advice;

  const block = document.getElementById('resultBlock');
  block.style.display = 'flex';
  
  // Меняем цвет круга в зависимости от оценки
  const scoreCircle = document.querySelector('.score-circle');
  if (score >= 85) scoreCircle.style.borderColor = '#9b6dff';
  else if (score >= 60) scoreCircle.style.borderColor = '#00A8E6';
  else scoreCircle.style.borderColor = '#ff6b8b';

  block.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Инициализация
updateVisuals();
</script>
</body>
</html>