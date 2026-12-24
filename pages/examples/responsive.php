<?php
$pageTitle = "XPopup / Примеры / Адаптивный режим";

ob_start();
?>
<div>
    <h1>Адаптивный режим (Responsive)</h1>
    <p class="lead">
        XPopup поддерживает адаптивный режим для смартфонов. При ширине экрана
        меньше 480px на мобильном устройстве (mobile UA / touch / coarse pointer,
        например в эмуляции смартфона) окно автоматически подстраивается: занимает
        всю ширину и высоту, убирает отступы и скругления и оптимизирует
        отображение контента.
    </p>

    <!-- ============================================================ -->
    <h2>Как работает адаптивный режим</h2>
    <!-- ============================================================ -->
    <p>
        Адаптивный режим включается опцией <code>responsive</code> (по умолчанию
        <code>true</code>) и работает для <code>sizeMode: 'auto'</code> и
        <code>'screen'</code>. На смартфоне (ширина экрана &lt; 480px + мобильный
        браузер / touch) происходят следующие изменения:
    </p>
    <ul>
        <li>Окно занимает всю ширину и высоту экрана (<code>min-height</code> в высоту viewport'а)</li>
        <li>Убираются вертикальные отступы бокса и скругления углов</li>
        <li>Контент растягивается на доступную высоту (за вычетом header и footer)</li>
        <li>Добавляется класс <code>b-xpopup_responsive</code> к боксу</li>
        <li>На десктопе и в <code>sizeMode: 'strict'</code> окно остаётся обычным</li>
    </ul>

    <div class="alert alert-info">
        <strong>Совет:</strong> Откройте инструменты разработчика (F12), включите
        эмуляцию мобильного устройства (Ctrl+Shift+M) и выберите ширину экрана меньше 480px,
        чтобы увидеть адаптивное поведение в действии. Простое сужение окна десктопного
        браузера без эмуляции смартфона адаптивный режим не включает. Если адаптивный
        режим нужно, наоборот, отключить, передайте <code>responsive: false</code>.
    </div>

    <!-- ============================================================ -->
    <h2>Боковые отступы компактных окон</h2>
    <!-- ============================================================ -->
    <p>
        Если окно не раскрывается на всю высоту экрана (например,
        <code>responsive: false</code>, <code>sizeMode: 'strict'</code>
        или компактный контент) и по ширине упирается в края viewport —
        на смартфоне, планшете или в узком окне браузера, — XPopup добавляет
        к боксу класс <code>b-xpopup_mobile-inset</code> и минимальные отступы
        слева и справа. По умолчанию они равны <code>8px</code>; ширина окна
        рассчитывается с учётом этих отступов, поэтому карточка не прилипает
        к краям экрана. Если окно уже viewport, оно сохраняет естественные
        поля центрирования.
    </p>
    <p>
        Полноэкранные и высокие окна остаются edge-to-edge без боковых отступов:
        адаптивный режим <code>responsive: true</code> на смартфоне,
        <code>sizeMode: 'screen'</code>, а также окна, высота которых достигает
        высоты viewport'а.
    </p>

    <script>
        printCodeSnippet('css', 'Размер боковых отступов компактных окон', `
/* По умолчанию 8px; можно переопределить в своём CSS */
.b-xpopup {
    --xpopup__box_side_padding: 12px;
}
            `);
    </script>

    <!-- ============================================================ -->
    <h2>Сравнение: с адаптивным режимом и без</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- Пример 1: сравнение responsive true/false -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">С адаптивным режимом и без <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    Два одинаковых окна с длинным контентом. Первое — с <code>responsive: true</code>,
                    второе — с <code>responsive: false</code>. На смартфоне разница очевидна:
                    адаптивное окно занимает весь экран, а обычное остаётся компактным
                    (а если не выше экрана — сохраняет минимальные боковые отступы).
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте на узком экране (или в эмуляции смартфона).
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-resp-1a">Responsive: true</button>
                    <button class="btn btn-xs btn-secondary b-xpopup-trigger-resp-1b">Responsive: false</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-resp-1a").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Адаптивное окно',
                            responsive: true,
                            content: '#resp-content-long'
                        }, this);
                    });
                    $(".b-xpopup-trigger-resp-1b").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Обычное окно',
                            responsive: false,
                            content: '#resp-content-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive: true', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Адаптивное окно',
    responsive: true,
    content: '#resp-content-long'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: форма с адаптивным режимом -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Форма с адаптивным режимом <a class="anchor-link" href="#example-2">#</a></h3>
                <p class="card-text">
                    Форма входа с адаптивным режимом. На мобильном устройстве форма
                    занимает весь экран, что удобно для заполнения полей.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-resp-2">Открыть форму</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-resp-2").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Вход в систему',
                            responsive: true,
                            maxWidth: 400,
                            content: '#resp-content-form'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Форма с адаптивным режимом', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Вход в систему',
    responsive: true,
    maxWidth: 400,
    content: '#resp-content-form'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: длинный контент с headerSticked -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Длинный контент + залипающая шапка <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    Комбинация адаптивного режима и залипающей шапки. На мобильном
                    устройстве шапка остаётся видимой при прокрутке длинного контента.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-resp-3">Открыть</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-resp-3").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Длинный контент',
                            headerSubcaption: 'Шапка залипает',
                            responsive: true,
                            headerSticked: true,
                            content: '#resp-content-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive + headerSticked', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Длинный контент',
    responsive: true,
    headerSticked: true,
    content: '#resp-content-long'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: модальное адаптивное окно -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Модальное адаптивное окно <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Модальное окно с адаптивным режимом и кнопкой в футере.
                    На мобильном устройстве занимает весь экран.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-resp-4">Открыть</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-resp-4").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Подтверждение',
                            responsive: true,
                            modal: true,
                            footerActions: [{
                                    xtype: 'close',
                                    text: 'Отмена',
                                    classes: 'btn btn-secondary',
                                    position: 'right'
                                },
                                {
                                    text: 'OK',
                                    href: '#',
                                    classes: 'btn btn-primary',
                                    position: 'right'
                                }
                            ],
                            content: '#resp-content-modal'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Модальное адаптивное окно', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Подтверждение',
    responsive: true,
    modal: true,
    footerActions: [
        { xtype: 'close', text: 'Отмена', classes: 'btn btn-secondary', position: 'right' },
        { text: 'OK', href: '#', classes: 'btn btn-primary', position: 'right' }
    ],
    content: '#resp-content-modal'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: галерея изображений на мобильном -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Изображения на мобильном <a class="anchor-link" href="#example-5">#</a></h3>
                <p class="card-text">
                    Изображения по умолчанию используют <code>sizeMode: 'screen'</code>,
                    поэтому на мобильных устройствах они автоматически занимают весь экран.
                    Свайпы и жесты листания работают как на десктопе, так и на тач-устройствах.
                </p>
                <p>
                    <a class="b-xpopup-trigger-resp-5" href="assets/images/example1/1.jpg" title="Изображение 1">
                        <img src="assets/images/example1/1_thumb.jpg" alt="image 1" />
                    </a>
                    <a class="b-xpopup-trigger-resp-5" href="assets/images/example1/2.jpg" title="Изображение 2">
                        <img src="assets/images/example1/2_thumb.jpg" alt="image 2" />
                    </a>
                </p>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-resp-5").xpopup();
                });
            </script>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>CSS-классы адаптивного режима</h2>
    <!-- ============================================================ -->
    <p>
        При включении адаптивного режима к боксу добавляется класс <code>b-xpopup_responsive</code>.
        Вы можете использовать его для дополнительной кастомизации стилей на мобильных устройствах.
    </p>

    <script>
        printCodeSnippet('css', 'Кастомизация адаптивного режима', `
/* Стили применяются только когда сработал адаптивный режим (смартфон < 480px и responsive: true) */
.b-xpopup.b-xpopup_responsive .b-xpopup__content {
    /* Ваши стили для мобильного контента */
    font-size: 16px;
}

.b-xpopup.b-xpopup_responsive .b-xpopup__footer {
    /* Ваши стили для мобильного футера */
    padding: 10px;
}
            `);
    </script>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>CSS-класс</th>
                    <th>Когда добавляется</th>
                    <th>Что делает</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>.b-xpopup_responsive</code></td>
                    <td><code>responsive: true</code> + смартфон (ширина &lt; 480px и mobile UA/touch)</td>
                    <td>Включает адаптивные стили</td>
                </tr>
                <tr>
                    <td><code>.b-xpopup_mobile-inset</code></td>
                    <td>Окно не на всю высоту экрана (не <code>responsive</code>/<code>screen</code>) и его ширина упирается в края viewport</td>
                    <td>Добавляет боковые отступы <code>--xpopup__box_side_padding</code> (по умолчанию 8px) и учитывает их в ширине окна</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <h2>Рекомендации по использованию</h2>
    <!-- ============================================================ -->
    <ul>
        <li><strong>Формы:</strong> всегда включайте <code>responsive: true</code> для форм на мобильных устройствах — это улучшает UX при заполнении полей.</li>
        <li><strong>Длинный контент:</strong> комбинируйте <code>responsive: true</code> с <code>headerSticked: true</code> для удобной навигации.</li>
        <li><strong>Модальные окна:</strong> добавляйте <code>footerActions</code> — на мобильных кнопки в футере всегда видны.</li>
        <li><strong>Изображения:</strong> используют <code>sizeMode: 'screen'</code> по умолчанию, дополнительных настроек не требуется.</li>
        <li><strong>Тестирование:</strong> проверяйте адаптивное поведение в эмуляторе устройств (Chrome DevTools).</li>
    </ul>

    <!-- ============================================================ -->
    <!-- Скрытый контент для примеров -->
    <!-- ============================================================ -->

    <div id="resp-content-long" style="display:none;">
        <div style="padding:15px;">
            <p><strong>Это длинный контент для проверки скролла.</strong></p>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
            <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores.</p>
            <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit.</p>
            <p>Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam.</p>
        </div>
    </div>

    <div id="resp-content-form" style="display:none;">
        <div style="padding:20px;">
            <form onsubmit="alert('Форма отправлена!'); $.xpopup.close(); return false;">
                <div class="form-group">
                    <label for="resp-email">Email</label>
                    <input type="email" class="form-control" id="resp-email" placeholder="Введите email" required>
                </div>
                <div class="form-group">
                    <label for="resp-password">Пароль</label>
                    <input type="password" class="form-control" id="resp-password" placeholder="Введите пароль" required>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="resp-remember">
                    <label class="form-check-label" for="resp-remember">Запомнить меня</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Войти</button>
            </form>
        </div>
    </div>

    <div id="resp-content-modal" style="display:none;">
        <div style="padding:20px;">
            <p>Вы уверены, что хотите выполнить это действие?</p>
            <p>Это действие нельзя будет отменить.</p>
        </div>
    </div>

</div>
<?php

$pageBody = ob_get_clean();
