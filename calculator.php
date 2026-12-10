<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Калькулятор сна — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Калькулятор сна</h1>
    <p style="color:var(--muted); margin-bottom: 24px;">
      Инструмент для примерного расчета времени сна на основе средней продолжительности циклов. 
      <em>Это ориентировочная модель, а не медицинский прогноз.</em>
    </p>

    <!-- КАЛЬКУЛЯТОР -->
    <div class="calc-container">
      <div class="calc-tabs">
        <button class="calc-tab active" onclick="setMode('wake', event)">Когда лечь спать?</button>
        <button class="calc-tab" onclick="setMode('sleep', event)">Когда проснуться?</button>
      </div>

      <div class="calc-inputs">
        <div class="input-group">
          <label id="timeLabel">Желаемое время пробуждения:</label>
          <input type="time" id="timeInput" value="07:00">
        </div>
        <div class="input-group">
          <label>Время на засыпание (мин):</label>
          <input type="number" id="fallAsleepInput" value="15" min="0" max="60">
        </div>
        <button class="btn" onclick="calculate()">Рассчитать</button>
      </div>

      <div class="calc-disclaimer">
        <strong>Важно:</strong> Цикл сна — это не строгие 90 минут. Его продолжительность меняется в течение ночи и у разных людей. 
        Пробуждение в конце цикла может облегчить подъем, но <strong>общая продолжительность сна важнее</strong>, чем попытка точно попасть в границу 90 минут.
      </div>
    </div>

    <!-- РЕЗУЛЬТАТЫ -->
    <div id="resultsContainer" style="display: none;">
      <h2 class="section-title">Рекомендуемые варианты</h2>
      <div class="calc-results" id="resultsGrid">
        <!-- Карточки результатов -->
      </div>

      <div class="timeline-wrapper">
        <h3>Примерная структура сна</h3>
        <div class="timeline">
          <div class="timeline-start" id="timelineStart">23:00</div>
          <div class="timeline-blocks" id="timelineBlocks">
            <!-- Блоки циклов -->
          </div>
          <div class="timeline-end" id="timelineEnd">07:00</div>
        </div>
        <div class="timeline-legend">
          <span><i class="dot n1"></i> Засыпание</span>
          <span><i class="dot n3"></i> Глубокий сон</span>
          <span><i class="dot rem"></i> REM</span>
        </div>
      </div>
    </div>

    <!-- БЛОК СОВЕТОВ -->
    <div class="tips-section">
      <h2 class="section-title">Советы и лайфхаки</h2>
      
      <div class="tips-grid">
        <div class="tip-card">
          <div class="tip-icon">🌙</div>
          <h3>Как выспаться качественно?</h3>
          <ul>
            <li><strong>Режим:</strong> Ложитесь и вставайте в одно и то же время, даже по выходным. Это стабилизирует циркадные ритмы.</li>
            <li><strong>Темнота:</strong> За час до сна приглушите свет и уберите экраны (синий свет блокирует мелатонин).</li>
            <li><strong>Температура:</strong> В спальне должно быть прохладно (около 18–20°C).</li>
            <li><strong>Кофеин:</strong> Не пейте кофе за 6 часов до сна. Период полувыведения кофеина — 5–6 часов.</li>
          </ul>
        </div>

        <div class="tip-card">
          <div class="tip-icon">⏳</div>
          <h3>Спать хочется, а времени крайне мало?</h3>
          <ul>
            <li><strong>Циклы:</strong> Если у вас есть всего 3-4 часа, попробуйте поспать так, чтобы проснуться в конце цикла (например, 4,5 часа = 3 цикла). Воспользуйтесь калькулятором выше!</li>
            <li><strong>Без будильника:</strong> Если спите меньше 90 минут, лучше не ставить будильник и дать организму проснуться самому в поверхностной фазе.</li>
            <li><strong>Кофе перед сном:</strong> Выпейте чашку кофе прямо перед коротким сном (15-20 минут). Пока вы спите, кофеин усвоится, и вы проснетесь бодрым (метод «кофе-нап»).</li>
          </ul>
        </div>

        <div class="tip-card">
          <div class="tip-icon">⚡️</div>
          <h3>Что делать, если спать нельзя (экзамен, работа)?</h3>
          <ul>
            <li><strong>Холодная вода:</strong> Умойтесь ледяной водой. Это активирует симпатическую нервную систему.</li>
            <li><strong>Свет:</strong> Включите максимально яркий свет. Мозг поймет, что сейчас день.</li>
            <li><strong>Движение:</strong> Не сидите на месте. Пройдитесь, сделайте 10 приседаний или потянитесь.</li>
            <li><strong>Жевание:</strong> Жвачка или хрустящие овощи (морковь, яблоко) помогают взбодриться за счет стимуляции челюстных мышц.</li>
            <li><strong>Кратковременный сон:</strong> Если есть 15 минут — поспите. Это лучше, чем ничего.</li>
          </ul>
        </div>

        <div class="tip-card">
          <div class="tip-icon">🛌</div>
          <h3>Если вы все-таки легли спать (передышка)</h3>
          <ul>
            <li><strong>Не думайте о времени:</strong> Если легли на 20 минут, не смотрите на часы. Паника и мысль «надо скорее уснуть» только мешают.</li>
            <li><strong>Сбросьте напряжение:</strong> Расслабьте мышцы по очереди: начиная с пальцев ног и заканчивая лицом.</li>
            <li><strong>Дыхание 4-7-8:</strong> Вдох на 4 счета, задержка на 7, выдох на 8. Замедляет пульс.</li>
            <li><strong>Позиция:</strong> Если вы лежите и не можете уснуть 20 минут, встаньте и займитесь скучным делом при тусклом свете. Вернитесь в кровать, только когда почувствуете сонливость (правило 20 минут).</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<script>
