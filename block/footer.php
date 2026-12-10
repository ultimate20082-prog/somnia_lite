<div class="footer">
  <div>SOMNIA — наука сна простым языком © <?= date('Y') ?></div>
  <div class="footer_nav">
    <a href="index.php">Главная</a> ·
    <a href="articles.php">Статьи</a> ·
    <a href="topics.php">Темы</a> ·
    <a href="register.php">Регистрация</a>
  </div>
</div>

<!-- Контейнер для атмосферных частиц -->
<div class="immersive-particles" id="particles"></div>

<script>
// Ждем полной загрузки страницы
window.addEventListener('load', function() {
  const toggleBtn = document.getElementById('immersiveToggle');
  
  if (!toggleBtn) {
    console.error('Кнопка immersiveToggle не найдена на странице!');
    return;
  }

  const body = document.body;
  const icon = toggleBtn.querySelector('.icon');
  const particles = document.getElementById('particles');

  // Проверяем, включен ли режим в localStorage
  const isImmersive = localStorage.getItem('somnia_immersive') === 'true';
  
  if (isImmersive) {
    body.classList.add('immersive-mode');
    icon.innerText = '☀️';
  }

  // Вешаем обработчик клика
  toggleBtn.addEventListener('click', function(e) {
    e.preventDefault(); // Предотвращаем возможные переходы
    e.stopPropagation(); // Останавливаем всплытие события
    
    const isNowImmersive = body.classList.toggle('immersive-mode');
    localStorage.setItem('somnia_immersive', isNowImmersive);
    
    if (isNowImmersive) {
      icon.innerText = '☀️';
      if(particles) particles.style.opacity = '1';
    } else {
      icon.innerText = '🌙';
      if(particles) particles.style.opacity = '0';
    }
  });
});
</script>