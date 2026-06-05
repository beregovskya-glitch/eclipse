<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Галерея — ЭКЛИПС, премиум салон красоты</title>
<meta name="description" content="Галерея работ и интерьеров премиум салона красоты Эклипс. Атмосфера, мастерство и результаты наших специалистов.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
</head>
<body>

<header class="header">
  <div class="wrap header__inner">
    <a href="index.php" class="logo"><span class="logo__mark"></span>ЭКЛИПС</a>
    <nav class="nav">
      <a href="../index.php">Главная</a>
      <a href="../uslugi.php">Услуги</a>
      <a href="../o-nas.php">О салоне</a>
      <a href="../komanda.php">Команда</a>
      <a href="../galereya.php" class="active">Галерея</a>
      <a href="../kontakty.php">Контакты</a>
    </nav>
    <div class="header__cta">
      <a href="tel:+74951234567" class="header__phone">+7 (495) 123-45-67</a>
      <a href="../login.php" class="btn">Вход</a>
      <a href="../kontakty.php" class="btn">Записаться</a>
    </div>
    <button class="burger" aria-label="Меню"><span></span><span></span><span></span></button>
  </div>
</header>

<section class="pagehero">
  <div class="pagehero__bg"><img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=2000&q=80" alt="Галерея Эклипс"></div>
  <div class="wrap">
    <p class="crumbs" data-reveal><a href="index.php">Главная</a> &nbsp;/&nbsp; <span>Галерея</span></p>
    <h1 data-reveal data-delay="1">Галерея</h1>
    <p data-reveal data-delay="2">Атмосфера салона, мастерство наших специалистов и результаты, которыми мы гордимся.</p>
  </div>
</section>

<!-- ГАЛЕРЕЯ -->
<section class="section">
  <div class="wrap">
    <div class="gallery">
      <div class="gallery__item g-8 g-tall" data-reveal><img src="https://images.unsplash.com/photo-1633681926022-84c23e8cb2d6?auto=format&fit=crop&w=1200&q=80" alt="Интерьер салона"></div>
      <div class="gallery__item g-4" data-reveal data-delay="1"><img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=700&q=80" alt="Парикмахерский зал"></div>
      <div class="gallery__item g-4" data-reveal data-delay="2"><img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=700&q=80" alt="Мастер за работой"></div>
      <div class="gallery__item g-4" data-reveal><img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=700&q=80" alt="Маникюр"></div>
      <div class="gallery__item g-4" data-reveal data-delay="1"><img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=700&q=80" alt="Косметология"></div>
      <div class="gallery__item g-4" data-reveal data-delay="2"><img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=700&q=80" alt="SPA"></div>
      <div class="gallery__item g-6" data-reveal><img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=900&q=80" alt="Уход за волосами"></div>
      <div class="gallery__item g-6" data-reveal data-delay="1"><img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=900&q=80" alt="Интерьер зоны отдыха"></div>
      <div class="gallery__item g-4" data-reveal><img src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=700&q=80" alt="Массаж"></div>
      <div class="gallery__item g-4" data-reveal data-delay="1"><img src="https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=700&q=80" alt="Уход за лицом"></div>
      <div class="gallery__item g-4" data-reveal data-delay="2"><img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=700&q=80" alt="Стрижка"></div>
      <div class="gallery__item g-6" data-reveal><img src="https://images.unsplash.com/photo-1633681926035-ec1ac984418a?auto=format&fit=crop&w=900&q=80" alt="SPA-зона"></div>
      <div class="gallery__item g-6" data-reveal data-delay="1"><img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=900&q=80" alt="Рабочее место мастера"></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <div class="cta__bg"><img src="https://images.unsplash.com/photo-1633681926035-ec1ac984418a?auto=format&fit=crop&w=2000&q=80" alt="Записаться"></div>
  <div class="wrap" data-reveal>
    <span class="eyebrow center">Хотите так же?</span>
    <h2>Доверьтесь профессионалам</h2>
    <p>Запишитесь на визит и станьте героем нашей следующей фотографии.</p>
    <a href="kontakty.php" class="btn btn--solid">Записаться онлайн</a>
  </div>
</section>

<footer class="footer">
  <div class="wrap">
    <div class="footer__grid">
      <div class="footer__brand">
        <a href="index.php" class="logo"><span class="logo__mark"></span>ЭКЛИПС</a>
        <p>Премиум салон красоты в центре города. Парикмахерское искусство, косметология, SPA и уход для тех, кто ценит безупречность.</p>
        <div class="footer__social"><a href="#">IG</a><a href="#">TG</a><a href="#">VK</a><a href="#">WA</a></div>
      </div>
      <div><h4>Навигация</h4><ul class="footer__links"><li><a href="index.php">Главная</a></li><li><a href="uslugi.php">Услуги</a></li><li><a href="o-nas.php">О салоне</a></li><li><a href="komanda.php">Команда</a></li><li><a href="galereya.php">Галерея</a></li></ul></div>
      <div><h4>Услуги</h4><ul class="footer__links"><li><a href="uslugi.php">Парикмахерские</a></li><li><a href="uslugi.php">Косметология</a></li><li><a href="uslugi.php">SPA-ритуалы</a></li><li><a href="uslugi.php">Маникюр</a></li><li><a href="uslugi.php">Массаж</a></li></ul></div>
      <div class="footer__contacts"><h4>Контакты</h4><p>г. Москва, ул. Тверская, 12<br>Центральный район</p><p><a href="tel:+74951234567">+7 (495) 123-45-67</a></p><p><a href="mailto:hello@eclipse-salon.ru">hello@eclipse-salon.ru</a></p><p>Ежедневно 09:00 — 22:00</p></div>
    </div>
    <div class="footer__bottom">
      <span>© <span data-year>2025</span> Салон красоты «Эклипс». Все права защищены.</span>
      <span>Политика конфиденциальности · Публичная оферта</span>
    </div>
  </div>
</footer>

<script src="../main.js"></script>
</body>
</html>
