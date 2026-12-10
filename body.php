<?php include 'block/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Тело во сне — SOMNIA</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php include 'block/header.php'; ?>
<div class="main_content">
  <div class="left_column"><?php include 'block/menu.php'; ?></div>
  
  <div class="center_column">
    <h1 class="page-title">Что происходит с организмом ночью?</h1>
    <p style="color:var(--muted); margin-bottom: 24px;">
      Нажмите на орган или систему на схеме, чтобы узнать, как они работают во время сна.
    </p>

    <div class="body-container">
      <!-- СХЕМА ТЕЛА (SVG) -->
      <div class="body-svg-wrapper">
        <svg viewBox="0 0 400 600" class="body-svg">
          <defs>
            <!-- Градиент для объема тела -->
            <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="rgba(155,109,255,0.15)" />
              <stop offset="100%" stop-color="rgba(42,42,106,0.05)" />
            </linearGradient>
            <!-- Градиент для свечения при наведении -->
            <filter id="neon-glow" x="-50%" y="-50%" width="200%" height="200%">
              <feGaussianBlur stdDeviation="6" result="blur" />
              <feComposite in="SourceGraphic" in2="blur" operator="over" />
            </filter>
            <radialGradient id="bgGlow" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="rgba(155,109,255,0.1)" />
              <stop offset="100%" stop-color="transparent" />
            </radialGradient>
          </defs>
          
          <circle cx="200" cy="300" r="280" fill="url(#bgGlow)" />

          <!-- СИЛУЭТ ЧЕЛОВЕКА (Кривые Безье для анатомичности) -->
          <g fill="url(#bodyGrad)" stroke="rgba(155,109,255,0.4)" stroke-width="1.5">
            <!-- Голова -->
            <path d="M 200 50 C 240 50 250 90 250 120 C 250 150 220 160 200 160 C 180 160 150 150 150 120 C 150 90 160 50 200 50 Z" />
            <!-- Шея и плечи -->
            <path d="M 180 160 L 170 190 L 100 210 C 80 220 70 250 80 280 L 100 350 L 120 340 L 120 270 L 160 250 L 160 400 L 240 400 L 240 250 L 280 270 L 280 340 L 300 350 L 320 280 C 330 250 320 220 300 210 L 230 190 L 220 160 Z" />
            <!-- Левая нога -->
            <path d="M 160 400 L 150 550 C 145 570 155 580 170 570 L 180 520 L 185 400 Z" />
            <!-- Правая нога -->
            <path d="M 240 400 L 250 550 C 255 570 245 580 230 570 L 220 520 L 215 400 Z" />
          </g>

          <!-- ИНТЕРАКТИВНЫЕ ЗОНЫ -->
          
          <!-- Мозг -->
          <g class="body-part" id="part-brain" onclick="showInfo('brain')">
            <path d="M 180 80 C 170 80 170 100 180 110 C 190 120 210 120 220 110 C 230 100 230 80 220 80 C 210 70 190 70 180 80 Z" fill="rgba(155,109,255,0.4)" stroke="var(--accent)" stroke-width="2" filter="url(#neon-glow)"/>
            <text x="200" y="100" text-anchor="middle" fill="#fff" font-size="11" font-weight="bold" pointer-events="none">Мозг</text>
          </g>

          <!-- Легкие -->
          <g class="body-part" id="part-lungs" onclick="showInfo('lungs')">
            <path d="M 170 180 C 140 180 140 230 160 240 C 175 245 180 220 180 200 Z" fill="rgba(0,168,230,0.3)" stroke="#00A8E6" stroke-width="2" filter="url(#neon-glow)"/>
            <path d="M 230 180 C 260 180 260 230 240 240 C 225 245 220 220 220 200 Z" fill="rgba(0,168,230,0.3)" stroke="#00A8E6" stroke-width="2" filter="url(#neon-glow)"/>
            <text x="200" y="215" text-anchor="middle" fill="#00A8E6" font-size="10" pointer-events="none">Легкие</text>
          </g>

          <!-- Сердце -->
          <g class="body-part" id="part-heart" onclick="showInfo('heart')">
            <path d="M 195 230 C 195 220 205 220 205 230 C 205 220 215 220 215 230 C 215 250 205 260 205 270 C 205 260 195 250 195 230 Z" fill="rgba(255,107,139,0.4)" stroke="#ff6b8b" stroke-width="2" filter="url(#neon-glow)"/>
            <text x="205" y="285" text-anchor="middle" fill="#ff6b8b" font-size="10" font-weight="bold" pointer-events="none">Сердце</text>
          </g>

          <!-- Эндокринная система (Почки) -->
          <g class="body-part" id="part-endocrine" onclick="showInfo('endocrine')">
            <path d="M 160 290 Q 150 300 155 320 Q 165 330 170 310 Q 175 290 160 290 Z" fill="rgba(106,61,181,0.4)" stroke="#9b6dff" stroke-width="1.5" filter="url(#neon-glow)"/>
            <path d="M 240 290 Q 250 300 245 320 Q 235 330 230 310 Q 225 290 240 290 Z" fill="rgba(106,61,181,0.4)" stroke="#9b6dff" stroke-width="1.5" filter="url(#neon-glow)"/>
            <text x="200" y="350" text-anchor="middle" fill="#9b6dff" font-size="10" pointer-events="none">Почки</text>
          </g>

          <!-- Иммунная система (Лимфоузлы) -->
          <g class="body-part" id="part-immune" onclick="showInfo('immune')">
            <circle cx="175" cy="260" r="5" fill="#b39dff" filter="url(#neon-glow)"/>
            <circle cx="225" cy="260" r="5" fill="#b39dff" filter="url(#neon-glow)"/>
            <circle cx="180" cy="370" r="6" fill="#b39dff" filter="url(#neon-glow)"/>
            <circle cx="220" cy="370" r="6" fill="#b39dff" filter="url(#neon-glow)"/>
            <text x="200" y="390" text-anchor="middle" fill="#b39dff" font-size="10" pointer-events="none">Иммунитет</text>
          </g>

          <!-- Мышцы (Руки/Ноги) -->
          <g class="body-part" id="part-muscles" onclick="showInfo('muscles')">
            <path d="M 110 240 L 120 330" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="12" stroke-linecap="round" filter="url(#neon-glow)"/>
            <path d="M 290 240 L 280 330" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="12" stroke-linecap="round" filter="url(#neon-glow)"/>
            <text x="100" y="350" text-anchor="middle" fill="#fff" font-size="10" pointer-events="none">Мышцы</text>
          </g>

        </svg>
      </div>

      <!-- КАРТОЧКА ИНФОРМАЦИИ -->
      <div class="body-info-panel" id="infoPanel">
        <div class="body-info-placeholder" id="placeholder">
          <div class="icon">👆</div>
          <p>Выберите орган на схеме, чтобы увидеть, что с ним происходит во сне.</p>
        </div>
        
        <div class="body-info-content" id="infoContent" style="display:none;">
          <div class="info-header">
            <h3 id="infoTitle"></h3>
            <span class="tag" id="infoTag"></span>
          </div>
          
          <div class="info-section">
            <h4>Что происходит во сне?</h4>
            <p id="infoWhat"></p>
          </div>
          
          <div class="info-section">
            <h4>Функция процессов</h4>
            <p id="infoFunc"></p>
          </div>
          
          <div class="info-section">
            <h4>Почему это важно?</h4>
            <p id="infoWhy"></p>
          </div>

          <div class="fact-box">
            <span class="fact-icon">💡</span>
            <p id="infoFact"></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="right_column"><?php include 'block/auth.php'; ?></div>
