<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Биологические часы — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Биологические часы</h1>
    <p style="color:var(--muted); margin-bottom: 24px;">
      Интерактивная модель суточных (циркадных) ритмов. 
      <em>Обратите внимание: это обобщенная схема. Ваши индивидуальные ритмы (хронотип «сова» или «жаворонок») могут сдвигать эти процессы на несколько часов.</em>
    </p>

    <!-- ИНТЕРАКТИВНЫЙ БЛОК -->
    <div class="circadian-wrapper">
      
      <!-- Левая часть: Круговая шкала -->
      <div class="clock-container">
        <svg class="clock-svg" viewBox="0 0 300 300">
          <!-- Фон циферблата -->
          <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="20"/>
          
          <!-- Секторы дня (условные) -->
          <!-- Ночь (00:00 - 06:00) -->
          <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(0,168,230,0.2)" stroke-width="20" stroke-dasharray="0 880" stroke-dashoffset="220"/>
          <!-- Утро (06:00 - 12:00) -->
          <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(155,109,255,0.1)" stroke-width="20" stroke-dasharray="220 880" stroke-dashoffset="660"/>
          <!-- День (12:00 - 18:00) -->
          <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="20" stroke-dasharray="220 880" stroke-dashoffset="440"/>
          <!-- Вечер (18:00 - 24:00) -->
          <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(106,61,181,0.3)" stroke-width="20" stroke-dasharray="220 880" stroke-dashoffset="220"/>

          <!-- Активный индикатор -->
          <circle id="timeIndicator" cx="150" cy="150" r="140" fill="none" stroke="var(--accent)" stroke-width="4" stroke-dasharray="10 870" stroke-dashoffset="0" style="transition: stroke-dashoffset 0.3s ease; filter: drop-shadow(0 0 8px var(--accent)); transform-origin: center; transform: rotate(-90deg);"/>
          
          <!-- Метки времени -->
          <text x="150" y="30" class="clock-text">00:00</text>
          <text x="270" y="155" class="clock-text">06:00</text>
          <text x="150" y="280" class="clock-text">12:00</text>
          <text x="30" y="155" class="clock-text">18:00</text>
        </svg>
        <div class="clock-center">
          <div id="displayTime">12:00</div>
          <div id="displayPeriod">День</div>
        </div>
      </div>

      <!-- Правая часть: Карточка с информацией -->
      <div class="circadian-info" id="infoCard">
        <div class="info-header">
          <h3 id="infoTitle">Активность</h3>
          <span class="badge" id="infoBadge">День</span>
        </div>
        
        <div class="progress-bar-container">
          <label>Уровень мелатонина (гормон сна)</label>
          <div class="progress-bg"><div id="melatoninBar" class="progress-fill melatonin"></div></div>
        </div>
        
        <div class="progress-bar-container">
          <label>Температура тела</label>
          <div class="progress-bg"><div id="tempBar" class="progress-fill temp"></div></div>
        </div>

        <div class="progress-bar-container">
          <label>Уровень бодрости</label>
          <div class="progress-bg"><div id="energyBar" class="progress-fill energy"></div></div>
        </div>

        <div class="info-text">
          <p id="infoDesc"></p>
        </div>
      </div>
    </div>

    <!-- УПРАВЛЕНИЕ -->
    <div class="circadian-controls">
      <button class="btn" id="playBtn" onclick="togglePlay()">▶ Воспроизвести сутки</button>
      
      <!-- Таймлайн-слайдер для удобства -->
      <input type="range" id="timeSlider" min="0" max="1439" value="720" class="time-slider">
    </div>

  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<script>
// База данных циркадных ритмов (обобщенная)
// t - время в минутах от 00:00 (0 - 1440)
const circadianData = [
  // Ночь (00:00 - 05:00)
  { t: 0, title: "Глубокий ночной сон", period: "Ночь", melatonin: 85, temp: 36.2, tempPct: 20, energy: 10, 
    desc: "В это время вырабатывается максимальное количество мелатонина. Температура тела снижена, организм восстанавливает силы, идет активная выработка гормона роста." },
  { t: 180, title: "Самый крепкий сон", period: "Ночь", melatonin: 95, temp: 36.0, tempPct: 10, energy: 5, 
    desc: "Около 03:00 организм находится на пике восстановления (самая низкая температура тела). Любое пробуждение в это время ощущается как самое тяжелое." },
  
  // Утро (06:00 - 11:00)
  { t: 360, title: "Пробуждение", period: "Утро", melatonin: 30, temp: 36.5, tempPct: 40, energy: 60, 
    desc: "Выработка мелатонина падает, начинает расти уровень кортизола. Температура тела повышается, давление растет." },
  { t: 480, title: "Пик активности", period: "Утро", melatonin: 5, temp: 37.0, tempPct: 80, energy: 95, 
    desc: "Около 08:00 - лучшее время для сложной умственной работы. Мозг полностью проснулся, а пищеварительная система готова к завтраку." },
  
  // День (12:00 - 17:00)
  { t: 720, title: "Полдень", period: "День", melatonin: 0, temp: 37.2, tempPct: 100, energy: 80, 
    desc: "Температура тела достигает максимума. После плотного обеда может наступить легкая сонливость — это нормально." },
  { t: 900, title: "Послеобеденный спад", period: "День", melatonin: 0, temp: 37.1, tempPct: 90, energy: 65, 
    desc: "Около 15:00 - 16:00 многие чувствуют упадок сил. Физическая работоспособность в это время достигает пика, но умственная активность падает." },
  
  // Вечер (18:00 - 23:00)
  { t: 1080, title: "Вечер", period: "Вечер", melatonin: 15, temp: 36.8, tempPct: 70, energy: 50, 
    desc: "Начинает темнеть. В крови повышается уровень мелатонина, готовя организм ко сну. Температура тела начинает снижаться." },
  { t: 1260, title: "Подготовка ко сну", period: "Вечер", melatonin: 60, temp: 36.5, tempPct: 40, energy: 20, 
    desc: "Около 21:00 организм начинает замедляться. Пищеварительная система работает хуже, поэтому тяжелая еда на ночь — плохая идея." },
];

