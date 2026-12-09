CREATE DATABASE IF NOT EXISTS somnia DEFAULT CHARACTER SET utf8mb4;
USE somnia;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  slug VARCHAR(80) NOT NULL UNIQUE,
  description TEXT
);

CREATE TABLE articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  category_id INT NOT NULL,
  excerpt TEXT,
  body LONGTEXT,
  cover VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  article_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_fav (user_id, article_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);

INSERT INTO categories (name, slug, description) VALUES
('Наука сна', 'nauka-sna', 'Механизмы, фазы, нейробиология'),
('Сновидения', 'snovideniya', 'Что наука знает о снах'),
('Явления', 'yavleniya', 'Паралич, осознанные сны, лунатизм'),
('Советы', 'sovety', 'Как улучшить сон');

INSERT INTO articles (title, slug, category_id, excerpt, body, cover) VALUES
('Что такое фазы сна и почему они важны','fazy-sna',1,
 'Мозг не выключается ночью — он проходит несколько циклов, каждый из которых важен.',
 '<h2>Медленный сон</h2><p>Восстановление тела и памяти.</p><h2>REM</h2><p>Обработка эмоций.</p><ul><li>Циклы ~90 минут</li><li>4–6 циклов за ночь</li></ul>',
 'img/cover1.jpg'),
('Зачем нам снятся сны','zachem-snyatsya-sny',2,
 'Современная наука не даёт одного ответа, но у сновидений есть подтверждённые функции.',
 '<h2>Гипотезы</h2><p>Консолидация памяти, эмоциональная регуляция.</p>',
 'img/cover2.jpg'),
('Сонный паралич','sonny-paralich',3,
 'Почему мы не можем пошевелиться при пробуждении и как с этим справляться.',
 '<h2>Механизм</h2><p>Атония мышц сохраняется после пробуждения сознания.</p><h2>Что делать</h2><ul><li>Не паниковать</li><li>Сфокусироваться на дыхании</li></ul>',
 'img/cover3.jpg');