</div>
<?php include 'block/footer.php'; ?>

<script>
const bodyData = {
  brain: {
    title: "Мозг",
    tag: "Нервная система",
    what: "Мозг не выключается, а переходит в режим обработки информации. Активизируются процессы консолидации памяти и очистки от токсинов (глимфатическая система).",
    func: "Переработка дневного опыта, перенос информации из кратковременной памяти в долговременную, эмоциональная регуляция.",
    why: "Без качественного сна мозг не может нормально запоминать новое и контролировать эмоции. Очистка от токсинов предотвращает нейродегенеративные процессы.",
    fact: "Во время сна мозг работает не меньше, а иногда и активнее, чем днем. Глимфатическая система вымывает метаболические отходы, включая бета-амилоид."
  },
  heart: {
    title: "Сердце",
    tag: "Сердечно-сосудистая система",
    what: "Частота сердечных сокращений снижается, артериальное давление падает. В глубоком сне (N3) происходит максимальное замедление пульса.",
    func: "Снижение нагрузки на сердечно-сосудистую систему, восстановление сосудистого тонуса.",
    why: "Хронический недосып повышает риск гипертонии и сердечно-сосудистых заболеваний. Ночное снижение давления — важный фактор отдыха сердца.",
    fact: "Ночью частота сердечных сокращений может снижаться до 40-50 ударов в минуту, особенно во время глубокого сна."
  },
  lungs: {
    title: "Лёгкие",
    tag: "Дыхательная система",
    what: "Дыхание становится ровным и глубоким. В фазах NREM оно стабилизируется, а в REM может становиться более частым и нерегулярным.",
    func: "Поддержание газообмена, насыщение крови кислородом в условиях замедленного метаболизма.",
    why: "Стабильное дыхание предотвращает гипоксию тканей и позволяет организму полноценно восстанавливаться.",
    fact: "Во время REM-сна дыхание может быть неравномерным. Это нормально, но при апноэ сна такие паузы могут быть опасны."
  },
  muscles: {
    title: "Мышцы",
    tag: "Опорно-двигательная система",
    what: "В фазе NREM мышцы расслабляются, но сохраняют тонус. В фазе REM наступает мышечная атония — временный паралич скелетных мышц.",
    func: "Атония защищает от физического воспроизведения движений из сновидений (предотвращает травмы).",
    why: "Расслабление мышц позволяет им восстанавливаться. Атония — это эволюционный защитный механизм.",
    fact: "В фазе REM мы теряем способность произвольно двигаться. Это защищает нас от того, чтобы мы не бегали во сне."
  },
  immune: {
    title: "Иммунная система",
    tag: "Защитные силы",
    what: "Активизируется выработка цитокинов и Т-клеток. Иммунная система активно борется с патогенами и запоминает их.",
    func: "Укрепление иммунного ответа, подготовка организма к защите от инфекций.",
    why: "Люди, которые мало спят, чаще болеют. Сон — ключевой фактор восстановления иммунной защиты.",
    fact: "Исследования показывают, что после вакцинации люди, которые хорошо спят, вырабатывают больше антител."
  },
  endocrine: {
    title: "Эндокринная система",
    tag: "Гормональная система",
    what: "Вырабатывается гормон роста (соматотропин), регулируется уровень кортизола (стресса), изменяется секреция лептина и грелина (аппетита).",
    func: "Восстановление тканей, рост, регуляция метаболизма и уровня сахара в крови.",
    why: "Нарушение сна приводит к гормональному дисбалансу, повышению аппетита и риску набора веса и диабета.",
    fact: "Большая часть гормона роста вырабатывается именно в глубоком сне (N3). Поэтому недосып замедляет восстановление тканей."
  }
};

function showInfo(partId) {
  const data = bodyData[partId];
  if (!data) return;

  document.querySelectorAll('.body-part').forEach(el => el.classList.remove('active'));
  document.getElementById('part-' + partId).classList.add('active');

  document.getElementById('placeholder').style.display = 'none';
  document.getElementById('infoContent').style.display = 'block';

  document.getElementById('infoTitle').innerText = data.title;
  document.getElementById('infoTag').innerText = data.tag;
  document.getElementById('infoWhat').innerText = data.what;
  document.getElementById('infoFunc').innerText = data.func;
  document.getElementById('infoWhy').innerText = data.why;
  document.getElementById('infoFact').innerText = data.fact;

  const panel = document.getElementById('infoContent');
  panel.classList.remove('animate');
  void panel.offsetWidth;
  panel.classList.add('animate');
}
</script>
</body>
</html>