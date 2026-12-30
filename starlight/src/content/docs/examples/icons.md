---
title: "Система иконок"
tableOfContents: false
---

<div>
<p class="lead">
XPopup использует встроенную систему иконок на основе CSS <code>mask-image</code>.
Все иконки не зависят от внешних шрифтов, автоматически наследуют цвет через
CSS-переменные и выглядят единообразно во всех скинах.
</p>
<!-- ============================================================ -->
<h2>Встроенные иконки</h2>
<!-- ============================================================ -->
<p>
Встроенный набор иконок используется в интерфейсе XPopup (кнопки закрытия,
навигации и действий изображения) и доступен для пунктов меню действий
(<code>headerActions</code>). Каждая иконка имеет CSS-класс
<code>.b-xpopup-ico_{имя}</code>.
</p>
<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead class="thead-light">
<tr>
<th>Иконка</th>
<th>CSS-класс</th>
<th>Назначение</th>
</tr>
</thead>
<tbody>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_close" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_close</code></td>
<td>Закрытие окна</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_back" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_back</code></td>
<td>Стрелка «Назад»</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_actions" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_actions</code></td>
<td>Три точки — меню действий</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_question" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_question</code></td>
<td>Знак вопроса — подсказка</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-left" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-left</code></td>
<td>Стрелка влево</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-right" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-right</code></td>
<td>Стрелка вправо</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-left-filled" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-left-filled</code></td>
<td>Стрелка влево (закрашенная)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-right-filled" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-right-filled</code></td>
<td>Стрелка вправо (закрашенная)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-up" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-up</code></td>
<td>Стрелка вверх</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_arrow-down" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_arrow-down</code></td>
<td>Стрелка вниз</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_check" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_check</code></td>
<td>Галочка / выбранный пункт</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_circle" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_circle</code></td>
<td>Пустой кружок / невыбранный пункт</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_dot" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_dot</code></td>
<td>Точка / маркер</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_info" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_info</code></td>
<td>Информация</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_warning" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_warning</code></td>
<td>Предупреждение</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_error" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_error</code></td>
<td>Ошибка</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_plus" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_plus</code></td>
<td>Добавить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_plus-circle" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_plus-circle</code></td>
<td>Добавить (в кружке)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_minus" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_minus</code></td>
<td>Убрать</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_trash" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_trash</code></td>
<td>Удалить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_refresh" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_refresh</code></td>
<td>Обновить / повторить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_search" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_search</code></td>
<td>Поиск</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_zoom-in" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_zoom-in</code></td>
<td>Увеличить (лупа с плюсом)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_zoom-out" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_zoom-out</code></td>
<td>Уменьшить (лупа с минусом)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_edit" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_edit</code></td>
<td>Редактировать</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_copy" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_copy</code></td>
<td>Копировать</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_download" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_download</code></td>
<td>Скачать / сохранить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_upload" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_upload</code></td>
<td>Загрузить / отправить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_share" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_share</code></td>
<td>Поделиться</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_link" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_link</code></td>
<td>Ссылка</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_eye" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_eye</code></td>
<td>Просмотр / показать</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_eye-off" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_eye-off</code></td>
<td>Скрыть / отключить показ</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_pin" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_pin</code></td>
<td>Закрепить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_pin-off" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_pin-off</code></td>
<td>Открепить</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_lock" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_lock</code></td>
<td>Заблокировать / закрыто</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_unlock" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_unlock</code></td>
<td>Разблокировать / открыто</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_message" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_message</code></td>
<td>Сообщение / чат</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_mail" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_mail</code></td>
<td>Почта / написать</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_user" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_user</code></td>
<td>Пользователь / профиль</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_user-edit" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_user-edit</code></td>
<td>Редактировать профиль</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_users" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_users</code></td>
<td>Группа / пользователи</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_heart" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_heart</code></td>
<td>Нравится / избранное (закрашенное)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_heart-outline" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_heart-outline</code></td>
<td>Нравится / избранное (контур)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_star" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_star</code></td>
<td>Звезда / важное (закрашенная)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_star-outline" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_star-outline</code></td>
<td>Звезда / важное (контур)</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_settings" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_settings</code></td>
<td>Настройки</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_logout" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_logout</code></td>
<td>Выход</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_qr-code" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_qr-code</code></td>
<td>Вход по QR-коду</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_sun" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_sun</code></td>
<td>Солнце / светлая тема</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_bell" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_bell</code></td>
<td>Уведомления</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_bell-off" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_bell-off</code></td>
<td>Уведомления отключены</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_calendar" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_calendar</code></td>
<td>Календарь / дата</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_folder" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_folder</code></td>
<td>Папка</td>
</tr>
<tr>
<td><span class="b-xpopup-ico b-xpopup-ico_file" style="color:#000;"></span></td>
<td><code>.b-xpopup-ico_file</code></td>
<td>Файл / документ</td>
</tr>
</tbody>
</table>
</div>
<div class="alert alert-info">
<strong>Как это работает:</strong> иконки используют CSS-свойство <code>mask-image</code>
с встроенным SVG из переменной <code>--xpopup-ico-svg</code>. Цвет задаётся через
<code>background-color: currentColor</code>, поэтому иконка обычно наследует цвет текста
родительского элемента; у базовых иконок интерфейса он дополнительно управляется
CSS-переменными скина.
<br>
Набор иконок вынесен в отдельный файл <code>xpopup-icons.css</code>: подключайте его
после <code>xpopup.css</code> (в собранном <code>dist/css/xpopup.min.css</code> он уже включён).
</div>
<!-- ============================================================ -->
<h2>CSS-переменные для управления цветом</h2>
<!-- ============================================================ -->
<p>
Каждый скин определяет набор CSS-переменных, которые управляют цветом иконок.
Вы можете переопределить эти переменные в своём CSS для кастомизации.
</p>
<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead class="thead-light">
<tr>
<th>CSS-переменная</th>
<th>Назначение</th>
</tr>
</thead>
<tbody>
<tr>
<td><code>--xpopup__ico_close_color</code></td>
<td>Цвет крестика закрытия (внутри окна)</td>
</tr>
<tr>
<td><code>--xpopup__ico_close_color_outside</code></td>
<td>Цвет крестика закрытия (снаружи окна)</td>
</tr>
<tr>
<td><code>--xpopup__ico_back_color</code></td>
<td>Цвет стрелки «Назад»</td>
</tr>
<tr>
<td><code>--xpopup__ico_actions_color</code></td>
<td>Цвет иконки меню действий</td>
</tr>
<tr>
<td><code>--xpopup__ico_question_color</code></td>
<td>Цвет иконки подсказки</td>
</tr>
</tbody>
</table>
</div>