// Вспомогательные функции
function getDataForTime(minutes) {
  let closest = circadianData[0];
  for (let i = 0; i < circadianData.length; i++) {
    if (circadianData[i].t <= minutes) {
      closest = circadianData[i];
    } else {
      break;
    }
  }
  return closest;
}

// Обновление интерфейса
function updateUI(minutes) {
  // Форматируем время
  const h = Math.floor(minutes / 60);
  const m = minutes % 60;
  const timeStr = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
  
  document.getElementById('displayTime').innerText = timeStr;
  document.getElementById('timeSlider').value = minutes;

  // Получаем данные
  const data = getDataForTime(minutes);
  
  // Обновляем карточку
  document.getElementById('infoTitle').innerText = data.title;
  document.getElementById('infoDesc').innerText = data.desc;
  document.getElementById('infoBadge').innerText = data.period;
  document.getElementById('displayPeriod').innerText = data.period;

  // Обновляем полоски и добавляем текст с процентами
  document.getElementById('melatoninBar').style.width = data.melatonin + '%';
  document.getElementById('melatoninBar').innerHTML = `<span class="bar-val">${data.melatonin}%</span>`;
  
  // Для температуры используем ширину tempPct (чтобы шкала красиво росла), а показываем градусы
  document.getElementById('tempBar').style.width = data.tempPct + '%';
  document.getElementById('tempBar').innerHTML = `<span class="bar-val">${data.temp}°C</span>`;
  
  document.getElementById('energyBar').style.width = data.energy + '%';
  document.getElementById('energyBar').innerHTML = `<span class="bar-val">${data.energy}%</span>`;

  // Меняем цвет бейджа в зависимости от времени суток
  const badge = document.getElementById('infoBadge');
  if (data.period === 'Ночь') badge.style.background = 'rgba(0,168,230,0.2)', badge.style.color = '#00A8E6';
  else if (data.period === 'Утро') badge.style.background = 'rgba(255,107,139,0.2)', badge.style.color = '#ff6b8b';
  else if (data.period === 'День') badge.style.background = 'rgba(255,255,255,0.1)', badge.style.color = '#fff';
  else badge.style.background = 'rgba(106,61,181,0.3)', badge.style.color = '#9b6dff';

  // Вращаем индикатор на часах
  const indicator = document.getElementById('timeIndicator');
  // stroke-dashoffset: 0 = 0 градусов (сверху), 1 круг = 880
  // Нам нужно сдвинуть на нужный процент от 880
  const offset = 880 - ((minutes / 1440) * 880);
  indicator.style.strokeDashoffset = offset;
}

// Логика слайдера
document.getElementById('timeSlider').addEventListener('input', (e) => {
  if (isPlaying) togglePlay(); // Останавливаем воспроизведение при ручном скролле
  updateUI(parseInt(e.target.value));
});

// Воспроизведение
let isPlaying = false;
let playInterval;
let currentTime = 720; // Старт с 12:00

function togglePlay() {
  isPlaying = !isPlaying;
  const btn = document.getElementById('playBtn');
  
  if (isPlaying) {
    btn.innerText = '⏸ Пауза';
    btn.classList.add('active');
    playInterval = setInterval(() => {
      currentTime += 1; // Скорость: 10 минут за тик
      if (currentTime >= 1440) currentTime = 0;
      updateUI(currentTime);
    }, 30); // 50мс = 20 тиков в секунду (быстро, но плавно)
  } else {
    btn.innerText = '▶ Воспроизвести сутки';
    btn.classList.remove('active');
    clearInterval(playInterval);
  }
}

// Инициализация при загрузке
window.onload = () => {
  updateUI(720); // Старт на 12:00
  // Начальное положение индикатора
  document.getElementById('timeIndicator').style.strokeDashoffset = 880 - ((720 / 1440) * 880);
};
</script>
</body>
</html>