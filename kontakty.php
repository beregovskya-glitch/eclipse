<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Контакты и онлайн-запись — ЭКЛИПС, премиум салон красоты</title>
<meta name="description" content="Запишитесь онлайн в премиум салон красоты Эклипс. Адрес, телефон, часы работы и форма онлайн-записи. Центр города, ежедневно 09:00–22:00.">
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
      <a href="index.php">Главная</a>
      <a href="uslugi.php">Услуги</a>
      <a href="o-nas.php">О салоне</a>
      <a href="komanda.php">Команда</a>
      <a href="galereya.php">Галерея</a>
      <a href="kontakty.php" class="active">Контакты</a>
    </nav>
    <div class="header__cta">
      <a href="tel:+74951234567" class="header__phone">+7 (495) 123-45-67</a>
      <a href="login.php" class="btn">Вход</a>
      <a href="kontakty.php" class="btn">Записаться</a>
    </div>
    <button class="burger" aria-label="Меню"><span></span><span></span><span></span></button>
  </div>
</header>

<section class="pagehero">
  <div class="pagehero__bg"><img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=2000&q=80" alt="Контакты Эклипс"></div>
  <div class="wrap">
    <p class="crumbs" data-reveal><a href="index.php">Главная</a> &nbsp;/&nbsp; <span>Контакты</span></p>
    <h1 data-reveal data-delay="1">Запись и контакты</h1>
    <p data-reveal data-delay="2">Запишитесь онлайн за пару минут — администратор перезвонит для подтверждения визита в течение 15 минут.</p>
  </div>
</section>

<!-- ЗАПИСЬ -->
<section class="section" id="zapis">
  <div class="wrap book">
    <div class="book__info" data-reveal>
      <span class="eyebrow">Свяжитесь с нами</span>
      <h2>Мы всегда на связи</h2>
      <p>Выберите удобный способ записи: заполните форму, позвоните или напишите в мессенджер. Мы поможем подобрать услугу и мастера.</p>

      <div style="margin-top:36px">
        <div class="contact-line"><span class="contact-line__ico">✦</span><div><b>Адрес</b><span>г. Москва, ул. Тверская, 12, Центральный район</span></div></div>
        <div class="contact-line"><span class="contact-line__ico">✆</span><div><b><a href="tel:+74951234567">+7 (495) 123-45-67</a></b><span>Ежедневно с 09:00 до 22:00</span></div></div>
        <div class="contact-line"><span class="contact-line__ico">✉</span><div><b><a href="mailto:hello@eclipse-salon.ru">hello@eclipse-salon.ru</a></b><span>Для общих вопросов и сотрудничества</span></div></div>
        <div class="contact-line"><span class="contact-line__ico">◷</span><div><b>Часы работы</b><span>Понедельник – Воскресенье: 09:00 — 22:00</span></div></div>
      </div>

      <div class="footer__social" style="margin-top:30px">
        <a href="#" aria-label="Instagram">IG</a>
        <a href="#" aria-label="Telegram">TG</a>
        <a href="#" aria-label="VK">VK</a>
        <a href="#" aria-label="WhatsApp">WA</a>
      </div>
    </div>

<form method="POST" action="save_appointment.php" class="form">

  <div class="form__row">
    <label>Ваше имя</label>
    <input type="text" name="name" required>
  </div>

  <div class="form__row">
    <label>Телефон</label>
    <input type="tel" name="phone" required>
  </div>

  <div class="form__row">
    <label>Дата визита</label>
    <input type="date" name="date">
  </div>

  <div class="form__row">
    <label>Услуга</label>
    <select name="service">
      <option>Парикмахерские услуги</option>
      <option>Косметология</option>
      <option>SPA</option>
    </select>
  </div>

  <div class="form__row">
    <label>Время</label>
    <select name="time">
      <option>Утро</option>
      <option>День</option>
      <option>Вечер</option>
    </select>
  </div>

  <div class="form__row">
    <label>Комментарий</label>
    <textarea name="comment"></textarea>
  </div>

  <button type="submit" class="btn btn--solid">
    Записаться
  </button>

</form>

</form>
      <div class="form__row">
        <label>Ваше имя</label>
        <input type="text" name="name" placeholder="Как к вам обращаться" required>
      </div>
      <div class="form__row form__grid2">
        <div>
          <label>Телефон</label>
          <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required>
        </div>
        <div>
          <label>Дата визита</label>
          <input type="date" name="date">
        </div>
      </div>
      <div class="form__row form__grid2">
        <div>
          <label>Услуга</label>
          <select name="service">
            <option>Парикмахерские услуги</option>
            <option>Окрашивание / Airtouch</option>
            <option>Косметология</option>
            <option>SPA-программа</option>
            <option>Маникюр / педикюр</option>
            <option>Массаж</option>
            <option>Уход за лицом</option>
            <option>Затрудняюсь — нужна консультация</option>
          </select>
        </div>
        <div>
          <label>Удобное время</label>
          <select name="time">
            <option>Первая половина дня (09:00–13:00)</option>
            <option>День (13:00–17:00)</option>
            <option>Вечер (17:00–22:00)</option>
          </select>
        </div>
      </div>
      <div class="form__row">
        <label>Комментарий</label>
        <textarea name="comment" placeholder="Пожелания к мастеру или услуге (необязательно)"></textarea>
      </div>
      <button type="submit" class="btn btn--solid" style="width:100%; justify-content:center">Записаться на визит</button>
      <p class="form__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных.</p>
      <p class="form__msg"></p>
    </form>
  </div>
</section>

<!-- КАРТА -->
<section class="section section--soft section--tight">
  <div class="wrap">
    <div class="sec-head center" data-reveal>
      <span class="eyebrow center">Как нас найти</span>
      <h2>В самом сердце города</h2>
    </div>
    <div class="map" data-reveal>
      <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1600&q=80" alt="Карта расположения салона Эклипс">
      <div class="map__pin">✦</div>
    </div>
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
