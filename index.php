<!DOCTYPE html>

<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="yandex-verification" content="a38ebc502be0dac5" />
  <title>Автосервис "Универсал"</title>
  <meta name="description" content="Автосервис Универсал г. Тамбов.  Все виды диагностики и ремонта. Шиномонтаж. Заказ запчистей от 1 дня">
  <script src="https://api-maps.yandex.ru/2.1/?apikey=82d5afb3-88d6-4d12-98b0-b097855a6596&lang=ru_RU" type="text/javascript"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
  <link rel="stylesheet" href="Main page.css">
  <link rel="stylesheet" href="Format for the phone/Main page Phone.css">
  <link rel="stylesheet" href="Modal_windows.css">

</head>

<body>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Jura:wght@300&display=swap');
  </style>
  <script src="Main page.js"></script> <!-- Подключение JS -->

  <section class="Main">

    <div class="slider">
      <div class="slide"></div>
      <div class="slide"></div>
      <div class="slide"></div>
    </div>

    <header class="header">
      <div class="head">Универсал</div>
      <a href="https://vk.com/public200087569?amp%3Bref=feed_notifications" target="_blank"><img class="VK" src="img/VK2.png" width="50" height="50"></a>

      <?php
      include "function_acc.php";
      ?>
      <?= $menu ?>

      <hr class="hr-line">
      <div id="menu">
        <a href="" target="_self" class="navigate">Главная страница</a>
        <a href="Services\Services.php" target="_self" class="navigate">Цена и услуги</a>
        <a href="Masters\Masters.php" target="_self" class="navigate">Наши мастреа</a>
        <a href="#reviews" target="_self" class="navigate">Акции</a>
      </div>
    </header>

    <div class="wrapper_relative">
      <div class="Text1">КАЧЕСТВЕННЫЙ АВТОМОБИЛЬНЫЙ СЕРВИС <br> ПО ДОСТУПНЫМ ЦЕНАМ.</div>
      <div class="Text2"><b>Позвони прямо сейчас и запишитесь на <br> комплексное ТО</b></div>
      <?= $recordButton ?>
      </a>
    </div>

  </section>

  <section id="services">
    <div class="Our_services">Наши услуги</div>
    <div class="services__list">
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><!-- icon666.com - MILLIONS vector ICONS FREE --><svg id="Capa_1" enable-background="new 0 0 448 448" viewBox="0 0 448 448" xmlns="http://www.w3.org/2000/svg">
            <g>
              <g transform="translate(-229 -299)">
                <g>
                  <path clip-rule="evenodd" d="m413 635h-160c-13.256 0-24-10.744-24-24v-288c0-13.256 10.744-24 24-24h400c13.256 0 24 10.744 24 24v288c0 13.256-10.744 24-24 24h-160v48h8c26.512 0 48 21.488 48 48v8c0 4.416-3.584 8-8 8h-176c-4.416 0-8-3.584-8-8v-8c0-26.512 21.488-48 48-48h8zm88 64h-96c-17.672 0-32 14.328-32 32h160c0-17.672-14.328-32-32-32zm-24-64h-48v48h48zm-224-16h400c4.416 0 8-3.584 8-8v-288c0-4.416-3.584-8-8-8h-400c-4.416 0-8 3.584-8 8v288c0 4.416 3.584 8 8 8zm8-72v-160c0-6.368 2.528-12.472 7.032-16.968 4.496-4.504 10.6-7.032 16.968-7.032h176c6.368 0 12.472 2.528 16.968 7.032 4.504 4.496 7.032 10.6 7.032 16.968v160c0 6.368-2.528 12.472-7.032 16.968-4.496 4.504-10.6 7.032-16.968 7.032h-176c-6.368 0-12.472-2.528-16.968-7.032-4.504-4.496-7.032-10.6-7.032-16.968zm384-48c0-4.416-3.584-8-8-8h-120c-4.416 0-8 3.584-8 8v64c0 4.416 3.584 8 8 8h120c4.416 0 8-3.584 8-8zm-368-80v128c0 2.12.84 4.16 2.344 5.656 1.496 1.504 3.536 2.344 5.656 2.344h176c2.12 0 4.16-.84 5.656-2.344 1.504-1.496 2.344-3.536 2.344-5.656v-128h-64v16c0 3.008-1.688 5.76-4.368 7.128s-5.904 1.112-8.336-.656l-19.296-14.032-19.296 14.032c-2.432 1.768-5.656 2.024-8.336.656s-4.368-4.12-4.368-7.128v-16zm248 88v48h104v-48zm-80 16h-16c-4.416 0-8 3.584-8 8s3.584 8 8 8h16c4.416 0 8-3.584 8-8s-3.584-8-8-8zm0-32h-16c-4.416 0-8 3.584-8 8s3.584 8 8 8h16c4.416 0 8-3.584 8-8s-3.584-8-8-8zm72-24h120c4.416 0 8-3.584 8-8s-3.584-8-8-8h-120c-4.416 0-8 3.584-8 8s3.584 8 8 8zm0-40h120c4.416 0 8-3.584 8-8s-3.584-8-8-8h-120c-4.416 0-8 3.584-8 8s3.584 8 8 8zm-160-48v40.288l11.296-8.216c2.8-2.04 6.608-2.04 9.408 0l11.296 8.216v-40.288zm112 24v-16c0-2.12-.84-4.16-2.344-5.656-1.496-1.504-3.536-2.344-5.656-2.344h-56v24zm-128-24h-56c-2.12 0-4.16.84-5.656 2.344-1.504 1.496-2.344 3.536-2.344 5.656v16h64zm176 8h120c4.416 0 8-3.584 8-8s-3.584-8-8-8h-120c-4.416 0-8 3.584-8 8s3.584 8 8 8z" fill-rule="evenodd" />
                </g>
              </g>
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Заказ запчастей</b>
          <br>Заказа запчастей для всех иномарок от 1 дня
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" preserveAspectRatio="none">
            <g id="Tire">
              <path d="M21,60c-6.4951,0-10-14.4263-10-28S14.5049,4,21,4,31,18.4263,31,32,27.4951,60,21,60ZM21,6c-3.7842,0-8,10.6777-8,26s4.2158,26,8,26,8-10.6777,8-26S24.7842,6,21,6Z" />
              <path d="M43,60H21a1,1,0,0,1,0-2H43c3.7842,0,8-10.6777,8-26S46.7842,6,43,6H21a1,1,0,0,1,0-2H43c6.4951,0,10,14.4263,10,28S49.4951,60,43,60Z" />
              <path d="M21,49c-3.8076,0-4-14.1611-4-17s.1924-17,4-17,4,14.1611,4,17S24.8076,49,21,49Zm0-31.8467c-.7676,1.1187-2,6.13-2,14.8467s1.2324,13.728,2,14.8467c.7676-1.1187,2-6.13,2-14.8467S21.7676,18.272,21,17.1533Z" />
              <path d="M48,14a1.0005,1.0005,0,0,1-.4473-.1055L44,12.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L36,12.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L27.998,12.1172l-.6835.3389a1,1,0,0,1-.8887-1.792l1.13-.56a.9979.9979,0,0,1,.8916.0015L32,11.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L40,11.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L48,11.8818l.7324-.3662a1,1,0,0,1,.8946,1.7891l-1.18.59A1.0005,1.0005,0,0,1,48,14Z" />
              <path d="M32,22a1.0053,1.0053,0,0,1-.4463-.105l-3.03-1.51a1,1,0,1,1,.8926-1.79l2.583,1.2871,3.5537-1.7768a1.0008,1.0008,0,0,1,.8946,0L40,19.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L48,19.8818l2.5332-1.2666a1,1,0,1,1,.8945,1.7891l-2.98,1.49a1.0008,1.0008,0,0,1-.8946,0L44,20.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L36,20.1182l-3.5527,1.7763A1.0005,1.0005,0,0,1,32,22Z" />
              <path d="M48,30a1.0005,1.0005,0,0,1-.4473-.1055L44,28.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L36,28.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0l-2.1-1.05a1,1,0,0,1,.8946-1.789L32,27.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L40,27.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0l3.5517,1.7763,3.4024-1.706a1,1,0,0,1,.8965,1.7881l-3.85,1.93A.9979.9979,0,0,1,48,30Z" />
              <path d="M48,38a1.0005,1.0005,0,0,1-.4473-.1055L44,36.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L36,36.1182l-3.5527,1.7763a1.0051,1.0051,0,0,1-.8965-.0009l-2.09-1.05a1,1,0,0,1,.8985-1.7872l1.6416.8247,3.5517-1.7758a1.0008,1.0008,0,0,1,.8946,0L40,35.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L48,35.8818l3.4932-1.7465a1,1,0,1,1,.8945,1.789l-3.94,1.97A1.0005,1.0005,0,0,1,48,38Z" />
              <path d="M48,46a1.0005,1.0005,0,0,1-.4473-.1055L44,44.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L36,44.1182l-3.5527,1.7763a1.005,1.005,0,0,1-.8936.0005l-2.87-1.43a1,1,0,1,1,.8926-1.79l2.4228,1.2075,3.5537-1.7768a1.0008,1.0008,0,0,1,.8946,0L40,43.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0l3.5517,1.7763,2.7031-1.3559a1,1,0,0,1,.8965,1.7881l-3.15,1.58A.9979.9979,0,0,1,48,46Z" />
              <path d="M40,54a1.0005,1.0005,0,0,1-.4473-.1055L36,52.1182l-3.5527,1.7763a1.0008,1.0008,0,0,1-.8946,0L28,52.1182l-.293.1464a1,1,0,1,1-.8945-1.789l.74-.37a1.0008,1.0008,0,0,1,.8946,0L32,51.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0L40,51.8818l3.5527-1.7763a1.0008,1.0008,0,0,1,.8946,0l3.55,1.7749.36-.1826a1,1,0,0,1,.9043,1.7841l-.81.41a.9992.9992,0,0,1-.8994.0024L44,52.1182l-3.5527,1.7763A1.0005,1.0005,0,0,1,40,54Z" />
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Шиномонтаж</b>
          <br>Ваша безопасность
          <br>напрямую зависит от
          <br>состояния шин, колесных
          <br>дисков и их балансировки.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg id="Capa_1" enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
            <g>
              <path d="m482 72h-51v-57c0-8.284-6.716-15-15-15h-64c-8.284 0-15 6.716-15 15v57h-162v-57c0-8.284-6.716-15-15-15h-64c-8.284 0-15 6.716-15 15v57h-51c-16.542 0-30 13.458-30 30v42c0 16.542 13.458 30 30 30h3v210c0 16.542 13.458 30 30 30h386c16.542 0 30-13.458 30-30v-210h3c16.542 0 30-13.458 30-30v-42c0-16.542-13.458-30-30-30zm-115-42h34v42h-34zm-256 0h34v42h-34zm-48 354v-34h386v34zm386-64h-386v-146h386zm33-176h-452l-.019-41.999s.006-.001.019-.001h452z" />
              <path d="m312 262h9v9c0 8.284 6.716 15 15 15s15-6.716 15-15v-9h9c8.284 0 15-6.716 15-15s-6.716-15-15-15h-9v-9c0-8.284-6.716-15-15-15s-15 6.716-15 15v9h-9c-8.284 0-15 6.716-15 15s6.716 15 15 15z" />
              <path d="m152 262h48c8.284 0 15-6.716 15-15s-6.716-15-15-15h-48c-8.284 0-15 6.716-15 15s6.716 15 15 15z" />
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Электрика</b>
          <br>Неисправны электронные
          <br>системы автомобиля.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
            <g>
              <g>
                <path d="M452,0c-33.084,0-60,26.916-60,60v29.896c0,0.02,0,0.04,0,0.059v0.214c-0.698-0.1,0.25-0.169-0.476-0.169H298.42 c-6.192-17.458-22.865-30-42.42-30c-19.555,0-36.228,12.542-42.42,30H120v-0.045c0-0.02,0-0.04,0-0.059V60 c0-33.084-26.916-60-60-60S0,26.916,0,60c0,10.634,0,81.075,0,89.896c0,0.02,0,0.04,0,0.059V150c0,33.084,26.916,60,60,60 s60-26.916,60-60v-0.045c0-0.02,0-0.04,0-0.059V120h93.58c4.527,12.764,14.656,22.893,27.42,27.42v97.161 c-17.459,6.192-30,22.865-30,42.42v47.58c-17.459,6.192-30,22.865-30,42.42v15h-61v-0.045c0-0.02,0-0.04,0-0.059V362 c0-33.084-26.916-60-60-60S0,328.916,0,362c0,10.634,0,81.075,0,89.896c0,0.02,0,0.04,0,0.059V452c0,33.084,26.916,60,60,60 s60-26.916,60-60v-0.045c0-0.02,0-0.04,0-0.059V422h61v15c0,24.813,20.187,45,45,45h60c24.813,0,45-20.187,45-45v-15h60.524 c0.726,0-0.222-0.069,0.476-0.169v30.064c0,0.02,0,0.04,0,0.059V452c0,33.084,26.916,60,60,60s60-26.916,60-60v-0.045 c0-0.02,0-0.04,0-0.059c0-7.838,0-78.912,0-89.896c0-33.084-26.916-60-60-60s-60,26.916-60,60v29.896c0,0.02,0,0.04,0,0.059v0.214 c-0.698-0.1,0.25-0.169-0.476-0.169H331v-15c0-19.555-12.541-36.228-30-42.42V287c0-19.555-12.541-36.228-30-42.42v-97.16 c12.764-4.527,22.893-14.656,27.42-27.42h93.104c0.726,0-0.222-0.069,0.476-0.169v30.064c0,0.02,0,0.04,0,0.059V150 c0,33.084,26.916,60,60,60c33.084,0,60-26.916,60-60v-0.045c0-0.02,0-0.04,0-0.059c0-7.838,0-78.912,0-89.896 C512,26.916,485.084,0,452,0z M60,180c-13.986,0-25.765-9.621-29.072-22.591L60,138.028l29.072,19.381 C85.765,170.379,73.986,180,60,180z M90,121.972l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L30,121.972V98.028l30-20l30,20 V121.972z M90,61.972L68.32,47.519c-5.038-3.358-11.603-3.358-16.641,0L30,61.972V60c0-16.542,13.458-30,30-30s30,13.458,30,30 V61.972z M60,482c-13.986,0-25.765-9.621-29.072-22.591L60,440.028l29.072,19.381C85.765,472.379,73.986,482,60,482z M90,423.972 l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L30,423.972v-23.944l30-20l30,20V423.972z M90,363.972l-21.68-14.453 c-5.038-3.358-11.603-3.358-16.641,0L30,363.972V362c0-16.542,13.458-30,30-30s30,13.458,30,30V363.972z M452,482 c-13.986,0-25.765-9.621-29.072-22.591L452,440.028l29.072,19.381C477.765,472.379,465.986,482,452,482z M422,362 c0-16.542,13.458-30,30-30s30,13.458,30,30v1.972l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L422,363.972V362z M422,400.028l30-20l30,20v23.944l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L422,423.972V400.028z M241,287 c0-8.271,6.729-15,15-15s15,6.729,15,15v45h-30V287z M286,362c8.271,0,15,6.729,15,15v60c0,8.271-6.729,15-15,15h-60 c-8.271,0-15-6.729-15-15v-60c0-8.271,6.729-15,15-15H286z M256,120c-8.284,0-15-6.716-15-15s6.716-15,15-15 c8.145,0,15,6.628,15,15C271,113.366,264.15,120,256,120z M452,180c-13.986,0-25.765-9.621-29.072-22.591L452,138.028 l29.072,19.381C477.765,170.379,465.986,180,452,180z M482,121.972l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L422,121.972 V98.028l30-20l30,20V121.972z M482,61.972l-21.68-14.453c-5.038-3.358-11.603-3.358-16.641,0L422,61.972V60 c0-16.542,13.458-30,30-30s30,13.458,30,30V61.972z" />
              </g>
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Ходовая часть</b>
          <br>Плохая управляемость,
          <br>щелчок при старте, люфт
          <br>рулевого колеса, стук
          <br>в подвеске.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
            <g>
              <g>
                <path d="M496,192h-48c-8.832,0-16,7.168-16,16v16h-16v-16c0-8.832-7.168-16-16-16h-25.376l-43.312-43.312 c-1.472-1.472-3.248-2.64-5.2-3.456C324.16,144.432,322.08,144,320,144h-48v-32h32c8.832,0,16-7.168,16-16c0-8.832-7.168-16-16-16 H160c-8.832,0-16,7.168-16,16c0,8.832,7.168,16,16,16h32v32h-48c-0.512,0-0.944,0.24-1.44,0.288 c-1.136,0.112-2.208,0.32-3.296,0.672c-0.944,0.304-1.824,0.64-2.688,1.104c-0.896,0.48-1.712,1.04-2.528,1.712 c-0.848,0.688-1.584,1.408-2.272,2.256c-0.336,0.4-0.784,0.64-1.088,1.088L103.44,192H64c-8.832,0-16,7.168-16,16v48H32v-48 c0-8.832-7.168-16-16-16c-8.832,0-16,7.168-16,16v144c0,8.832,7.168,16,16,16c8.832,0,16-7.168,16-16v-64h16v64 c0,8.832,7.168,16,16,16h38.112l27.584,55.152c0.752,1.52,1.76,2.832,2.88,3.984c0.208,0.224,0.48,0.368,0.704,0.576 c1.152,1.056,2.432,1.904,3.824,2.576c0.464,0.224,0.912,0.416,1.392,0.608c1.744,0.64,3.584,1.088,5.472,1.104 c0.016,0,0.016,0,0.032,0h192c2.336,0,4.512-0.56,6.528-1.456c0.528-0.24,0.944-0.672,1.44-0.976 c1.456-0.864,2.8-1.824,3.92-3.088c0.176-0.208,0.448-0.272,0.624-0.48l59.168-74H432v16c0,8.832,7.168,16,16,16h48 c8.832,0,16-7.168,16-16V208C512,199.168,504.832,192,496,192z M480,352h-16v-16c0-8.832-7.168-16-16-16h-48 c-0.304,0-0.56,0.16-0.848,0.176c-1.12,0.064-2.176,0.368-3.264,0.656c-0.944,0.256-1.888,0.448-2.768,0.864 c-0.864,0.416-1.6,1.04-2.4,1.616c-0.912,0.672-1.808,1.296-2.56,2.144c-0.192,0.224-0.48,0.32-0.656,0.56L328.32,400H153.888 l-27.584-55.152c-0.368-0.736-0.992-1.216-1.456-1.872c-0.656-0.928-1.216-1.856-2.048-2.624c-0.8-0.736-1.728-1.232-2.64-1.792 c-0.832-0.512-1.584-1.072-2.512-1.424c-1.136-0.432-2.336-0.56-3.552-0.72C113.376,336.32,112.752,336,112,336H80V224h32h0.016 c1.904,0,3.76-0.448,5.536-1.12c0.352-0.128,0.704-0.24,1.056-0.4c1.616-0.736,3.104-1.712,4.416-2.976 c0.256-0.24,0.448-0.528,0.688-0.784c0.544-0.592,1.136-1.152,1.6-1.84L152.56,176H208c8.832,0,16-7.168,16-16v-48h16v48 c0,8.832,7.168,16,16,16h57.376l43.312,43.312c1.472,1.472,3.248,2.64,5.2,3.456c1.952,0.8,4.032,1.232,6.112,1.232h16v16 c0,8.832,7.168,16,16,16h48c8.832,0,16-7.168,16-16v-16h16V352z" />
              </g>
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Двигатель</b>
          <br>Падение мощности,
          <br>нехарактерный шум, стук,
          <br>большой расход масла,
          <br>троение.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg id="Capa_1" enable-background="new 0 0 511.999 511.999" viewBox="0 0 511.999 511.999" xmlns="http://www.w3.org/2000/svg">
            <path d="m339.004 245.502h-38.07v-35.953c16.896-5.198 30.373-18.76 34.941-36.47 2.985-11.556 7.595-22.824 13.699-33.494 8.02-14.027 12.26-30.017 12.26-46.242 0-25.87-10.34-49.926-29.115-67.734-18.765-17.798-43.372-26.842-69.29-25.475-16.53.873-32.586 6.208-46.43 15.427-3.448 2.296-4.382 6.952-2.087 10.399 2.297 3.447 6.952 4.382 10.399 2.086 11.609-7.729 25.063-12.201 38.91-12.933 21.769-1.151 42.427 6.441 58.176 21.379 15.759 14.947 24.437 35.138 24.437 56.851 0 13.617-3.556 27.033-10.28 38.795-6.768 11.827-11.882 24.339-15.203 37.191-4.181 16.211-18.905 27.533-35.805 27.533l-34.021-.01c-16.922 0-31.661-11.392-35.845-27.705-3.287-12.797-8.333-25.111-14.998-36.597-7.221-12.445-10.851-26.69-10.499-41.19.398-16.087 5.699-31.465 15.329-44.473 2.465-3.329 1.765-8.026-1.564-10.49-3.331-2.465-8.025-1.764-10.491 1.565-2.383 3.219-4.53 6.567-6.462 10.012h-15.629c-16.008 0-29.03 13.023-29.03 29.03v39.739c0 16.007 13.022 29.03 29.03 29.03h19.439c4.454 8.637 7.937 17.723 10.346 27.102 4.559 17.778 18.019 31.395 34.904 36.633v35.994h-63.059c-31.269 0-56.71 25.44-56.71 56.709v153.079c0 31.269 25.44 56.709 56.71 56.709h166.008c31.269 0 56.709-25.44 56.709-56.709v-153.079c0-31.269-25.44-56.709-56.709-56.709zm-181.668-128.759v-39.739c0-7.736 6.294-14.03 14.03-14.03h8.874c-3.1 8.957-4.814 18.379-5.053 28.018-.334 13.76 2.356 27.328 7.814 39.781h-11.635c-7.736 0-14.03-6.294-14.03-14.03zm94.187 95.109 34.021.01c.13 0 .259-.007.39-.008v175.636c0 9.616-7.823 17.44-17.439 17.44s-17.439-7.824-17.439-17.44v-175.648c.155.002.31.01.467.01zm129.19 243.438c0 22.998-18.711 41.709-41.709 41.709h-166.008c-22.999 0-41.71-18.711-41.71-41.709v-153.079c0-22.998 18.711-41.709 41.71-41.709h63.059v23.397c-20.753 11.646-33.92 33.865-33.92 57.892v71.829c0 36.591 29.768 66.36 66.359 66.36 30.205 0 56.612-20.392 64.217-49.589 1.044-4.009-1.359-8.104-5.367-9.148-4.009-1.044-8.104 1.358-9.148 5.367-5.885 22.592-26.323 38.37-49.702 38.37-28.319 0-51.359-23.04-51.359-51.36v-71.829c0-15.58 7.154-30.176 18.92-39.803v85.502c0 17.887 14.553 32.44 32.439 32.44 17.887 0 32.439-14.553 32.439-32.44v-85.507c1.343 1.096 2.64 2.255 3.877 3.492 9.701 9.701 15.043 22.598 15.043 36.316v56.829c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5v-56.829c0-17.725-6.902-34.388-19.436-46.923-4.33-4.33-9.192-7.995-14.483-10.959v-23.407h38.07c22.998 0 41.709 18.711 41.709 41.709z" />
            <path d="m183.902 309.347h-36.282c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h36.282c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5z" />
            <path d="m183.902 342.321h-36.282c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h36.282c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5z" />
            <path d="m183.902 375.296h-36.282c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h36.282c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5z" />
            <path d="m183.902 408.271h-36.282c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h36.282c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5z" />
            <path d="m183.902 441.245h-36.282c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h36.282c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5z" />
          </svg></div>
        <dev class="services__text">
          <b>АКПП</b>
          <br>Дерганье, задержки, удары
          <br>при включении Drive Reverse.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><svg id="Layer_1_1_" enable-background="new 0 0 64 64" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <g>
              <path d="m58 3h-52c-2.757 0-5 2.243-5 5v36c0 2.757 2.243 5 5 5h20.914c-.206 1.286-.803 2.474-1.742 3.414l-.586.586h-8.586c-2.757 0-5 2.243-5 5v2c0 .553.448 1 1 1h40c.552 0 1-.447 1-1v-2c0-2.757-2.243-5-5-5h-8.586l-.586-.586c-.939-.94-1.535-2.128-1.742-3.414h20.914c2.757 0 5-2.243 5-5v-36c0-2.757-2.243-5-5-5zm-7 55v1h-38v-1c0-1.654 1.346-3 3-3h32c1.654 0 3 1.346 3 3zm-14.3-5h-9.399c.895-1.167 1.457-2.538 1.633-4h6.133c.176 1.462.737 2.833 1.633 4zm24.3-9c0 1.654-1.346 3-3 3h-52c-1.654 0-3-1.346-3-3v-36c0-1.654 1.346-3 3-3h52c1.654 0 3 1.346 3 3z" />
              <path d="m58 7h-8c-.552 0-1 .447-1 1v8c0 .553.448 1 1 1h8c.552 0 1-.447 1-1v-8c0-.553-.448-1-1-1zm-1 8h-3-3v-6h6z" />
              <path d="m54.895 14.447 2-4-1.789-.895-1.379 2.759-1.019-1.019-1.414 1.414 2 2c.188.19.443.294.706.294.053 0 .107-.004.16-.013.318-.051.59-.253.735-.54z" />
              <path d="m58 19h-8c-.552 0-1 .447-1 1v8c0 .553.448 1 1 1h8c.552 0 1-.447 1-1v-8c0-.553-.448-1-1-1zm-1 8h-3-3v-6h6z" />
              <path d="m54.895 26.447 2-4-1.789-.895-1.379 2.759-1.019-1.019-1.414 1.414 2 2c.188.19.443.294.706.294.053 0 .107-.004.16-.013.318-.051.59-.253.735-.54z" />
              <path d="m58 31h-8c-.552 0-1 .447-1 1v8c0 .553.448 1 1 1h8c.552 0 1-.447 1-1v-8c0-.553-.448-1-1-1zm-1 8h-3-3v-6h6z" />
              <path d="m54.895 38.447 2-4-1.789-.895-1.379 2.759-1.019-1.019-1.414 1.414 2 2c.188.19.443.294.706.294.053 0 .107-.004.16-.013.318-.051.59-.253.735-.54z" />
              <path d="m21 34h4v2h-4z" />
              <path d="m27 34h4v2h-4z" />
              <path d="m12 40h2v2h-2z" />
              <path d="m32 40h2v2h-2z" />
              <path d="m12.781 9h11.219v-2h-12c-.459 0-.859.312-.97.758l-4 16 1.94.484z" />
              <path d="m26 7h2v2h-2z" />
              <path d="m14 11h14v2h-14z" />
              <path d="m14 15h14v2h-14z" />
              <path d="m32.071 18.629-2.548 6.371h-10.523c-.379 0-.725.214-.895.553l-2.713 5.426-4.686-4.686c-.186-.188-.441-.293-.706-.293h-3v2h2.586l3.754 3.754-6.202 1.861c-1.279.383-2.138 1.538-2.138 2.873v2.512c0 1.654 1.346 3 3 3h1.142c.447 1.721 2 3 3.858 3s3.411-1.279 3.858-3h12.284c.447 1.721 2 3 3.858 3s3.411-1.279 3.858-3h1.142c1.654 0 3-1.346 3-3v-4c0-1.654-1.346-3-3-3h-1.42l-3.712-6.496c-.178-.312-.509-.504-.868-.504h-.323l2-5h9.323v-2h-10c-.409 0-.776.249-.929.629zm-12.453 8.371h5.382v4h-7.382zm-6.618 16c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm20 0c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm3-9h2c.551 0 1 .448 1 1v4c0 .552-.449 1-1 1h-1.142c-.447-1.721-2-3-3.858-3s-3.411 1.279-3.858 3h-12.284c-.447-1.721-2-3-3.858-3s-3.411 1.279-3.858 3h-1.142c-.551 0-1-.448-1-1v-2.512c0-.445.287-.83.712-.958l8.435-2.53h9.853 8.848l.283.496c.179.312.51.504.869.504zm-4.58-7 2.286 4h-6.706v-4h1.723l-.652 1.629 1.857.742.949-2.371z" />
              <path d="m34 22h9v2h-9z" />
            </g>
          </svg></div>
        <dev class="services__text">
          <b>Диагностика</b>
          <br>Компьютерная диагностика
          <br>всех электронных систем
          <br>(ABS, ВСК, SRS; VGRS
          <br>мультимедийные системы и
          <br>др.) с использованием
          <br>дилерского оборудования.
        </dev>
      </div>
      <div class="services__item">
        <!-- <div class="services__title"></div> -->
        <div class="SVG"><img src="img/TO.svg"></div>
        <dev class="services__text">
          <b>ТО</b>
          <br>Регулярное ТО обеспечит беспроблемную эксплуатацию автомобиля. Поможет сохранить высокую привлекательность
          и цену при последующей перепродаже
      </div>
    </div>
  </section>

  <section class="we_work">
    <div id="working">Как мы работаем?</div>
    <div class="First_stage">
      <div class="first_stage1">
        <div class="stage1">
          <div class="line" style="width: 2px;"></div>
          <div class="t1__circle" style=" border-width: 2px; ">
            <div class="t1__number">1</div>
          </div>
        </div>
        <div class="Text_stage1">
          <b>Звонок о проблеме</b>
          <br>Вы звоните в наш техцентр,
          <br>описываете вашу проблему и
          <br>уточняете нужную нам
          <br>информацию
        </div>
      </div>

      <div class="first_stage2">
        <div class="stage2">
          <div class="line" style="width: 2px;"></div>
          <div class="t2__circle" style=" border-width: 2px; ">
            <div class="t2__number">2</div>

          </div>
        </div>
        <div class="Text_stage2">
          <b>Расчет стоимости ремонта</b>
          <br>Наши сотрудники сделают
          <br>предварительную*
          <br>калькуляцию стоимости
          <br>ремонта по вашему авто
        </div>
      </div>

      <div class="first_stage1">
        <div class="stage1">
          <div class="t1__circle" style=" border-width: 2px; ">
            <div class="t1__number">3</div>
          </div>
        </div>
        <div class="Text_stage1">
          <b>Ремонт</b>
          <br>Мы договариваемся о цене,
          <br>сроках и вы привозите
          <br>авто на ремонт
        </div>
      </div>
    </div>
    <div class="Warning">* Стоимость работ по автомобилю может увеличиться после осмотра механиком.</div>
  </section>

  <section id="reviews">
    <div class="Reviews_title">Отзывы</div>
    <div class="reviews_list">
      <div class="reviews_item">
        <b>Сергей Колодин</b>
        <br>Нормальный автосервис. При моём обращении, диагностика и выявление неисправности заняли немного времени. На
        ремонт приехал в назначенное время, сделали всё быстро и качественно. Цена тоже порадовала.
      </div>
      <div class="reviews_item">
        <b>Kuklev Vasiliy</b>
        <br>На объездной Тамбова слетел шланг с доп. Радиатора АКПП, вытекло всё масло. Машина хс70 volvo. Доехал до
        сервиса на эвакуаторе. Мужики реально спасли! Вошли в положение, нашли токаря и аргонщика, которые вне очереди
        доработали мне радиатор, чтобы шланги не слетали. Установили всё на место и я поехал домой. Отличный сервис,
        профессионалы своего дела.
      </div>
      <div class="reviews_item">
        <b>Alina N.</b>
        <br>Очень понравилось отношение. Нас спокойно приняли, сказали, что нужно менять и даже сами съездили за зч, тк
        был уже вечер, а в Тамбове мы ничего не знаем. Хорошие мастера и человеческое отношение! Спасибо вам огромное
        ребята!
      </div>
      <div class="reviews_item">
        <b>Екатерина Карева</b>
        <br>Нашли поломку, хотя была до этого в 3 -х сервисах. Никто не мог найти. Здесь определили и устранили.
        Молодцы!
      </div>
      <div class="reviews_item">
        <b>Владимир Л.</b>
        <br>Заехал с проблемой по ходовой. Был стук. Ребята определили в чём было дело. Заказал у них же шаровую. На
        следущий день пришла и поставили. Качество и ценник порадовали.
      </div>
      <div class="reviews_item">
        <b>Наталия С.</b>
        <br>Осталась очень довольна ценой, качеством обслуживания и временем за сколько была выполнена работа, думаю,
        что в дальнейшем буду обращаться.Рекомендую.
      </div>
    </div>
    <div class="Warning_reviews">* Отзывы написаны реальными людьми в яндекс карте</div>
  </section>

  <section id="contacts">
    <div class="Contacts_title">Контакты</div>
    <div class="Section_contacts">
      <img class="Building" src="img/Building.png">
      <div class="Text_block">
        <div class="Address"><b>Адрес:</b> г. Тамбов, Северная ул., 16В, д. Красненькая</div>
        <div class="Phone"><b>Телефон:</b> +7 (915) 876-36-82</div>
        <div class="VK_block"><a href="https://vk.com/public200087569?amp%3Bref=feed_notifications"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 78 78" fill="none">
              <circle cx="39" cy="39" r="38.5" fill="white" stroke="black" />
              <rect x="8" y="10" width="60" height="58" fill="url(#pattern0)" />
              <defs>
                <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                  <use xlink:href="#image0_20_31" transform="matrix(0.000976562 0 0 0.00101024 0 -0.0172414)" />
                </pattern>
                <image id="image0_20_31" width="1024" height="1024" xlink:href="data:image/png;base64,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AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAALDg/j+VhFDkCZpRHgAAAABJRU5ErkJggg==" />
              </defs>
            </svg></a></div>
      </div>
    </div>
    <div id="map">
      <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A97b9f4f7bca114690bf640a0984d07c6f11b79bf45a6ccd8597cf9553fd47aab&amp;width=100%25&amp;lang=ru_RU&amp;scroll=true"></script>
    </div>
  </section>

  <?php
  require('Authorization\db.php');
  if (isset($_POST['make_model'])) {
    $make_model = stripslashes($_REQUEST['make_model']);
    $make_model = mysqli_real_escape_string($con, $make_model);
    $number_auto    = stripslashes($_REQUEST['number_auto']);
    $number_auto    = mysqli_real_escape_string($con, $number_auto);
    $id_user = $_SESSION['user']['id'];
    $query    = "INSERT into `queue` (id_name, make_model, number_auto, status)
                     VALUES ('$id_user', '$make_model', '$number_auto', 'В очериде')";
    $result   = mysqli_query($con, $query);
  } else {
  ?>
    <form id="popup" class="popup">
      <div class="popup-content">
        <a onclick="closePopup()"><img class="close" id="closePopup" src="img/Close.svg"></a>
        <div class="TextBlock">
          <h1>Впервые у нас?</h1>
          <h2>Запишись тогда к нам </h2>
        </div>


        <div class="Block">
          <input class="TextBox1" type="text" name="make_model" placeholder="Марка и модель авто" required>
          <input class="TextBox2" type="text" name="number_auto" placeholder="Гос. номер авто (X000XX00)" required>
        </div>

        <input class="SignUpBut" type="submit" value="Записаться">
      </div>
    </form>
  <?php
  }
  ?>


</body>

</html>