let currentMode = 'wake';

function setMode(mode, event) {
  currentMode = mode;
  document.querySelectorAll('.calc-tab').forEach(btn => btn.classList.remove('active'));
  if (event) event.target.classList.add('active');
  
  const label = document.getElementById('timeLabel');
  const input = document.getElementById('timeInput');
  
  if (mode === 'wake') {
    label.innerText = 'Желаемое время пробуждения:';
    input.value = '07:00';
  } else {
    label.innerText = 'Планируемое время отхода ко сну:';
    input.value = '23:00';
  }
  document.getElementById('resultsContainer').style.display = 'none';
}

function timeToMinutes(timeStr) {
  const [h, m] = timeStr.split(':').map(Number);
  return h * 60 + m;
}

function minutesToTime(minutes) {
  let h = Math.floor(minutes / 60) % 24;
  let m = minutes % 60;
  if (h < 0) h += 24;
  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

function calculate() {
  const timeInput = document.getElementById('timeInput').value;
  const fallAsleep = parseInt(document.getElementById('fallAsleepInput').value) || 0;
  
  if (!timeInput) return;

  const baseMinutes = timeToMinutes(timeInput);
  const cycleLength = 90;
  const results = [];
  const cyclesToCalculate = [4, 5, 6];

  if (currentMode === 'wake') {
    cyclesToCalculate.forEach(cycles => {
      const totalSleepMinutes = (cycles * cycleLength) + fallAsleep;
      let sleepTimeMinutes = baseMinutes - totalSleepMinutes;
      while (sleepTimeMinutes < 0) sleepTimeMinutes += 1440;
      
      results.push({
        cycles: cycles,
        time: minutesToTime(sleepTimeMinutes),
        duration: totalSleepMinutes,
        durationStr: `${Math.floor(totalSleepMinutes / 60)} ч ${totalSleepMinutes % 60} мин`,
        isBest: cycles === 5 || cycles === 6
      });
    });
    results.sort((a, b) => b.cycles - a.cycles);
  } else {
    cyclesToCalculate.forEach(cycles => {
      const totalSleepMinutes = (cycles * cycleLength) + fallAsleep;
      let wakeTimeMinutes = baseMinutes + totalSleepMinutes;
      if (wakeTimeMinutes >= 1440) wakeTimeMinutes -= 1440;
      
      results.push({
        cycles: cycles,
        time: minutesToTime(wakeTimeMinutes),
        duration: totalSleepMinutes,
        durationStr: `${Math.floor(totalSleepMinutes / 60)} ч ${totalSleepMinutes % 60} мин`,
        isBest: cycles === 5 || cycles === 6
      });
    });
    results.sort((a, b) => a.cycles - b.cycles);
  }

  renderResults(results);
  document.getElementById('resultsContainer').style.display = 'block';
}

function renderResults(results) {
  const grid = document.getElementById('resultsGrid');
  grid.innerHTML = '';

  results.forEach(res => {
    const card = document.createElement('div');
    card.className = `calc-result-card ${res.isBest ? 'best' : ''}`;
    card.innerHTML = `
      <div class="res-time">${res.time}</div>
      <div class="res-cycles">${res.cycles} циклов</div>
      <div class="res-duration">Сон: ${res.durationStr}</div>
      <div class="res-desc">${res.isBest ? 'Рекомендуемый вариант' : 'Меньше или больше обычного'}</div>
    `;
    grid.appendChild(card);
  });

  const bestRes = results.find(r => r.cycles === 5) || results[0];
  updateTimeline(bestRes);
}

function updateTimeline(res) {
  const fallAsleep = parseInt(document.getElementById('fallAsleepInput').value) || 0;
  const timeInput = document.getElementById('timeInput').value;
  const baseMinutes = timeToMinutes(timeInput);

  let startTime, endTime;
  if (currentMode === 'wake') {
    endTime = baseMinutes;
    startTime = baseMinutes - res.duration;
    while (startTime < 0) startTime += 1440;
  } else {
    startTime = baseMinutes;
    endTime = baseMinutes + res.duration;
    if (endTime >= 1440) endTime -= 1440;
  }

  document.getElementById('timelineStart').innerText = minutesToTime(startTime);
  document.getElementById('timelineEnd').innerText = minutesToTime(endTime);

  const blocksContainer = document.getElementById('timelineBlocks');
  blocksContainer.innerHTML = '';

  const fallBlock = document.createElement('div');
  fallBlock.className = 'tl-block fall';
  fallBlock.style.width = `${(fallAsleep / res.duration) * 100}%`;
  fallBlock.title = 'Засыпание';
  blocksContainer.appendChild(fallBlock);

  const totalCycleTime = res.duration - fallAsleep;
  const timePerCycle = totalCycleTime / res.cycles;

  for (let i = 0; i < res.cycles; i++) {
    const cycleDiv = document.createElement('div');
    cycleDiv.className = 'tl-cycle';
    cycleDiv.style.width = `${(timePerCycle / res.duration) * 100}%`;
    
    const isLateNight = i >= Math.floor(res.cycles / 2);
    const n3Width = isLateNight ? 20 : 50;
    const remWidth = isLateNight ? 40 : 15;
    const n2Width = 100 - n3Width - remWidth;

    cycleDiv.innerHTML = `
      <div class="tl-block n2" style="width:${n2Width}%"></div>
      <div class="tl-block n3" style="width:${n3Width}%"></div>
      <div class="tl-block rem" style="width:${remWidth}%"></div>
    `;
    blocksContainer.appendChild(cycleDiv);
  }
}
</script>
</body>
</html>