<script>
        printCodeSnippet('css', 'Пример переопределения цвета иконок', `
/* Переопределите переменные в вашем CSS */
.b-xpopup_skin_default {
    --xpopup__ico_close_color: #ff0000;
    --xpopup__ico_back_color: #00aa00;
}
            `);
    </script>


<!-- ============================================================ -->
<h2>Цвет иконок в разных скинах</h2>
<!-- ============================================================ -->
<p>
Нажмите на кнопки ниже, чтобы увидеть, как иконки выглядят в разных скинах.
Обратите внимание на цвет крестика, стрелки «Назад» и иконки меню действий.
</p>
<div class="cards">
<!-- Скин: default -->
<div class="card">
<div class="card-body">
<h3 id="icons-default" class="card-title">Default скин <a class="anchor-link" href="#icons-default">#</a></h3>
<p class="card-text">
В default-скине иконки тёмные (<code>#000</code>), под цвет текста шапки.
</p>
<div>
<button class="btn btn-xs btn-primary b-xpopup-trigger-icons-default">Показать</button>
</div>
</div>
</div>
<!-- Скин: vk -->
<div class="card">
<div class="card-body">
<h3 id="icons-vk" class="card-title">VK скин <a class="anchor-link" href="#icons-vk">#</a></h3>
<p class="card-text">
В VK-скине иконки белые (<code>#fff</code>), под цвет текста на синей шапке.
</p>
<div>
<button class="btn btn-xs btn-primary b-xpopup-trigger-icons-vk">Показать</button>
</div>
</div>
</div>
<!-- Скин: strong -->
<div class="card">
<div class="card-body">
<h3 id="icons-strong" class="card-title">Strong скин <a class="anchor-link" href="#icons-strong">#</a></h3>
<p class="card-text">
В Strong-скине иконки чёрные (<code>#000</code>), строгий стиль.
</p>
<div>
<button class="btn btn-xs btn-primary b-xpopup-trigger-icons-strong">Показать</button>
</div>
</div>
</div>
<!-- Скин: lite -->
<div class="card">
<div class="card-body">
<h3 id="icons-lite" class="card-title">Lite скин <a class="anchor-link" href="#icons-lite">#</a></h3>
<p class="card-text">
В Lite-скине иконки белые (<code>#fff</code>) — для тёмного фона изображений.
</p>
<div>
<button class="btn btn-xs btn-primary b-xpopup-trigger-icons-lite">Показать</button>
</div>
</div>
</div>
</div><!-- /.cards -->
<!-- ============================================================ -->
<h2>Использование иконок в headerActions</h2>
<!-- ============================================================ -->
<p>
Для добавления иконок в меню действий используйте поле <code>iconClass</code>
с полным CSS-классом иконки. Можно использовать как встроенные иконки XPopup.
В меню, где иконки есть только у части пунктов, колонка иконки резервируется для всех
пунктов — подписи остаются выровненными. Также можно использовать свои классы
(например, Font Awesome).
</p>


<script>
        printCodeSnippet('javascript', 'Пример headerActions с иконками', `
XPopup.open({
    headerActions: [
        {
            url: '/share',
            title: 'Поделиться',
            iconClass: 'b-xpopup-ico b-xpopup-ico_share'    // встроенная иконка XPopup
        },
        {
            url: '/settings',
            title: 'Настройки',
            iconClass: 'b-xpopup-ico b-xpopup-ico_settings' // встроенная иконка XPopup
        },
        { type: 'separator' },
        {
            url: '/help',
            title: 'Помощь',
            hint: 'Открыть справку'                        // иконка подсказки (b-xpopup-ico_question)
        }
    ]
});
            `);
    </script>


<!-- ============================================================ -->
<h2>Создание собственных иконок</h2>
<!-- ============================================================ -->
<p>
Вы можете создать свои иконки, используя тот же подход с <code>mask-image</code>.
Достаточно определить CSS-класс с SVG-маской и переменной цвета.
</p>


<script>
        printCodeSnippet('css', 'Пример создания своей иконки', `
/* Определяем свою иконку: достаточно задать SVG-маску */
.b-xpopup-ico_custom {
    --xpopup-ico-svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z' fill='white'/%3E%3C/svg%3E");
}

/* Использование в headerActions */
XPopup.open({
    headerActions: [
        { url: 'mailto:...', title: 'Написать', iconClass: 'b-xpopup-ico b-xpopup-ico_custom' }
    ]
});
            `);
    </script>


<!-- Скрытый контент для примеров -->
<div id="icons-content" style="display:none;">
<div style="padding:10px;">
<p>Обратите внимание на иконки в шапке этого окна:</p>
<ul>
<li><strong>Крестик закрытия</strong> — в правом верхнем углу</li>
<li><strong>Стрелка «Назад»</strong> — слева в шапке</li>
<li><strong>Три точки</strong> — меню действий справа</li>
<li><strong>Знак вопроса</strong> — рядом с пунктом «Действие 1»</li>
</ul>
<p>Цвет всех иконок соответствует цветовой схеме выбранного скина.</p>
</div>
</div>
</div>


<script src="/assets/js/pages/icons.js"></script>
